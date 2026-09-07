"""Integration checks using isolated PHP server and fake sendmail; no real email."""
import json, pathlib, shutil, socket, subprocess, tempfile, time, urllib.parse, urllib.request, urllib.error
source = pathlib.Path(__file__).resolve().parents[2]
class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *args): return None
opener = urllib.request.build_opener(NoRedirect)
with tempfile.TemporaryDirectory() as directory:
    root = pathlib.Path(directory)
    shutil.copy(source / 'contacto.php', root)
    (root / 'sendmail').write_text('#!/bin/sh\ncat >> "' + str(root / 'mail.txt') + '"\n')
    (root / 'sendmail').chmod(0o700)
    with socket.socket() as sock:
        sock.bind(('127.0.0.1', 0)); port = sock.getsockname()[1]
    server = subprocess.Popen(['php', '-d', 'sendmail_path='+str(root/'sendmail'), '-S', f'127.0.0.1:{port}', '-t', directory], stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    base = f'http://127.0.0.1:{port}/contacto.php'
    def token(cookie=""):
        response = opener.open(urllib.request.Request(base+'?action=token', headers={"Cookie": cookie}))
        assert response.headers['Cache-Control'] == 'no-store'
        return (response.headers.get('Set-Cookie') or cookie).split(';')[0], json.load(response)['token']
    def post(cookie='', token_value='', **extra):
        data = dict(name='Prueba local', email='test@example.com', interest='programa', terms='accepted', form_token=token_value)
        data.update(extra)
        req = urllib.request.Request(base, urllib.parse.urlencode(data).encode(), headers={'Cookie':cookie})
        try: opener.open(req)
        except urllib.error.HTTPError as error:
            assert error.code == 303, error.code
            return error.headers['Location'].split('form=')[1].split('#')[0]
        raise AssertionError('Expected redirect')
    try:
        for _ in range(30):
            try: cookie, value = token(); break
            except urllib.error.URLError: time.sleep(.1)
        assert post() == 'expired'
        assert post(cookie, value) == 'error' # too fast
        time.sleep(3.1)
        assert post(cookie, value, website='spam.example') == 'error'
        assert post(cookie, value, email='invalid') == 'error'
        assert post(cookie, value, **{'name[]':'bad'}) == 'error'
        assert not (root/'mail.txt').exists()
        assert post(cookie, value) == 'sent'
        assert post(cookie, value) == 'expired' # replay
        cookie, value = token(cookie)
        time.sleep(3.1)
        assert post(cookie, value) == 'rate_limited' # same session
        for _ in range(2):
            cookie, value = token(); time.sleep(3.1)
            assert post(cookie, value) == 'sent'
        cookie, value = token(); time.sleep(3.1)
        assert post(cookie, value) == 'rate_limited' # new session, same IP
        assert (root/'mail.txt').read_text().count('Nombre: Prueba local') == 3
        print('PASS: valid delivery, missing token, timing, honeypot, malformed fields, validation, replay, session and IP limits; 3 local mails captured, none sent.')
    finally:
        server.terminate(); server.wait()
        import hashlib
        (pathlib.Path(tempfile.gettempdir()) / ('me360-'+hashlib.sha256(directory.encode()).hexdigest()+'-limits.json')).unlink(missing_ok=True)

<?php
declare(strict_types=1);

const RECIPIENT = 'info@menopausiaevolutiva360.com';
const RETURN_URL = '/';

function return_to_form(string $status): never
{
    header('Location: ' . RETURN_URL . '?form=' . rawurlencode($status) . '#solicitud', true, 303);
    exit;
}

session_name('me360_form');
session_set_cookie_params([
    'httponly' => true,
    'secure' => true,
    'samesite' => 'Lax',
]);
session_start();

header('Cache-Control: no-store');
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && ($_GET['action'] ?? '') === 'token') {
    $_SESSION['form_token'] = bin2hex(random_bytes(32));
    $_SESSION['form_started_at'] = time();
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['token' => $_SESSION['form_token']]);
    exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    return_to_form('error');
}
// Reject malformed fields before passing them to string functions.
foreach ($_POST as $value) {
    if (!is_string($value)) {
        return_to_form('error');
    }
}
$token = $_POST['form_token'] ?? '';
$elapsed = time() - (int) ($_SESSION['form_started_at'] ?? 0);
if ($token === '' || !hash_equals($_SESSION['form_token'] ?? '', $token) || $elapsed > 7200) {
    return_to_form('expired');
}
if (trim($_POST['website'] ?? '') !== '' || $elapsed < 3) {
    return_to_form('error');
}

$last_sent = (int) ($_SESSION['last_sent_at'] ?? 0);
if ($last_sent > time() - 60) {
    return_to_form('rate_limited');
}

$name = trim(preg_replace('/\s+/', ' ', (string) ($_POST['name'] ?? '')) ?? '');
$email = trim((string) ($_POST['email'] ?? ''));
$interest = (string) ($_POST['interest'] ?? '');
$age_range = (string) ($_POST['age_range'] ?? '');
$expectations = trim(preg_replace('/\s+/', ' ', (string) ($_POST['expectations'] ?? '')) ?? '');
$terms_accepted = (string) ($_POST['terms'] ?? '') === 'accepted';
$marketing_accepted = (string) ($_POST['marketing'] ?? '') === 'accepted';

$interests = [
    'masterclass' => 'Recibir la fecha de la masterclass',
    'programa' => 'Recibir información sobre el programa de 9 meses',
];

$age_ranges = [
    '' => 'Prefiere no responder',
    '43-47' => '43–47 años',
    '48-52' => '48–52 años',
    '53-57' => '53–57 años',
    '58-60' => '58–60 años',
];

if (
    $name === '' ||
    strlen($name) > 120 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !isset($interests[$interest]) ||
    !isset($age_ranges[$age_range]) ||
    strlen($expectations) > 400 ||
    !$terms_accepted
) {
    return_to_form('error');
}

// Shared, locked rate limit survives new browser sessions. Store only hashed
// connection addresses outside the document root, pruning after 15 minutes.
$limit_path = sys_get_temp_dir() . '/me360-' . hash('sha256', __DIR__) . '-limits.json';
$previous_umask = umask(0077);
$limit_file = fopen($limit_path, 'c+');
umask($previous_umask);
if (!$limit_file || !flock($limit_file, LOCK_EX)) {
    return_to_form('error');
}
$records = json_decode(stream_get_contents($limit_file), true) ?: [];
$now = time();
foreach ($records as $key => $times) {
    $records[$key] = array_values(array_filter($times, static fn($t) => $t > $now - 900));
    if (!$records[$key]) unset($records[$key]);
}
$address_key = hash('sha256', __DIR__ . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
$attempts = $records[$address_key] ?? [];
if (count($attempts) >= 3 || count($records) >= 10000) {
    flock($limit_file, LOCK_UN);
    fclose($limit_file);
    return_to_form('rate_limited');
}
$records[$address_key][] = $now;
$encoded = json_encode($records);
rewind($limit_file);
$stored = ftruncate($limit_file, 0) && fwrite($limit_file, $encoded) === strlen($encoded) && fflush($limit_file);
flock($limit_file, LOCK_UN);
fclose($limit_file);
if (!$stored) return_to_form('error');
// A token can produce at most one mail, even when a POST is replayed.
unset($_SESSION['form_token'], $_SESSION['form_started_at']);

$safe_email = str_replace(["\r", "\n"], '', $email);
$message = implode("\n", [
    'Nueva solicitud de prueba · Menopausia Evolutiva 360',
    '',
    'Nombre: ' . $name,
    'Correo: ' . $safe_email,
    'Interés: ' . $interests[$interest],
    'Franja de edad: ' . $age_ranges[$age_range],
    'Le gustaría encontrar: ' . ($expectations !== '' ? $expectations : 'No indicado'),
    'Acepta comunicaciones: ' . ($marketing_accepted ? 'Sí' : 'No'),
    'Recibida: ' . gmdate('c'),
    '',
    'Este formulario no solicita datos de salud. Si alguien los aporta voluntariamente, no deben usarse para valoración clínica.',
]);

$headers = [
    'From: Menopausia Evolutiva 360 <' . RECIPIENT . '>',
    'Reply-To: ' . $safe_email,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
];

if (!mail(RECIPIENT, 'Nueva solicitud de prueba · Menopausia Evolutiva 360', $message, implode("\r\n", $headers))) {
    return_to_form('error');
}

$_SESSION['last_sent_at'] = time();
return_to_form('sent');

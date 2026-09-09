(() => {
  const $ = id => document.getElementById(id);
  const panel = $('voice-panel'), launch = $('voice-launch'), start = $('voice-start'), end = $('voice-end'), status = $('voice-status');
  if (!panel) return;
  let session = null, busy = false, generation = 0, timer = null;
  const reset = () => { busy = false; start.disabled = false; start.hidden = false; end.hidden = true; clearTimeout(timer); };
  async function stop() {
    generation++; const active = session; session = null;
    reset(); status.textContent = 'Conversación terminada. Puedes volver a iniciarla.';
    if (active) await active.leaveCall().catch(() => {});
  }
  async function close() { await stop(); panel.hidden = true; launch.setAttribute('aria-expanded', 'false'); launch.focus(); }
  launch.addEventListener('click', () => { if (!panel.hidden) { close(); return; } panel.hidden = false; launch.setAttribute('aria-expanded', 'true'); start.focus(); });
  $('voice-close').addEventListener('click', close);
  $('voice-contact').addEventListener('click', () => { stop(); panel.hidden = true; launch.setAttribute('aria-expanded','false'); });
  end.addEventListener('click', stop);
  panel.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
  window.addEventListener('pagehide', stop);
  start.addEventListener('click', async () => {
    if (busy) return;
    busy = true; start.disabled = true; end.hidden = false;
    $('voice-transcript').textContent = '';
    const attempt = ++generation;
    status.textContent = 'Preparando el micrófono…';
    try {
      if (!navigator.mediaDevices?.getUserMedia) throw new Error('Este navegador no permite usar el micrófono. Prueba con Chrome o Safari actualizado.');
      const mic = await navigator.mediaDevices.getUserMedia({audio:true});
      mic.getTracks().forEach(t => t.stop());
      if (attempt !== generation) return;
      const {UltravoxSession} = await import('./assets/ultravox-sdk.js');
      const tokenResponse = await fetch('voz.php', {cache:'no-store', signal:AbortSignal.timeout(25000)});
      const tokenData = await tokenResponse.json();
      if (!tokenResponse.ok) throw new Error(tokenData.error || 'No se ha podido preparar la conversación.');
      if (attempt !== generation) return;
      status.textContent = 'Conectando con el asistente…';
      const response = await fetch('voz.php', {method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({token:tokenData.token}),signal:AbortSignal.timeout(25000)});
      const data = await response.json();
      if (!response.ok) throw new Error(data.error || 'No se ha podido conectar.');
      if (attempt !== generation) return;
      const current = new UltravoxSession(); session = current;
      const labels = {connecting:'Conectando…',idle:'Conectada. Puedes hablar.',listening:'Te escucho…',thinking:'Preparando la respuesta…',speaking:'El asistente está hablando…',disconnecting:'Terminando…',disconnected:'Conversación terminada.'};
      current.addEventListener('status', () => {
        if (session !== current) return;
        status.textContent = labels[current.status] || 'Conectando…';
        if (current.status === 'disconnected') { session = null; reset(); }
      });
      current.addEventListener('error', () => { if (session === current) { stop().then(()=>{status.textContent='Se ha interrumpido la conexión. Puedes volver a intentarlo.';}); } });
      current.addEventListener('transcripts', () => {
        if (session !== current) return;
        $('voice-transcript').textContent = current.transcripts.slice(-2).map(t => `${t.speaker === 'agent' ? 'Asistente' : 'Tú'}: ${t.text}`).join('\n\n');
      });
      start.hidden = true;
      current.joinCall(data.joinUrl);
      timer = setTimeout(stop, 125000);
    } catch (e) {
      if (attempt !== generation) return;
      await stop();
      status.textContent = e.name === 'NotAllowedError' ? 'El micrófono está bloqueado. Permítelo en el navegador para conversar, o usa el formulario.' : e.message || 'No se ha podido iniciar. Vuelve a intentarlo.';
    }
  });
})();

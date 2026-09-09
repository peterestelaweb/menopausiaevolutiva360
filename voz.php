<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
function reply(int $status, array $body): void { http_response_code($status); echo json_encode($body, JSON_UNESCAPED_UNICODE); exit; }
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET','POST'], true)) reply(405, ['error'=>'Método no permitido']);
$configFile = __DIR__ . '/voice-secret.php';
if (!is_file($configFile)) reply(503, ['error'=>'El asistente está en preparación. Puedes usar el formulario de contacto.']);
$key = require $configFile;
if (!is_string($key) || strlen($key)<10) reply(503,['error'=>'El asistente no está disponible ahora.']);
session_name('me360_voice');
session_set_cookie_params(['secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','httponly'=>true,'samesite'=>'Strict','path'=>'/']);
session_start();
if ($_SERVER['REQUEST_METHOD']==='GET') {
 $_SESSION['voice_token']=bin2hex(random_bytes(24)); $_SESSION['voice_issued']=time();
 reply(200,['token'=>$_SESSION['voice_token']]);
}
$origin=$_SERVER['HTTP_ORIGIN']??'';
if (!in_array($origin,['https://menopausiaevolutiva360.com','https://www.menopausiaevolutiva360.com'],true)) reply(403,['error'=>'Abre el asistente desde nuestra web.']);
$input=json_decode(file_get_contents('php://input'),true);
if (!is_array($input) || !is_string($input['token']??null) || !hash_equals($_SESSION['voice_token']??'', $input['token']) || empty($_SESSION['voice_issued']) || time()-$_SESSION['voice_issued']>1800) reply(403,['error'=>'Recarga la página y vuelve a intentarlo.']);
unset($_SESSION['voice_token']); session_write_close();
// Un solo bloqueo para el límite global y el de conexión. No se guarda audio ni texto aquí.
$file=sys_get_temp_dir().'/me360-voice-budget-'.hash('sha256',__DIR__).'.json';
$handle=fopen($file,'c+');
if (!$handle || !flock($handle,LOCK_EX)) reply(503,['error'=>'No podemos iniciar la conversación ahora.']);
@chmod($file,0600);
$state=json_decode(stream_get_contents($handle),true) ?: [];
$now=time(); $day=gmdate('Y-m-d');
if (($state['day']??'')!==$day) $state=['day'=>$day,'count'=>0,'ips'=>[]];
foreach ($state['ips'] as $id=>$times) { $state['ips'][$id]=array_values(array_filter($times,fn($t)=>$t>$now-3600)); if (!$state['ips'][$id]) unset($state['ips'][$id]); }
$ip=hash_hmac('sha256',$_SERVER['REMOTE_ADDR']??'unknown',$key);
$recent=$state['ips'][$ip]??[];
if ($state['count']>=20 || count($recent)>=6) { flock($handle,LOCK_UN); fclose($handle); reply(429,['error'=>'Hemos alcanzado el límite de conversaciones de prueba. Puedes usar el formulario de contacto.']); }
$state['count']++; $recent[]=$now; $state['ips'][$ip]=$recent;
rewind($handle); $encoded=json_encode($state); $ok=ftruncate($handle,0) && fwrite($handle,$encoded)===strlen($encoded) && fflush($handle);
flock($handle,LOCK_UN); fclose($handle);
if (!$ok) reply(503,['error'=>'No podemos iniciar la conversación ahora.']);
require_once __DIR__ . '/voz-conocimiento.php';
try { $prompt = me360VoicePrompt(); }
catch (RuntimeException $e) { reply(503, ['error'=>'El asistente está actualizando su información. Puedes usar el formulario.']); }
$payload=['systemPrompt'=>$prompt,'model'=>'ultravox-v0.7','voice'=>'Carolina-Spanish','languageHint'=>'es','maxDuration'=>'120s','joinTimeout'=>'30s','recordingEnabled'=>false,'medium'=>['webRtc'=>new stdClass()],'firstSpeaker'=>'FIRST_SPEAKER_AGENT'];
$ch=curl_init('https://api.ultravox.ai/api/calls');
curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>json_encode($payload),CURLOPT_HTTPHEADER=>['X-API-Key: '.$key,'Content-Type: application/json'],CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>20]);
$response=curl_exec($ch); $status=curl_getinfo($ch,CURLINFO_HTTP_CODE); curl_close($ch);
$data=is_string($response)?json_decode($response,true):null;
if ($status<200 || $status>=300 || !is_string($data['joinUrl']??null)) { error_log('ME360 voice upstream status '.$status); reply(502,['error'=>'No se ha podido conectar el asistente. Inténtalo más tarde o utiliza el formulario.']); }
reply(200,['joinUrl'=>$data['joinUrl']]);

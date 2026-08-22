<?php
declare(strict_types=1);

const RECIPIENT = 'info@menopausiaevolutiva360.com';
const RETURN_URL = '/';

function return_to_form(string $status): never
{
    header('Location: ' . RETURN_URL . '?form=' . rawurlencode($status) . '#solicitud', true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    return_to_form('error');
}

session_name('me360_form');
session_set_cookie_params([
    'httponly' => true,
    'secure' => true,
    'samesite' => 'Lax',
]);
session_start();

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

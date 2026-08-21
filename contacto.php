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

if (!empty($_POST['company'] ?? '')) {
    return_to_form('sent');
}

$last_sent = (int) ($_SESSION['last_sent_at'] ?? 0);
if ($last_sent > time() - 60) {
    return_to_form('rate_limited');
}

$name = trim(preg_replace('/\s+/', ' ', (string) ($_POST['name'] ?? '')) ?? '');
$email = trim((string) ($_POST['email'] ?? ''));
$interest = (string) ($_POST['availability'] ?? '');
$terms_accepted = (string) ($_POST['terms'] ?? '') === 'accepted';
$marketing_accepted = (string) ($_POST['marketing'] ?? '') === 'accepted';

$interests = [
    'masterclass' => 'Recibir la fecha de la masterclass',
    'cohorte' => 'Solicitar información sobre la cohorte',
];

if (
    $name === '' ||
    strlen($name) > 120 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !isset($interests[$interest]) ||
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
    'Acepta comunicaciones: ' . ($marketing_accepted ? 'Sí' : 'No'),
    'Recibida: ' . gmdate('c'),
    '',
    'Este formulario no solicita datos de salud.',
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

<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/contactos.php';

function responder(int $estado, array $datos): never
{
    http_response_code($estado);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    responder(405, ['guardado' => false, 'mensaje' => 'Usa POST para enviar un contacto.']);
}

$tipoContenido = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '', 2)[0]));
if ($tipoContenido !== '' && !in_array($tipoContenido, ['multipart/form-data', 'application/x-www-form-urlencoded'], true)) {
    responder(415, ['guardado' => false, 'mensaje' => 'Envía los datos como formulario.']);
}

$nombre = normalizarTexto($_POST['nombre'] ?? null, 120);
$email = normalizarTexto($_POST['email'] ?? null, 254);
$mensaje = normalizarTexto($_POST['mensaje'] ?? null, 5000);

$errores = [];
if ($nombre === null || str_contains($nombre, "\n")) {
    $errores['nombre'] = 'Escribe un nombre de 1 a 120 caracteres en una sola línea.';
}
if ($email === null || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errores['email'] = 'Escribe un correo electrónico válido de hasta 254 caracteres.';
}
if ($mensaje === null) {
    $errores['mensaje'] = 'Escribe un mensaje de 1 a 5000 caracteres.';
}

if ($errores !== []) {
    responder(422, ['guardado' => false, 'mensaje' => 'Revisa los campos indicados.', 'errores' => $errores]);
}

try {
    guardarContacto(['nombre' => $nombre, 'email' => $email, 'mensaje' => $mensaje]);
} catch (RuntimeException) {
    error_log('No se pudo guardar un contacto en la base de datos.');
    responder(503, ['guardado' => false, 'mensaje' => 'No se pudo guardar el contacto. Inténtalo más tarde.']);
}

responder(201, ['guardado' => true]);

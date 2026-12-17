<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../src/contactos.php';

$esquema = @file_get_contents(__DIR__ . '/../database/contactos.sql');
if ($esquema === false || trim($esquema) === '') {
    fwrite(STDERR, "No se encontró el esquema database/contactos.sql.\n");
    exit(1);
}

try {
    conectarBaseContactos()->exec($esquema);
} catch (RuntimeException) {
    fwrite(STDERR, "No se pudo aplicar el esquema. Revisa las variables y los permisos de MySQL.\n");
    exit(1);
}

echo "Esquema de contactos aplicado.\n";

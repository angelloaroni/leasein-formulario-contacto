<?php
declare(strict_types=1);

function normalizarTexto(mixed $entrada, int $maximo): ?string
{
    if (!is_string($entrada) || str_contains($entrada, "\0")) {
        return null;
    }

    $valor = str_replace(["\r\n", "\r"], "\n", $entrada);
    $valor = preg_replace('/\A\s+|\s+\z/u', '', $valor);

    if ($valor === null || preg_match('/\A.{1,' . $maximo . '}\z/su', $valor) !== 1) {
        return null;
    }

    return $valor;
}

function conectarBaseContactos(): PDO
{
    if (!extension_loaded('pdo_mysql')) {
        throw new RuntimeException('La extensión pdo_mysql no está disponible.');
    }

    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $puerto = getenv('DB_PORT') ?: '3306';
    $base = getenv('DB_DATABASE');
    $usuario = getenv('DB_USERNAME');
    $clave = getenv('DB_PASSWORD');

    if (!$base || !$usuario || $clave === false) {
        throw new RuntimeException('Configuración de la base de datos incompleta.');
    }

    return new PDO(
        "mysql:host={$host};port={$puerto};dbname={$base};charset=utf8mb4",
        $usuario,
        $clave,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
}

function guardarContacto(array $contacto): void
{
    $consulta = conectarBaseContactos()->prepare(
        'INSERT INTO contactos (nombre, email, mensaje) VALUES (:nombre, :email, :mensaje)'
    );
    $consulta->execute($contacto);
}

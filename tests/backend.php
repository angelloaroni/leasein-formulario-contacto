<?php
declare(strict_types=1);

// Ejecutar únicamente contra una base de pruebas preparada con database/contactos.sql.
if (getenv('DB_DATABASE') !== 'contactos_test') {
    fwrite(STDERR, "Configura DB_DATABASE=contactos_test antes de ejecutar la prueba.\n");
    exit(1);
}

$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$user = getenv('DB_USERNAME');
$password = getenv('DB_PASSWORD');
if (!$user || $password === false) {
    throw new RuntimeException('Faltan las variables de conexión.');
}

$pdo = new PDO(
    "mysql:host={$host};port={$port};dbname=contactos_test;charset=utf8mb4",
    $user,
    $password,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
);

$server = stream_socket_server('tcp://127.0.0.1:0', $errno, $error);
if ($server === false) {
    throw new RuntimeException('No se pudo reservar un puerto: ' . $error);
}
$address = stream_socket_get_name($server, false);
fclose($server);

$pipes = [];
$process = proc_open(
    [PHP_BINARY, '-d', 'display_errors=Off', '-S', $address, '-t', __DIR__ . '/../public'],
    [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
    $pipes
);
if (!is_resource($process)) {
    throw new RuntimeException('No se pudo iniciar el servidor de prueba.');
}
fclose($pipes[0]);

function comprobar(bool $condicion, string $descripcion): void
{
    if (!$condicion) {
        throw new RuntimeException($descripcion);
    }
}

function solicitud(string $url, string $metodo, array $datos = []): array
{
    $opciones = [
        'http' => [
            'method' => $metodo,
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query($datos),
            'ignore_errors' => true,
            'timeout' => 3,
        ],
    ];
    $contenido = file_get_contents($url, false, stream_context_create($opciones));
    if ($contenido === false || !isset($http_response_header[0])) {
        throw new RuntimeException('No se recibió respuesta del servidor.');
    }
    preg_match('/\s(\d{3})\s/', $http_response_header[0], $coincidencias);
    return [(int) ($coincidencias[1] ?? 0), json_decode($contenido, true, 512, JSON_THROW_ON_ERROR)];
}

$url = 'http://' . $address . '/contactos.php';
$marcador = 'test-' . bin2hex(random_bytes(12));
try {
    $listo = false;
    for ($intento = 0; $intento < 50; $intento++) {
        $conexion = @stream_socket_client('tcp://' . $address, $errno, $error, 0.2);
        if ($conexion !== false) {
            fclose($conexion);
            $listo = true;
            break;
        }
        usleep(100000);
    }
    comprobar($listo, 'El servidor no inició.');

    $contar = $pdo->prepare('SELECT COUNT(*) FROM contactos WHERE nombre = ?');
    [$estado, $respuesta] = solicitud($url, 'GET');
    comprobar($estado === 405 && $respuesta['guardado'] === false, 'GET debe responder 405.');

    [$estado, $respuesta] = solicitud($url, 'POST', [
        'nombre' => $marcador, 'email' => 'correo-invalido', 'mensaje' => '   ',
    ]);
    $contar->execute([$marcador]);
    comprobar($estado === 422 && isset($respuesta['errores']['email'], $respuesta['errores']['mensaje']), 'Los datos inválidos deben responder 422.');
    comprobar((int) $contar->fetchColumn() === 0, 'Los datos inválidos no deben insertarse.');

    [$estado, $respuesta] = solicitud($url, 'POST', [
        'nombre' => "  $marcador  ", 'email' => ' prueba@example.com ', 'mensaje' => "  Línea uno\r\nLínea dos  ",
    ]);
    comprobar($estado === 201 && $respuesta['guardado'] === true, 'Un contacto válido debe responder 201.');
    $buscar = $pdo->prepare('SELECT email, mensaje, fecha_envio FROM contactos WHERE nombre = ?');
    $buscar->execute([$marcador]);
    $fila = $buscar->fetch(PDO::FETCH_ASSOC);
    comprobar(is_array($fila), 'No se encontró el registro guardado.');
    comprobar($fila['email'] === 'prueba@example.com' && $fila['mensaje'] === "Línea uno\nLínea dos", 'Los datos no se normalizaron como se esperaba.');
    comprobar(!empty($fila['fecha_envio']), 'Falta la fecha de envío.');
    echo "Correcto: método, validación, inserción, normalización y fecha.\n";
} finally {
    $borrar = $pdo->prepare('DELETE FROM contactos WHERE nombre = ?');
    $borrar->execute([$marcador]);
    proc_terminate($process);
    fclose($pipes[1]);
    fclose($pipes[2]);
    proc_close($process);
}

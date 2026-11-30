<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function responder(int $codigo, bool $ok, string $mensaje): void {
    http_response_code($codigo);
    echo json_encode(['success' => $ok, 'message' => $mensaje], JSON_UNESCAPED_UNICODE);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') responder(405, false, 'Método no permitido.');
$token = (string)($_POST['csrf_token'] ?? '');
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    responder(403, false, 'La sesión expiró. Recarga la página e inténtalo nuevamente.');
}
if (!empty($_POST['website'] ?? '')) responder(400, false, 'No se pudo procesar el formulario.');

$nombre = trim((string)($_POST['name'] ?? ''));
$correo = trim((string)($_POST['email'] ?? ''));
$telefono = trim((string)($_POST['phone'] ?? ''));
$asunto = trim((string)($_POST['subject'] ?? ''));
$mensaje = trim((string)($_POST['message'] ?? ''));
$len = static fn(string $v): int => function_exists('mb_strlen') ? mb_strlen($v, 'UTF-8') : strlen($v);
if ($len($nombre) < 2 || $len($nombre) > 120) responder(422, false, 'El nombre debe tener entre 2 y 120 caracteres.');
if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 254) responder(422, false, 'Ingresa un correo electrónico válido.');
if (strlen($telefono) > 30) responder(422, false, 'El teléfono no puede superar 30 caracteres.');
if ($len($asunto) < 2 || $len($asunto) > 180) responder(422, false, 'El asunto debe tener entre 2 y 180 caracteres.');
if ($len($mensaje) < 10 || $len($mensaje) > 10000) responder(422, false, 'El mensaje debe tener entre 10 y 10000 caracteres.');

try {
    require_once __DIR__ . '/conexion.php';
    $pdo = db();
    // Crear la tabla si no existe. Nunca elimina ni sobrescribe mensajes previos.
    $pdo->exec("CREATE TABLE IF NOT EXISTS mensajes_contacto (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        nombre VARCHAR(120) NOT NULL,
        correo VARCHAR(254) NOT NULL,
        telefono VARCHAR(30) NULL,
        asunto VARCHAR(180) NOT NULL,
        mensaje TEXT NOT NULL,
        estado ENUM('nuevo','leido','respondido','archivado') NOT NULL DEFAULT 'nuevo',
        fecha_envio TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        fecha_actualizacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id), INDEX idx_estado_fecha (estado, fecha_envio), INDEX idx_correo (correo)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    // Compatibilidad con la tabla que ya tengas creada: agregar solo teléfono si falta.
    $cols = $pdo->query('SHOW COLUMNS FROM mensajes_contacto')->fetchAll(PDO::FETCH_COLUMN);
    $lower = array_map('strtolower', $cols);
    if (!in_array('telefono', $lower, true) && !in_array('phone', $lower, true)) {
        $pdo->exec('ALTER TABLE mensajes_contacto ADD COLUMN telefono VARCHAR(30) NULL AFTER correo');
        $lower[] = 'telefono';
    }
    $correoCol = in_array('correo', $lower, true) ? 'correo' : (in_array('email', $lower, true) ? 'email' : null);
    if (!$correoCol) throw new RuntimeException('La tabla mensajes_contacto necesita una columna correo o email.');
    $telefonoCol = in_array('telefono', $lower, true) ? 'telefono' : (in_array('phone', $lower, true) ? 'phone' : null);
    $campos = ['nombre', $correoCol, 'asunto', 'mensaje'];
    $valores = [':nombre', ':correo', ':asunto', ':mensaje'];
    if ($telefonoCol) { $campos[] = $telefonoCol; $valores[] = ':telefono'; }
    $sql = 'INSERT INTO mensajes_contacto (`' . implode('`,`', $campos) . '`) VALUES (' . implode(',', $valores) . ')';
    $stmt = $pdo->prepare($sql);
    $datos = [':nombre'=>$nombre, ':correo'=>$correo, ':asunto'=>$asunto, ':mensaje'=>$mensaje];
    if ($telefonoCol) $datos[':telefono'] = $telefono !== '' ? $telefono : null;
    $stmt->execute($datos);
    responder(200, true, '¡Mensaje guardado correctamente! Gracias por contactar.');
} catch (Throwable $e) {
    error_log('Error formulario portafolio: ' . $e->getMessage());
    responder(500, false, 'No se pudo guardar el mensaje. Revisa la conexión de MySQL y la estructura de la tabla.');
}

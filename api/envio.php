<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Utiliza el formulario de contacto.');
}
$nombres = trim($_POST['nombres'] ?? '');
$direction = trim($_POST['direction'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$comentarios = trim($_POST['comentarios'] ?? '');
header('Content-Type: text/html; charset=utf-8');
if ($nombres === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('<script>alert("Completa tu nombre y un correo válido");window.location.href="/contactos.html";</script>');
}
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $con = mysqli_connect(getenv('MYSQLHOST'), getenv('MYSQLUSER'), getenv('MYSQLPASSWORD'), getenv('MYSQLDATABASE'), (int)getenv('MYSQLPORT'));
    mysqli_set_charset($con, 'utf8mb4');
    $stmt = mysqli_prepare($con, "INSERT INTO datos (nombres, direction, correo, comentarios) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $nombres, $direction, $correo, $comentarios);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($con);
    echo '<script>alert("Datos enviados correctamente");window.location.href="/index.html";</script>';
} catch (Throwable $e) {
    error_log('Error formulario: ' . $e->getMessage());
    http_response_code(500);
    echo '<script>alert("No se pudo guardar el formulario. Revisa la conexión a la base de datos.");window.location.href="/contactos.html";</script>';
}

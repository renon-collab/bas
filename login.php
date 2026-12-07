<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
$conn = new mysqli("localhost", "root", "", "cubos_misterio");
if ($conn->connect_error) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Error de conexión con la base de datos."
    ]);
    exit;
}
$conn->set_charset("utf8mb4");

$correo   = trim($_POST['correo'] ?? '');
$password = (string)($_POST['password'] ?? '');

if ($correo === '' || $password === '') {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Completa tu correo y contraseña."
    ]);
    $conn->close();
    exit;
}

$sql = "SELECT id_usuario, Nombre, Apellidos, Correo, Password, telefono, Tipo_Usuario
        FROM usuarios
        WHERE LOWER(TRIM(Correo)) = LOWER(TRIM(?))
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado ? $resultado->fetch_assoc() : null;
$stmt->close();
$conn->close();

if (!$usuario) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "No existe ningún usuario con ese correo."
    ]);
    exit;
}

$passwordBD = (string)($usuario['Password'] ?? '');
$passwordOk = password_verify($password, $passwordBD) || hash_equals($passwordBD, $password);

if (!$passwordOk) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Contraseña incorrecta."
    ]);
    exit;
}

$tipoBD = trim((string)($usuario['Tipo_Usuario'] ?? 'Cliente'));
$esAdmin = (stripos($tipoBD, 'admin') !== false);
$rolFinal = $esAdmin ? 'Administrador' : 'Cliente';
$nombreCompleto = trim(($usuario['Nombre'] ?? '') . ' ' . ($usuario['Apellidos'] ?? ''));

$_SESSION['id_usuario']   = (int)$usuario['id_usuario'];
$_SESSION['nombre']       = $nombreCompleto;
$_SESSION['correo']       = (string)$usuario['Correo'];
$_SESSION['telefono']     = (string)($usuario['telefono'] ?? '');
$_SESSION['tipo_usuario'] = $rolFinal;

echo json_encode([
    "ok"           => true,
    "nombre"       => $nombreCompleto,
    "tipo_usuario" => $rolFinal,
    "redirect"     => $esAdmin ? "admin.php" : "categorias.html"
]);
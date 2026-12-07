<?php
session_start();
require __DIR__ . '/aviso.php';

$conn = new mysqli("localhost", "root", "", "cubos_misterio");
if ($conn->connect_error) {
    aviso('error', 'No pudimos conectarnos', 'Por ahora no podemos crear tu cuenta. Inténtalo de nuevo en unos minutos.', '', 'Volver', 0, $conn->connect_error);
}
$conn->set_charset("utf8mb4");

$nombre       = trim($_POST['nombre'] ?? '');
$apellidos    = trim($_POST['apellidos'] ?? '');
$correo       = trim($_POST['correo'] ?? '');
$password     = $_POST['password'] ?? '';
$telefono     = trim($_POST['telefono'] ?? '');
$estado       = $_POST['estado'] ?? '';
$dispositivo  = $_POST['dispositivo'] ?? 'Personal';
$verificacion = $_POST['verificacion'] ?? 'Correo';
$terminos     = 1;

// Como ya eliminamos la opción del formulario, forzamos el tipo de usuario a 'Cliente' por defecto
$tipo_usuario = 'Cliente';

$chk = $conn->prepare("SELECT 1 FROM usuarios WHERE Correo = ? LIMIT 1");
$chk->bind_param("s", $correo);
$chk->execute();
$chk->store_result();
if ($chk->num_rows > 0) {
    $chk->close();
    $conn->close();
    aviso('info', 'Este correo ya tiene una cuenta', 'Inicia sesión con tu correo y contraseña para continuar.', 'login.html', 'Ir a iniciar sesión');
}
$chk->close();

// Inserción del usuario en la base de datos
$sql = "INSERT INTO usuarios (Nombre, Apellidos, Correo, Password, telefono, Estado, Dispositivo, Verificacion, Terminos, Tipo_Usuario)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssis", $nombre, $apellidos, $correo, $password, $telefono, $estado, $dispositivo, $verificacion, $terminos, $tipo_usuario);

if ($stmt->execute()) {
    // Obtenemos el ID del usuario recién registrado
    $id_usuario_nuevo = $conn->insert_id;

    // Guardar o actualizar la tabla inicio_sesion como lo hacía tu sistema original
    $ses = $conn->prepare("INSERT INTO inicio_sesion (correo, password) VALUES (?, ?)
                           ON DUPLICATE KEY UPDATE password = VALUES(password)");
    $ses->bind_param("ss", $correo, $password);
    $ses->execute();
    $ses->close();

    $stmt->close();
    $conn->close();

    // INICIAR SESIÓN AUTOMÁTICAMENTE EN PHP
    $_SESSION['id_usuario']   = $id_usuario_nuevo;
    $_SESSION['correo']       = $correo;
    $_SESSION['nombre']       = $nombre;
    $_SESSION['tipo_usuario'] = $tipo_usuario;

    // REDIRIGIR DIRECTAMENTE A LA TIENDA (Sin pasar por login)
    header("Location: categorias.html");
    exit;

} else {
    $err = $stmt->error;
    $stmt->close();
    $conn->close();
    aviso('error', 'No pudimos crear tu cuenta', 'Ocurrió un problema al guardar tus datos. Revisa la información e inténtalo de nuevo.', '', 'Volver al registro', 0, $err);
}
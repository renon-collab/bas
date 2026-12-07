<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
if (isset($_SESSION['id_usuario'])) {
    echo json_encode([
        "login"    => true,
        "nombre"   => $_SESSION['nombre'] ?? '',
        "correo"   => $_SESSION['correo'] ?? '',
        "telefono" => $_SESSION['telefono'] ?? ''
    ]);
} else {
    echo json_encode(["login" => false]);
}
?>
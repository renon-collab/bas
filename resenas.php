<?php
session_start();
ob_start();
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
function responderJson(int $codigoHttp, array $payload): void {
    if (ob_get_length()) {
        ob_clean();
    }
    http_response_code($codigoHttp);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "cubos_misterio";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    responderJson(500, [
        "ok" => false,
        "mensaje" => "Error de conexión a MySQL: " . $conn->connect_error,
        "resenas" => []
    ]);
}
$conn->set_charset("utf8mb4");

function resolverIdUsuario(mysqli $conn, array $datos): ?int {
    foreach (['id_usuario', 'usuario_id', 'id', 'idUsuario'] as $clave) {
        if (isset($_SESSION[$clave]) && (int)$_SESSION[$clave] > 0) {
            $id = (int)$_SESSION[$clave];
            $stmt = $conn->prepare("SELECT `id_usuario` FROM `usuarios` WHERE `id_usuario` = ? LIMIT 1");
            if ($stmt) {
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $res = $stmt->get_result();
                $existe = $res && $res->num_rows > 0;
                $stmt->close();
                if ($existe) return $id;
            }
        }
    }

    $correo = trim((string)($_SESSION['correo'] ?? $_SESSION['email'] ?? ($datos['correo'] ?? '')));
    if ($correo !== '') {
        $stmt = $conn->prepare("SELECT `id_usuario` FROM `usuarios` WHERE LOWER(TRIM(`Correo`)) = LOWER(TRIM(?)) LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("s", $correo);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res && $fila = $res->fetch_assoc()) {
                $id = (int)$fila['id_usuario'];
                $stmt->close();
                if ($id > 0) return $id;
            }
            $stmt->close();
        }
    }

    if (isset($datos['id_usuario']) && (int)$datos['id_usuario'] > 0) {
        $id = (int)$datos['id_usuario'];
        $stmt = $conn->prepare("SELECT `id_usuario` FROM `usuarios` WHERE `id_usuario` = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $res = $stmt->get_result();
            $existe = $res && $res->num_rows > 0;
            $stmt->close();
            if ($existe) return $id;
        }
    }

    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = file_get_contents('php://input');
    $json = json_decode($raw, true);
    $datos = is_array($json) ? $json : $_POST;

    $categoria    = trim((string)($datos['categoria'] ?? 'general'));
    $nombre       = trim((string)($datos['nombre'] ?? ''));
    $comentario   = trim((string)($datos['comentario'] ?? ''));
    $calificacion = (int)($datos['calificacion'] ?? 0);

    if ($categoria === '') {
        $categoria = 'general';
    }

    if ($nombre === '' && !empty($_SESSION['nombre'])) {
        $nombre = trim((string)$_SESSION['nombre']);
    }

    if ($nombre === '' || $comentario === '' || $calificacion < 1 || $calificacion > 5) {
        responderJson(400, [
            "ok" => false,
            "mensaje" => "Completa tu nombre, tu opinión y selecciona de 1 a 5 estrellas."
        ]);
    }

    $idUsuario = resolverIdUsuario($conn, $datos);

    $nombre     = mb_substr($nombre, 0, 80, 'UTF-8');
    $comentario = mb_substr($comentario, 0, 500, 'UTF-8');
    $categoria  = mb_substr($categoria, 0, 120, 'UTF-8');
    $fecha      = date('d/m/Y');

    $stmt = $conn->prepare(
        "INSERT INTO `resenas` (`id_usuario`, `categoria`, `nombre`, `calificacion`, `comentario`, `fecha`) VALUES (?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt) {
        $err = $conn->error;
        $conn->close();
        responderJson(500, [
            "ok" => false,
            "mensaje" => "Error al preparar SQL: " . $err
        ]);
    }

    $stmt->bind_param("ississ", $idUsuario, $categoria, $nombre, $calificacion, $comentario, $fecha);

    if (!$stmt->execute()) {
        $err = $stmt->error;
        $stmt->close();
        $conn->close();
        responderJson(500, [
            "ok" => false,
            "mensaje" => "No se pudo guardar la reseña: " . $err
        ]);
    }

    $nuevoId = $stmt->insert_id;
    $stmt->close();
    $conn->close();

    responderJson(200, [
        "ok" => true,
        "mensaje" => "¡Tu opinión se guardó correctamente!",
        "resena" => [
            "id"           => $nuevoId,
            "id_usuario"   => $idUsuario,
            "categoria"    => $categoria,
            "nombre"       => $nombre,
            "calificacion" => $calificacion,
            "comentario"   => $comentario,
            "fecha"        => $fecha
        ]
    ]);
}

$categoria = trim((string)($_GET['categoria'] ?? 'general'));
if ($categoria === '') {
    $categoria = 'general';
}

$stmt = $conn->prepare(
    "SELECT `id`, `id_usuario`, `categoria`, `nombre`, `calificacion`, `comentario`, `fecha`
     FROM `resenas`
     WHERE LOWER(TRIM(`categoria`)) = LOWER(TRIM(?))
     ORDER BY `id` DESC"
);
if (!$stmt) {
    $err = $conn->error;
    $conn->close();
    responderJson(500, [
        "ok" => false,
        "mensaje" => "Error al consultar reseñas: " . $err,
        "resenas" => []
    ]);
}

$stmt->bind_param("s", $categoria);
$stmt->execute();
$resultado = $stmt->get_result();

$resenas = [];
while ($fila = $resultado->fetch_assoc()) {
    $resenas[] = [
        "id"           => (int)$fila['id'],
        "id_usuario"   => $fila['id_usuario'] !== null ? (int)$fila['id_usuario'] : null,
        "categoria"    => (string)$fila['categoria'],
        "nombre"       => (string)$fila['nombre'],
        "calificacion" => (int)$fila['calificacion'],
        "comentario"   => (string)$fila['comentario'],
        "fecha"        => (string)$fila['fecha']
    ];
}

$stmt->close();
$conn->close();

responderJson(200, [
    "ok" => true,
    "resenas" => $resenas
]);
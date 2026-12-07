<?php
session_start();
require __DIR__ . '/aviso.php';
require __DIR__ . '/unboxing.php';
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli("localhost", "root", "", "cubos_misterio");
if ($conn->connect_error) {
    aviso('error', 'No pudimos conectarnos', 'Por ahora no podemos registrar tu pedido. Inténtalo de nuevo en unos minutos.', '', 'Volver', 0, $conn->connect_error);
}
$conn->set_charset("utf8mb4");

function volver($msg) {
    aviso('aviso', 'Revisa tu pedido', $msg, '', 'Volver al formulario');
}

function tablaTieneColumna(mysqli $conn, string $tabla, string $columna): bool {
    $stmt = $conn->prepare("SHOW COLUMNS FROM `$tabla` LIKE ?");
    if (!$stmt) return false;
    $stmt->bind_param("s", $columna);
    $stmt->execute();
    $existe = $stmt->get_result()->num_rows > 0;
    $stmt->close();
    return $existe;
}

function obtenerIdUsuarioActual(mysqli $conn, string $correoCliente): ?int {
    foreach (['id_usuario', 'usuario_id', 'id', 'idUsuario'] as $clave) {
        if (isset($_SESSION[$clave]) && (int)$_SESSION[$clave] > 0) {
            $id = (int)$_SESSION[$clave];
            $chk = $conn->prepare("SELECT `id_usuario` FROM `usuarios` WHERE `id_usuario` = ? LIMIT 1");
            if ($chk) {
                $chk->bind_param("i", $id);
                $chk->execute();
                $existe = $chk->get_result()->num_rows > 0;
                $chk->close();
                if ($existe) return $id;
            }
        }
    }

    $correoBuscar = trim((string)($_SESSION['correo'] ?? $_SESSION['email'] ?? $correoCliente));
    if ($correoBuscar !== '') {
        $chk = $conn->prepare("SELECT `id_usuario` FROM `usuarios` WHERE LOWER(TRIM(`Correo`)) = LOWER(TRIM(?)) LIMIT 1");
        if ($chk) {
            $chk->bind_param("s", $correoBuscar);
            $chk->execute();
            $res = $chk->get_result();
            if ($res && $fila = $res->fetch_assoc()) {
                $id = (int)$fila['id_usuario'];
                $chk->close();
                if ($id > 0) return $id;
            }
            $chk->close();
        }
    }

    return null;
}

$nombre        = trim($_POST['nombreCliente'] ?? $_POST['nombre'] ?? '');
$correo        = trim($_POST['correoCliente'] ?? $_POST['correo'] ?? '');
$telefono      = trim($_POST['telefonoCliente'] ?? $_POST['telefono'] ?? '');
$direccion     = trim($_POST['direccionCliente'] ?? $_POST['direccion'] ?? '');
$metodo_pago   = trim($_POST['metodo_pago'] ?? $_POST['metodo_pago_tipo'] ?? 'tarjeta');
$num_tarjeta   = preg_replace('/\s+/', '', trim($_POST['numTarjeta'] ?? $_POST['num_tarjeta'] ?? ''));
$fecha_exp     = trim($_POST['fecha_exp'] ?? '');
$cvv           = trim($_POST['cvv'] ?? '');
$tipo_entrega  = $_POST['tipoEntrega'] ?? $_POST['tipo_entrega'] ?? 'estandar';
$empaque       = $_POST['empaque'] ?? 'Caja sellada estándar';
$fecha_entrega = trim($_POST['fecha_entrega'] ?? '');

if (!in_array($tipo_entrega, ['estandar', 'express'], true)) {
    $tipo_entrega = 'estandar';
}
if (!in_array($empaque, ['Caja sellada estándar', 'Edición con moño decorativo'], true)) {
    $empaque = 'Caja sellada estándar';
}

$hoy = date('Y-m-d');
$dtFecha = DateTime::createFromFormat('Y-m-d', $fecha_entrega);
if (!$dtFecha || $dtFecha->format('Y-m-d') !== $fecha_entrega || $fecha_entrega < $hoy) {
    volver('Selecciona una fecha de entrega válida desde hoy en el calendario.');
}

if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u', $nombre)) {
    volver('El nombre solo puede contener letras y espacios.');
}
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    volver('El correo electrónico no tiene un formato válido.');
}
if (!preg_match('/^\d{10}$/', $telefono)) {
    volver('El teléfono debe tener exactamente 10 dígitos.');
}
if (!preg_match('/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ\s.,#-]+$/u', $direccion)) {
    volver('La dirección contiene caracteres no permitidos.');
}

if ($metodo_pago === 'efectivo') {
    $referenciaPago     = date('ymd') . str_pad((string)random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
    $tarjetaEnmascarada = null;     // Efectivo: no hay tarjeta (la referencia va en referencia_pago)
    $tarjetaGuardada    = null;     // Valor que se guarda en pedidos.num_tarjeta
    $fecha_exp          = '48HRS';  // Vigencia de la ficha de pago
    $cvvGuardado        = 'N/A';
} else {
    $metodo_pago = 'tarjeta';
    if (!preg_match('/^\d{12}$/', $num_tarjeta)) {
        volver('El número de tarjeta debe tener 12 dígitos.');
    }
    if (!preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $fecha_exp)) {
        volver('La fecha de expiración debe tener el formato MM/AA.');
    }
    if ((int)('20' . substr($fecha_exp, 3, 2) . substr($fecha_exp, 0, 2)) < (int)date('Ym')) {
        volver('La tarjeta está vencida. Usa otra tarjeta.');
    }
    if (!preg_match('/^\d{3}$/', $cvv)) {
        volver('El código CVV debe tener 3 dígitos.');
    }
    $referenciaPago     = null; // Tarjeta: no hay referencia de OXXO
    $tarjetaEnmascarada = '********' . substr($num_tarjeta, -4); // Solo para el aviso en pantalla
    $tarjetaGuardada    = $num_tarjeta; // Se guarda COMPLETO en la BD (proyecto escolar, tarjetas de prueba)
    $cvvGuardado        = $cvv;         // Se guarda COMPLETO en la BD
}

$items = json_decode($_POST['productos'] ?? '[]', true);
if (!is_array($items) || count($items) === 0) {
    volver('Tu pedido está vacío. Elige una categoría primero.');
}

$buscar = $conn->prepare("SELECT id, categoria, precio_estandar, precio_premium FROM productos WHERE LOWER(TRIM(categoria)) = LOWER(TRIM(?)) AND activo = 1 LIMIT 1");
if (!$buscar) {
    aviso('error', 'Error del sistema', 'No pudimos consultar el catálogo de productos.', '', 'Volver', 0, $conn->error);
}

$lineas   = [];
$subtotal = 0.0;

foreach ($items as $it) {
    $titulo   = trim((string)($it['titulo'] ?? ''));
    $version  = (stripos((string)($it['version'] ?? ''), 'prem') !== false) ? 'Premium' : 'Estándar';
    $cantidad = (int)($it['cantidad'] ?? 0);

    if ($titulo === '' || $cantidad < 1 || $cantidad > 99) {
        $buscar->close();
        volver('Hay un producto con datos inválidos en tu pedido.');
    }

    $buscar->bind_param("s", $titulo);
    $buscar->execute();
    $p = $buscar->get_result()->fetch_assoc();
    if (!$p) {
        $buscar->close();
        volver("La categoría '$titulo' no está disponible o inactiva en el catálogo.");
    }

    $precio    = (float)($version === 'Premium' ? $p['precio_premium'] : $p['precio_estandar']);
    $lineaSub  = round($precio * $cantidad, 2);
    $subtotal  = round($subtotal + $lineaSub, 2);
    $lineas[]  = [
        'producto_id' => (int)$p['id'],
        'categoria'   => (string)$p['categoria'],
        'version'     => $version,
        'precio'      => $precio,
        'cantidad'    => $cantidad,
        'subtotal'    => $lineaSub
    ];
}
$buscar->close();

$envio = ($tipo_entrega === 'express') ? 90.00 : 50.00;
$total = round($subtotal + $envio, 2);

$resumen = implode(', ', array_map(
    fn($l) => $l['categoria'] . ' (' . $l['version'] . ') x' . $l['cantidad'],
    $lineas
));

$idUsuario          = obtenerIdUsuarioActual($conn, $correo);
$idProducto         = $lineas[0]['producto_id'];

$conn->begin_transaction();

$stmt = $conn->prepare("INSERT INTO pedidos
    (nombre_cliente, correo_cliente, telefono, direccion, metodo_pago, referencia_pago, num_tarjeta, fecha_expiracion, cvv, tipo_entrega, empaque, fecha_entrega, id_usuario, id_producto, resumen_productos, subtotal, envio, total)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

if ($stmt) {
    $stmt->bind_param(
        "ssssssssssssiisddd",
        $nombre,
        $correo,
        $telefono,
        $direccion,
        $metodo_pago,
        $referenciaPago,
        $tarjetaGuardada,
        $fecha_exp,
        $cvvGuardado,
        $tipo_entrega,
        $empaque,
        $fecha_entrega,
        $idUsuario,
        $idProducto,
        $resumen,
        $subtotal,
        $envio,
        $total
    );
}

if (!$stmt) {
    $conn->rollback();
    aviso('error', 'No pudimos guardar tu pedido', 'Ocurrió un problema al registrar tu pedido. Inténtalo de nuevo.', '', 'Volver', 0, 'pedidos: ' . $conn->error);
}

$ok = $stmt->execute();
$idPedido = $conn->insert_id;
$err = $stmt->error;
$stmt->close();

if ($ok) {
    $det = $conn->prepare("INSERT INTO pedido_detalle (pedido_id, id_producto, categoria, version, precio_unitario, cantidad, subtotal)
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
    if (!$det) {
        $conn->rollback();
        aviso('error', 'No pudimos guardar tu pedido', 'Ocurrió un problema al registrar el detalle del pedido.', '', 'Volver', 0, 'pedido_detalle: ' . $conn->error);
    }
    foreach ($lineas as $l) {
        $det->bind_param("iissdid", $idPedido, $l['producto_id'], $l['categoria'], $l['version'], $l['precio'], $l['cantidad'], $l['subtotal']);
        if (!$det->execute()) {
            $ok = false;
            $err = $det->error;
            break;
        }
    }
    $det->close();
}

if ($ok) {
    $conn->commit();
    
    $lineaPago = ($metodo_pago === 'efectivo')
        ? "\nMétodo de pago: Efectivo (OXXO / Tiendas)\nReferencia de pago: $referenciaPago (Vigencia: 48 hrs)"
        : "\nMétodo de pago: Tarjeta de Crédito/Débito ($tarjetaEnmascarada)";

    $esAdmin = (($_SESSION['tipo_usuario'] ?? '') === 'Administrador');
    $tituloPedido = $esAdmin ? "Tu pedido #$idPedido fue registrado correctamente." : "Tu pedido fue registrado correctamente.";

    $resumenAviso = $tituloPedido . $lineaPago . "\n\nFecha de entrega: " . $fecha_entrega . "\nEntrega: " . ucfirst($tipo_entrega) . "\nSubtotal: $" . number_format($subtotal, 2) . " MXN\nEnvío: $" . number_format($envio, 2) . " MXN\nTotal: $" . number_format($total, 2) . " MXN";
    
    // En lugar del aviso simple, mostramos el unboxing interactivo de cada caja
    mostrar_unboxing($idPedido, $lineas, $resumenAviso, 'categorias.html');
} else {
    $conn->rollback();
    aviso('error', 'No pudimos guardar tu pedido', 'Ocurrió un problema al registrar tu pedido. Inténtalo de nuevo.', '', 'Volver', 0, $err);
}

$conn->close();
?>
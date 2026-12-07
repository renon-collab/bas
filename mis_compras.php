<?php
session_start();

// Validar que el usuario haya iniciado sesión
if (!isset($_SESSION['id_usuario']) && !isset($_SESSION['correo'])) {
    header("Location: login.html");
    exit;
}

$conn = new mysqli("localhost", "root", "", "cubos_misterio");
if ($conn->connect_error) {
    die("Error de conexión con la base de datos.");
}
$conn->set_charset("utf8mb4");

$idUsuario = $_SESSION['id_usuario'] ?? 0;
$correoUsuario = $_SESSION['correo'] ?? '';

// Consultar los pedidos de este usuario (ya sea por su ID o por su correo)
$sql = "SELECT * FROM pedidos WHERE id_usuario = ? OR correo_cliente = ? ORDER BY id_pedido DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $idUsuario, $correoUsuario);
$stmt->execute();
$resultado = $stmt->get_result();

// Solo los administradores ven el número real del pedido; el cliente ve su propio conteo de compras.
$esAdmin = (($_SESSION['tipo_usuario'] ?? '') === 'Administrador');
$numCompra = $resultado->num_rows;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Compras - Cubos de Misterio</title>
    <link rel="stylesheet" href="portada.css">
    <link rel="stylesheet" href="categorias.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        .compra-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(123, 93, 240, 0.08);
            border: 1px solid #efe9fc;
        }
        .compra-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #f0ecfa;
            padding-bottom: 12px;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .badge-id {
            background: #6b3ce0;
            color: white;
            padding: 4px 10px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
        }
        .info-pago-efectivo {
            background: #fdfaf6;
            border: 1px dashed #d8c29d;
            padding: 12px 15px;
            border-radius: 12px;
            margin: 12px 0;
        }
        .info-pago-tarjeta {
            background: #f4f0fe;
            border: 1px solid #d4c5fc;
            padding: 12px 15px;
            border-radius: 12px;
            margin: 12px 0;
        }
    </style>
<script src="varita.js"></script>
</head>
<body style="background: #fbf9ff; font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; padding: 20px;">

    <div style="max-width: 800px; margin: 30px auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h2 style="color: #2a282f; font-weight: 800; margin: 0;">📦 Mis Compras Realizadas</h2>
            <a href="categorias.html" style="text-decoration: none; color: #6b3ce0; font-weight: 700;">← Volver a la tienda</a>
        </div>

        <?php if ($resultado->num_rows === 0): ?>
            <div style="text-align: center; background: white; padding: 40px; border-radius: 20px; border: 1px solid #efe9fc;">
                <p style="font-size: 40px; margin: 0 0 10px 0;">🛒</p>
                <h3 style="color: #2a282f; margin: 0 0 8px 0;">Aún no tienes compras registradas</h3>
                <p style="color: #666; font-size: 14px;">Cuando realices un pedido, aparecerá listado aquí.</p>
            </div>
        <?php else: ?>
            <?php while ($pedido = $resultado->fetch_assoc()): ?>
                <div class="compra-card">
                    <div class="compra-header">
                        <span class="badge-id"><?php echo $esAdmin ? 'Pedido #' . (int)$pedido['id_pedido'] : '📦 Compra ' . $numCompra; ?></span>
                        <span style="color: #666; font-size: 13px;">📅 Entrega estimada: <strong><?php echo htmlspecialchars($pedido['fecha_entrega'] ?? 'Por definir'); ?></strong></span>
                    </div>
                    
                    <div style="margin-bottom: 12px;">
                        <p style="margin: 0 0 6px 0; font-size: 14px; color: #444;"><strong>Productos:</strong> <?php echo htmlspecialchars($pedido['resumen_productos']); ?></p>
                        <p style="margin: 0 0 6px 0; font-size: 14px; color: #444;"><strong>Modalidad:</strong> <?php echo ucfirst(htmlspecialchars($pedido['tipo_entrega'])); ?> | <strong>Empaque:</strong> <?php echo htmlspecialchars($pedido['empaque']); ?></p>
                        
                        <?php if (strtolower($pedido['metodo_pago']) === 'efectivo'): ?>
                            <div class="info-pago-efectivo">
                                <p style="margin: 0 0 4px 0; font-size: 13.5px; color: #8a6d3b; font-weight: 700;">🏪 Método de Pago: Efectivo (OXXO / Tiendas)</p>
                                <p style="margin: 0; font-size: 14px; color: #333;">
                                    Referencia de pago (14 dígitos): <strong style="color: #6b3ce0; font-size: 15px;"><?php echo htmlspecialchars($pedido['referencia_pago'] ?? ''); ?></strong>
                                    <br><span style="font-size: 12px; color: #666;">(Presenta esta referencia en caja. Vigencia: 48 horas)</span>
                                </p>
                            </div>
                        <?php else: ?>
                            <div class="info-pago-tarjeta">
                                <p style="margin: 0 0 4px 0; font-size: 13.5px; color: #6b3ce0; font-weight: 700;">💳 Método de Pago: Tarjeta de Crédito / Débito</p>
                                <p style="margin: 0; font-size: 14px; color: #333;">
                                    Tarjeta utilizada: <strong style="color: #2a282f;"><?php echo htmlspecialchars($pedido['num_tarjeta'] ?? ''); ?></strong>
                                    &nbsp;·&nbsp; CVV: <strong style="color: #2a282f;"><?php echo htmlspecialchars($pedido['cvv'] ?? ''); ?></strong>
                                    <br><span style="font-size: 12px; color: #666;">(Pago procesado y aprobado con éxito)</span>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px dashed #eee; padding-top: 12px; margin-top: 10px;">
                        <span style="font-size: 13px; color: #777;">Dirección: <?php echo htmlspecialchars($pedido['direccion']); ?></span>
                        <span style="font-size: 16px; font-weight: 800; color: #6b3ce0;">Total: $<?php echo number_format($pedido['total'], 2); ?> MXN</span>
                    </div>
                </div>
            <?php $numCompra--; endwhile; ?>
        <?php endif; ?>
    </div>

</body>
</html>
<?php
$stmt->close();
$conn->close();
?>

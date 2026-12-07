<?php
ob_start();
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli("localhost", "root", "", "cubos_misterio");
if ($conn->connect_error) {
    if (ob_get_length()) ob_clean();
    echo json_encode([
        "ok" => false,
        "mensaje" => "Error de conexión con la base de datos.",
        "productos" => []
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
$conn->set_charset("utf8mb4");

$cols = [];
$resCols = $conn->query("SHOW COLUMNS FROM `productos`");
if ($resCols) {
    while ($row = $resCols->fetch_assoc()) {
        $cols[strtolower($row['Field'])] = $row['Field'];
    }
}

$colId       = $cols['id'] ?? $cols['id_producto'] ?? $cols['id_productos'] ?? null;
$colCat      = $cols['categoria'] ?? $cols['nombre'] ?? $cols['titulo'] ?? null;
$colDesc     = $cols['descripcion'] ?? $cols['detalle'] ?? $cols['subtitulo'] ?? null;
$colEstandar = $cols['precio_estandar'] ?? $cols['estandar'] ?? $cols['precio'] ?? null;
$colPremium  = $cols['precio_premium'] ?? $cols['premium'] ?? null;
$colActivo   = $cols['activo'] ?? $cols['estado'] ?? null;

if (!$colCat) {
    if (ob_get_length()) ob_clean();
    echo json_encode([
        "ok" => false,
        "mensaje" => "No se encontró la columna de categoría en productos.",
        "productos" => []
    ], JSON_UNESCAPED_UNICODE);
    $conn->close();
    exit;
}

$where = [];
if ($colActivo) {
    if (strtolower($colActivo) === 'activo') {
        $where[] = "(`$colActivo` = 1 OR LOWER(CAST(`$colActivo` AS CHAR)) IN ('1', 'si', 'sí', 'activo', 'true'))";
    } else {
        $where[] = "LOWER(CAST(`$colActivo` AS CHAR)) NOT IN ('inactivo', '0', 'no')";
    }
}

$sql = "SELECT * FROM `productos`";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
if ($colId) {
    $sql .= " ORDER BY `$colId` DESC";
}

$res = $conn->query($sql);
$productos = [];

if ($res) {
    while ($fila = $res->fetch_assoc()) {
        $categoria = trim((string)($fila[$colCat] ?? ''));
        if ($categoria === '') {
            continue;
        }
        $descripcion = $colDesc && isset($fila[$colDesc]) ? trim((string)$fila[$colDesc]) : '';
        if ($descripcion === '') {
            $descripcion = "Experiencia temática de " . $categoria;
        }
        $estandar = $colEstandar && isset($fila[$colEstandar]) ? (float)$fila[$colEstandar] : 280.00;
        $premium  = $colPremium && isset($fila[$colPremium]) ? (float)$fila[$colPremium] : 450.00;
        $idVal    = $colId && isset($fila[$colId]) ? (int)$fila[$colId] : 0;

        $productos[] = [
            "id"              => $idVal,
            "categoria"       => $categoria,
            "descripcion"     => $descripcion,
            "precio_estandar" => $estandar,
            "precio_premium"  => $premium,
            "activo"          => true
        ];
    }
}

$conn->close();

if (ob_get_length()) ob_clean();
echo json_encode([
    "ok" => true,
    "productos" => $productos
], JSON_UNESCAPED_UNICODE);
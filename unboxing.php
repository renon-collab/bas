<?php
// unboxing.php — Pantalla de "unboxing" interactivo que se muestra cuando el pedido se registra con éxito.
// Uso (desde carrito.php): mostrar_unboxing($idPedido, $lineas, $resumenAviso, 'categorias.html');
function mostrar_unboxing($idPedido, array $lineas, $resumen = '', $destino = 'categorias.html') {
    $cajas = array_map(function ($l) {
        return [
            'categoria' => (string)$l['categoria'],
            'version'   => (string)$l['version'],
            'cantidad'  => (int)$l['cantidad']
        ];
    }, $lineas);

    $cfg = json_encode([
        'pedido'  => (int)$idPedido,
        'cajas'   => $cajas,
        'resumen' => (string)$resumen,
        'destino' => (string)$destino
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

    if (!headers_sent()) header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
       . '<title>¡Abre tu caja! - Cubos de Misterio</title>'
       . '<link rel="preconnect" href="https://fonts.googleapis.com">'
       . '<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet">'
       . '<style>html,body{height:100%;margin:0}body{background:linear-gradient(135deg,#fff3c4 0%,#fcd3e6 50%,#e3cbf9 100%)}</style>'
       . '</head><body>'
       . '<script>try{localStorage.removeItem("cubos_carrito");}catch(e){}</script>'
       . '<script src="unboxing.js"></script>'
       . '<script>abrirUnboxing(' . $cfg . ');</script>'
       . '</body></html>';
    exit;
}
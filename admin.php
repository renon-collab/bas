<?php
session_start();
if (!isset($_SESSION['correo']) || ($_SESSION['tipo_usuario'] ?? '') !== 'Administrador') {
    header('Location: login.html');
    exit;
}
const MAX_ADMINS = 3;

$nombreAdmin = $_SESSION['nombre'] ?? 'Administrador';
$correoAdmin = $_SESSION['correo'];

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli("localhost", "root", "", "cubos_misterio");
if ($conn->connect_error) {
    die("Error de conexión con la base de datos: " . htmlspecialchars($conn->connect_error));
}
$conn->set_charset("utf8mb4");

function obtenerColumnasInfo(mysqli $conn, string $tabla): array {
    $info = [];
    $res = $conn->query("SHOW COLUMNS FROM `$tabla`");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $info[$row['Field']] = $row;
        }
    }
    return $info;
}

function buscarColumna(array $colsInfo, array $candidatos): ?string {
    $mapaLower = [];
    foreach ($colsInfo as $campo => $meta) {
        $mapaLower[strtolower($campo)] = $campo;
    }
    foreach ($candidatos as $cand) {
        $k = strtolower($cand);
        if (isset($mapaLower[$k])) {
            return $mapaLower[$k];
        }
    }
    return null;
}

function contarAdmins(mysqli $conn): int {
    $res = $conn->query("SELECT COUNT(*) AS c FROM usuarios WHERE LOWER(TRIM(Tipo_Usuario)) = 'administrador'");
    return $res ? (int)($res->fetch_assoc()['c'] ?? 0) : 0;
}

function obtenerTotalTabla(mysqli $conn, string $tabla): int {
    $res = $conn->query("SELECT COUNT(*) AS c FROM `$tabla`");
    return $res ? (int)($res->fetch_assoc()['c'] ?? 0) : 0;
}

function valorPorDefectoColumna(array $meta): string {
    if ($meta['Default'] !== null) {
        return (string)$meta['Default'];
    }
    $tipo = strtolower((string)($meta['Type'] ?? ''));
    if (strpos($tipo, 'int') !== false || strpos($tipo, 'decimal') !== false || strpos($tipo, 'float') !== false || strpos($tipo, 'double') !== false) {
        return '0';
    }
    if (strpos($tipo, 'date') !== false && strpos($tipo, 'time') === false) {
        return date('Y-m-d');
    }
    if (strpos($tipo, 'datetime') !== false || strpos($tipo, 'timestamp') !== false) {
        return date('Y-m-d H:i:s');
    }
    return '';
}

function sincronizarCategoriaTabla(mysqli $conn, string $categoria): void {
    $chkTablaCat = $conn->query("SHOW TABLES LIKE 'categorias'");
    if (!$chkTablaCat || $chkTablaCat->num_rows === 0) {
        return;
    }
    $colsCat = obtenerColumnasInfo($conn, 'categorias');
    $colNombreCat = buscarColumna($colsCat, ['nombre', 'categoria', 'titulo']);
    if (!$colNombreCat) {
        return;
    }

    $existeCat = $conn->prepare("SELECT 1 FROM `categorias` WHERE LOWER(TRIM(`$colNombreCat`)) = LOWER(TRIM(?)) LIMIT 1");
    if ($existeCat) {
        $existeCat->bind_param("s", $categoria);
        $existeCat->execute();
        $yaEsta = $existeCat->get_result()->num_rows > 0;
        $existeCat->close();

        if (!$yaEsta) {
            $datosCat = [$colNombreCat => $categoria];
            foreach ($colsCat as $campo => $meta) {
                if (isset($datosCat[$campo])) continue;
                if (strpos(strtolower((string)$meta['Extra']), 'auto_increment') !== false) continue;
                if (($meta['Null'] ?? 'YES') === 'NO' && $meta['Default'] === null) {
                    $datosCat[$campo] = valorPorDefectoColumna($meta);
                }
            }
            $camposSQL = implode(", ", array_map(fn($c) => "`$c`", array_keys($datosCat)));
            $placeholders = implode(", ", array_fill(0, count($datosCat), "?"));
            $tipos = str_repeat("s", count($datosCat));
            $vals = array_values($datosCat);

            $insCat = $conn->prepare("INSERT INTO `categorias` ($camposSQL) VALUES ($placeholders)");
            if ($insCat) {
                $insCat->bind_param($tipos, ...$vals);
                $insCat->execute();
                $insCat->close();
            }
        }
    }
}

$colsProd   = obtenerColumnasInfo($conn, 'productos');
$colsPedido = obtenerColumnasInfo($conn, 'pedidos');
$colsUser   = obtenerColumnasInfo($conn, 'usuarios');

$colIdProd   = buscarColumna($colsProd, ['id', 'id_producto', 'id_productos']);
$colIdPedido = buscarColumna($colsPedido, ['id', 'id_pedido', 'id_pedidos']);
$colIdUser   = buscarColumna($colsUser, ['id_usuario', 'id', 'id_usuarios']);

$flashTipo = 'info';
$flashMsg  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'insertar_producto') {
        $colCat  = buscarColumna($colsProd, ['categoria', 'nombre', 'titulo']);
        $colDesc = buscarColumna($colsProd, ['descripcion', 'detalle', 'subtitulo']);
        $colEst  = buscarColumna($colsProd, ['precio_estandar', 'estandar', 'precio']);
        $colPre  = buscarColumna($colsProd, ['precio_premium', 'premium']);
        $colAct  = buscarColumna($colsProd, ['activo', 'estado']);

        $categoria   = trim($_POST['categoria'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $estandar    = (float)($_POST['precio_estandar'] ?? 0);
        $premium     = (float)($_POST['precio_premium'] ?? 0);
        $activo      = isset($_POST['activo']) ? 1 : 0;

        if ($descripcion === '' && $categoria !== '') {
            $descripcion = "Experiencia temática de " . $categoria;
        }

        if ($categoria === '' || $estandar <= 0 || $premium <= 0 || !$colCat) {
            $_SESSION['flash_admin'] = ['tipo' => 'aviso', 'msg' => 'Completa categoría y precios mayores a 0 para insertar el producto.'];
        } else {
            $filaInsert = [];
            $filaInsert[$colCat] = $categoria;
            if ($colDesc) $filaInsert[$colDesc] = $descripcion;
            if ($colEst)  $filaInsert[$colEst]  = $estandar;
            if ($colPre)  $filaInsert[$colPre]  = $premium;
            if ($colAct) {
                $tipoAct = strtolower((string)($colsProd[$colAct]['Type'] ?? ''));
                $filaInsert[$colAct] = (strpos($tipoAct, 'int') !== false || strpos($tipoAct, 'tinyint') !== false)
                    ? $activo
                    : ($activo ? 'Activo' : 'Inactivo');
            }

            foreach ($colsProd as $campo => $meta) {
                if (isset($filaInsert[$campo])) continue;
                if (strpos(strtolower((string)$meta['Extra']), 'auto_increment') !== false) continue;
                if (($meta['Null'] ?? 'YES') === 'NO' && $meta['Default'] === null) {
                    $filaInsert[$campo] = valorPorDefectoColumna($meta);
                }
            }

            $camposSQL = implode(", ", array_map(fn($c) => "`$c`", array_keys($filaInsert)));
            $placeholders = implode(", ", array_fill(0, count($filaInsert), "?"));
            $tipos = str_repeat("s", count($filaInsert));
            $vals = array_map(fn($v) => (string)$v, array_values($filaInsert));

            $stmt = $conn->prepare("INSERT INTO `productos` ($camposSQL) VALUES ($placeholders)");
            if ($stmt && $stmt->bind_param($tipos, ...$vals) && $stmt->execute()) {
                sincronizarCategoriaTabla($conn, $categoria);
                $_SESSION['flash_admin'] = ['tipo' => 'exito', 'msg' => 'Producto "' . $categoria . '" guardado completo en la base de datos.'];
            } else {
                $_SESSION['flash_admin'] = ['tipo' => 'error', 'msg' => 'No se pudo insertar el producto: ' . $conn->error];
            }
            if ($stmt) $stmt->close();
        }
        header('Location: admin.php?tabla=productos&op=insertar#productos');
        exit;
    }

    if ($accion === 'actualizar_producto' && $colIdProd) {
        $id      = (int)($_POST['id'] ?? 0);
        $colCat  = buscarColumna($colsProd, ['categoria', 'nombre', 'titulo']);
        $colDesc = buscarColumna($colsProd, ['descripcion', 'detalle', 'subtitulo']);
        $colEst  = buscarColumna($colsProd, ['precio_estandar', 'estandar', 'precio']);
        $colPre  = buscarColumna($colsProd, ['precio_premium', 'premium']);
        $colAct  = buscarColumna($colsProd, ['activo', 'estado']);

        $categoria   = trim($_POST['categoria'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $estandar    = (float)($_POST['precio_estandar'] ?? 0);
        $premium     = (float)($_POST['precio_premium'] ?? 0);
        $activo      = isset($_POST['activo']) ? 1 : 0;

        if ($id <= 0 || $categoria === '' || $estandar <= 0 || $premium <= 0 || !$colCat) {
            $_SESSION['flash_admin'] = ['tipo' => 'aviso', 'msg' => 'Verifica el ID y los datos del producto antes de actualizar.'];
        } else {
            if ($descripcion === '') {
                $descripcion = "Experiencia temática de " . $categoria;
            }

            $sets = ["`$colCat` = ?"];
            $tipos = "s";
            $vals = [$categoria];

            if ($colDesc) {
                $sets[] = "`$colDesc` = ?";
                $tipos .= "s";
                $vals[] = $descripcion;
            }
            if ($colEst) {
                $sets[] = "`$colEst` = ?";
                $tipos .= "d";
                $vals[] = $estandar;
            }
            if ($colPre) {
                $sets[] = "`$colPre` = ?";
                $tipos .= "d";
                $vals[] = $premium;
            }
            if ($colAct) {
                $tipoAct = strtolower((string)($colsProd[$colAct]['Type'] ?? ''));
                $valAct = (strpos($tipoAct, 'int') !== false || strpos($tipoAct, 'tinyint') !== false)
                    ? $activo
                    : ($activo ? 'Activo' : 'Inactivo');
                $sets[] = "`$colAct` = ?";
                $tipos .= (is_int($valAct) ? "i" : "s");
                $vals[] = $valAct;
            }

            $tipos .= "i";
            $vals[] = $id;

            $sql = "UPDATE `productos` SET " . implode(", ", $sets) . " WHERE `$colIdProd` = ?";
            $stmt = $conn->prepare($sql);
            if ($stmt && $stmt->bind_param($tipos, ...$vals) && $stmt->execute()) {
                sincronizarCategoriaTabla($conn, $categoria);
                $_SESSION['flash_admin'] = ['tipo' => 'exito', 'msg' => 'Producto #' . $id . ' actualizado sin perder datos.'];
            } else {
                $_SESSION['flash_admin'] = ['tipo' => 'error', 'msg' => 'No se pudo actualizar el producto #' . $id . ': ' . $conn->error];
            }
            if ($stmt) $stmt->close();
        }
        header('Location: admin.php?tabla=productos&op=actualizar#productos');
        exit;
    }

    if ($accion === 'confirmar_eliminar_producto' && $colIdProd) {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            // Buscamos la columna que maneja el estado activo/inactivo en tu tabla productos
            $colAct = buscarColumna($colsProd, ['activo', 'estado']);
            
            if ($colAct) {
                $tipoAct = strtolower((string)($colsProd[$colAct]['Type'] ?? ''));
                // Si la columna es numérica (tinyint/int) ponemos 0, si es texto ponemos 'Inactivo'
                $valInactivo = (strpos($tipoAct, 'int') !== false || strpos($tipoAct, 'tinyint') !== false) ? 0 : 'Inactivo';

                // BORRADO LÓGICO: Actualizamos a inactivo en lugar de borrar la fila
                $stmt = $conn->prepare("UPDATE `productos` SET `$colAct` = ? WHERE `$colIdProd` = ?");
                $tipoParam = is_int($valInactivo) ? "i" : "s";
                
                if ($stmt && $stmt->bind_param($tipoParam . "i", $valInactivo, $id) && $stmt->execute()) {
                    $_SESSION['flash_admin'] = ['tipo' => 'exito', 'msg' => 'Categoría de temporada #' . $id . ' ocultada correctamente (historial de compras protegido).'];
                } else {
                    $_SESSION['flash_admin'] = ['tipo' => 'error', 'msg' => 'No se pudo actualizar el estado del producto #' . $id . '.'];
                }
                if ($stmt) $stmt->close();
            } else {
                // Respaldo de seguridad por si no existiera la columna activo
                $stmt = $conn->prepare("DELETE FROM `productos` WHERE `$colIdProd` = ?");
                if ($stmt && $stmt->bind_param("i", $id) && $stmt->execute()) {
                    $_SESSION['flash_admin'] = ['tipo' => 'exito', 'msg' => 'Producto #' . $id . ' eliminado físicamente.'];
                }
                if ($stmt) $stmt->close();
            }
        }
        header('Location: admin.php?tabla=productos&op=eliminar#productos');
        exit;
    }

    if ($accion === 'insertar_pedido') {
        $colCli = buscarColumna($colsPedido, ['nombre_cliente', 'cliente', 'nombre']);
        $colCor = buscarColumna($colsPedido, ['correo_cliente', 'correo', 'email']);
        $colRes = buscarColumna($colsPedido, ['resumen_productos', 'resumen', 'productos', 'categoria']);
        $colTot = buscarColumna($colsPedido, ['total', 'monto']);
        $colEst = buscarColumna($colsPedido, ['estado', 'estatus']);

        $cliente = trim($_POST['nombre_cliente'] ?? '');
        $correo  = trim($_POST['correo_cliente'] ?? '');
        $resumen = trim($_POST['resumen_productos'] ?? '');
        $total   = (float)($_POST['total'] ?? 0);
        $estado  = trim($_POST['estado'] ?? 'Pagado');

        if ($cliente === '' || $resumen === '' || $total <= 0) {
            $_SESSION['flash_admin'] = ['tipo' => 'aviso', 'msg' => 'Completa cliente, resumen de productos y total mayor a 0.'];
        } else {
            $filaInsert = [];
            if ($colCli) $filaInsert[$colCli] = $cliente;
            if ($colCor) $filaInsert[$colCor] = $correo !== '' ? $correo : 'sin-correo@cubosdemisterio.com';
            if ($colRes) $filaInsert[$colRes] = $resumen;
            if ($colTot) $filaInsert[$colTot] = $total;
            if ($colEst) $filaInsert[$colEst] = $estado !== '' ? $estado : 'Pagado';

            foreach ($colsPedido as $campo => $meta) {
                if (isset($filaInsert[$campo])) continue;
                if (strpos(strtolower((string)$meta['Extra']), 'auto_increment') !== false) continue;
                if (($meta['Null'] ?? 'YES') === 'NO' && $meta['Default'] === null) {
                    $filaInsert[$campo] = valorPorDefectoColumna($meta);
                }
            }

            $camposSQL = implode(", ", array_map(fn($c) => "`$c`", array_keys($filaInsert)));
            $placeholders = implode(", ", array_fill(0, count($filaInsert), "?"));
            $tipos = str_repeat("s", count($filaInsert));
            $vals = array_map(fn($v) => (string)$v, array_values($filaInsert));

            $stmt = $conn->prepare("INSERT INTO `pedidos` ($camposSQL) VALUES ($placeholders)");
            if ($stmt && $stmt->bind_param($tipos, ...$vals) && $stmt->execute()) {
                $_SESSION['flash_admin'] = ['tipo' => 'exito', 'msg' => 'Pedido de "' . $cliente . '" registrado correctamente.'];
            } else {
                $_SESSION['flash_admin'] = ['tipo' => 'error', 'msg' => 'No se pudo insertar el pedido: ' . $conn->error];
            }
            if ($stmt) $stmt->close();
        }
        header('Location: admin.php?tabla=pedidos&op=insertar#pedidos');
        exit;
    }

    if ($accion === 'actualizar_pedido' && $colIdPedido) {
        $id     = (int)($_POST['id'] ?? 0);
        $colCli = buscarColumna($colsPedido, ['nombre_cliente', 'cliente', 'nombre']);
        $colCor = buscarColumna($colsPedido, ['correo_cliente', 'correo', 'email']);
        $colRes = buscarColumna($colsPedido, ['resumen_productos', 'resumen', 'productos', 'categoria']);
        $colTot = buscarColumna($colsPedido, ['total', 'monto']);
        $colEst = buscarColumna($colsPedido, ['estado', 'estatus']);

        $cliente = trim($_POST['nombre_cliente'] ?? '');
        $correo  = trim($_POST['correo_cliente'] ?? '');
        $resumen = trim($_POST['resumen_productos'] ?? '');
        $total   = (float)($_POST['total'] ?? 0);
        $estado  = trim($_POST['estado'] ?? 'Pagado');

        if ($id <= 0 || $cliente === '' || $resumen === '' || $total <= 0) {
            $_SESSION['flash_admin'] = ['tipo' => 'aviso', 'msg' => 'Verifica el ID y los datos del pedido antes de actualizar.'];
        } else {
            $sets = [];
            $tipos = "";
            $vals = [];

            if ($colCli) { $sets[] = "`$colCli` = ?"; $tipos .= "s"; $vals[] = $cliente; }
            if ($colCor) { $sets[] = "`$colCor` = ?"; $tipos .= "s"; $vals[] = $correo; }
            if ($colRes) { $sets[] = "`$colRes` = ?"; $tipos .= "s"; $vals[] = $resumen; }
            if ($colTot) { $sets[] = "`$colTot` = ?"; $tipos .= "d"; $vals[] = $total; }
            if ($colEst) { $sets[] = "`$colEst` = ?"; $tipos .= "s"; $vals[] = $estado; }

            if (!empty($sets)) {
                $tipos .= "i";
                $vals[] = $id;
                $sql = "UPDATE `pedidos` SET " . implode(", ", $sets) . " WHERE `$colIdPedido` = ?";
                $stmt = $conn->prepare($sql);
                if ($stmt && $stmt->bind_param($tipos, ...$vals) && $stmt->execute()) {
                    $_SESSION['flash_admin'] = ['tipo' => 'exito', 'msg' => 'Pedido #' . $id . ' actualizado sin perder datos.'];
                } else {
                    $_SESSION['flash_admin'] = ['tipo' => 'error', 'msg' => 'No se pudo actualizar el pedido #' . $id . ': ' . $conn->error];
                }
                if ($stmt) $stmt->close();
            }
        }
        header('Location: admin.php?tabla=pedidos&op=actualizar#pedidos');
        exit;
    }

    if ($accion === 'confirmar_eliminar_pedido' && $colIdPedido) {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM `pedidos` WHERE `$colIdPedido` = ?");
            if ($stmt && $stmt->bind_param("i", $id) && $stmt->execute()) {
                $_SESSION['flash_admin'] = ['tipo' => 'exito', 'msg' => 'Eliminación confirmada: pedido #' . $id . ' eliminado.'];
            } else {
                $_SESSION['flash_admin'] = ['tipo' => 'error', 'msg' => 'No se pudo eliminar el pedido #' . $id . '.'];
            }
            if ($stmt) $stmt->close();
        }
        header('Location: admin.php?tabla=pedidos&op=eliminar#pedidos');
        exit;
    }

    if ($accion === 'insertar_usuario') {
        $colNom  = buscarColumna($colsUser, ['Nombre', 'nombre']);
        $colApe  = buscarColumna($colsUser, ['Apellidos', 'apellidos']);
        $colCor  = buscarColumna($colsUser, ['Correo', 'correo', 'email']);
        $colPass = buscarColumna($colsUser, ['Password', 'password', 'contrasena']);
        $colRol  = buscarColumna($colsUser, ['Tipo_Usuario', 'tipo_usuario', 'rol']);
        $colEst  = buscarColumna($colsUser, ['Estado', 'estado']);

        $nombre    = trim($_POST['nombre'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $correo    = trim($_POST['correo'] ?? '');
        $password  = (string)($_POST['password'] ?? '');
        $rolSolic  = ($_POST['rol'] ?? 'Cliente') === 'Administrador' ? 'Administrador' : 'Cliente';
        $estado    = trim($_POST['estado'] ?? 'Activo');

        if ($nombre === '' || $correo === '' || strlen($password) < 6) {
            $_SESSION['flash_admin'] = ['tipo' => 'aviso', 'msg' => 'Completa nombre, correo y una contraseña de mínimo 6 caracteres.'];
        } elseif ($rolSolic === 'Administrador' && contarAdmins($conn) >= MAX_ADMINS) {
            $_SESSION['flash_admin'] = ['tipo' => 'aviso', 'msg' => 'Solo puede haber un máximo de ' . MAX_ADMINS . ' administradores.'];
        } else {
            $filaInsert = [];
            if ($colNom)  $filaInsert[$colNom]  = $nombre;
            if ($colApe)  $filaInsert[$colApe]  = $apellidos;
            if ($colCor)  $filaInsert[$colCor]  = $correo;
            if ($colPass) $filaInsert[$colPass] = password_hash($password, PASSWORD_DEFAULT);
            if ($colRol)  $filaInsert[$colRol]  = $rolSolic;
            if ($colEst)  $filaInsert[$colEst]  = $estado !== '' ? $estado : 'Activo';

            foreach ($colsUser as $campo => $meta) {
                if (isset($filaInsert[$campo])) continue;
                if (strpos(strtolower((string)$meta['Extra']), 'auto_increment') !== false) continue;
                if (($meta['Null'] ?? 'YES') === 'NO' && $meta['Default'] === null) {
                    $filaInsert[$campo] = valorPorDefectoColumna($meta);
                }
            }

            $camposSQL = implode(", ", array_map(fn($c) => "`$c`", array_keys($filaInsert)));
            $placeholders = implode(", ", array_fill(0, count($filaInsert), "?"));
            $tipos = str_repeat("s", count($filaInsert));
            $vals = array_map(fn($v) => (string)$v, array_values($filaInsert));

            $stmt = $conn->prepare("INSERT INTO `usuarios` ($camposSQL) VALUES ($placeholders)");
            if ($stmt && $stmt->bind_param($tipos, ...$vals) && $stmt->execute()) {
                $_SESSION['flash_admin'] = ['tipo' => 'exito', 'msg' => 'Usuario "' . $nombre . '" agregado correctamente.'];
            } else {
                $_SESSION['flash_admin'] = ['tipo' => 'error', 'msg' => 'No se pudo insertar el usuario (revisa si el correo ya existe).'];
            }
            if ($stmt) $stmt->close();
        }
        header('Location: admin.php?tabla=usuarios&op=insertar#usuarios');
        exit;
    }

    if ($accion === 'actualizar_usuario' && $colIdUser) {
        $id      = (int)($_POST['id_usuario'] ?? 0);
        $colNom  = buscarColumna($colsUser, ['Nombre', 'nombre']);
        $colApe  = buscarColumna($colsUser, ['Apellidos', 'apellidos']);
        $colCor  = buscarColumna($colsUser, ['Correo', 'correo', 'email']);
        $colPass = buscarColumna($colsUser, ['Password', 'password', 'contrasena']);
        $colRol  = buscarColumna($colsUser, ['Tipo_Usuario', 'tipo_usuario', 'rol']);
        $colEst  = buscarColumna($colsUser, ['Estado', 'estado']);

        $nombre    = trim($_POST['nombre'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $correo    = trim($_POST['correo'] ?? '');
        $password  = (string)($_POST['password'] ?? '');
        $rolNuevo  = ($_POST['rol'] ?? 'Cliente') === 'Administrador' ? 'Administrador' : 'Cliente';
        $estado    = trim($_POST['estado'] ?? 'Activo');

        if ($id <= 0 || $nombre === '' || $correo === '') {
            $_SESSION['flash_admin'] = ['tipo' => 'aviso', 'msg' => 'Selecciona un usuario válido y completa nombre y correo.'];
        } else {
            $actualRol = 'Cliente';
            if ($colRol) {
                $chk = $conn->prepare("SELECT `$colRol` AS r FROM `usuarios` WHERE `$colIdUser` = ? LIMIT 1");
                if ($chk) {
                    $chk->bind_param("i", $id);
                    $chk->execute();
                    $actualRol = (string)($chk->get_result()->fetch_assoc()['r'] ?? 'Cliente');
                    $chk->close();
                }
            }
            $yaEraAdmin = (stripos($actualRol, 'admin') !== false);

            if ($rolNuevo === 'Administrador' && !$yaEraAdmin && contarAdmins($conn) >= MAX_ADMINS) {
                $_SESSION['flash_admin'] = ['tipo' => 'aviso', 'msg' => 'Solo puede haber un máximo de ' . MAX_ADMINS . ' administradores.'];
            } else {
                $sets = [];
                $tipos = "";
                $vals = [];

                if ($colNom)  { $sets[] = "`$colNom` = ?";  $tipos .= "s"; $vals[] = $nombre; }
                if ($colApe)  { $sets[] = "`$colApe` = ?";  $tipos .= "s"; $vals[] = $apellidos; }
                if ($colCor)  { $sets[] = "`$colCor` = ?";  $tipos .= "s"; $vals[] = $correo; }
                if ($colRol)  { $sets[] = "`$colRol` = ?";  $tipos .= "s"; $vals[] = $rolNuevo; }
                if ($colEst)  { $sets[] = "`$colEst` = ?";  $tipos .= "s"; $vals[] = $estado; }
                if ($colPass && strlen($password) >= 6) {
                    $sets[] = "`$colPass` = ?";
                    $tipos .= "s";
                    $vals[] = password_hash($password, PASSWORD_DEFAULT);
                }

                if (!empty($sets)) {
                    $tipos .= "i";
                    $vals[] = $id;
                    $sql = "UPDATE `usuarios` SET " . implode(", ", $sets) . " WHERE `$colIdUser` = ?";
                    $stmt = $conn->prepare($sql);
                    if ($stmt && $stmt->bind_param($tipos, ...$vals) && $stmt->execute()) {
                        $_SESSION['flash_admin'] = ['tipo' => 'exito', 'msg' => 'Usuario #' . $id . ' actualizado sin perder datos.'];
                    } else {
                        $_SESSION['flash_admin'] = ['tipo' => 'error', 'msg' => 'No se pudo actualizar el usuario #' . $id . ': ' . $conn->error];
                    }
                    if ($stmt) $stmt->close();
                }
            }
        }
        header('Location: admin.php?tabla=usuarios&op=actualizar#usuarios');
        exit;
    }

    if ($accion === 'confirmar_eliminar_usuario' && $colIdUser) {
        $id = (int)($_POST['id_usuario'] ?? 0);
        $colRol = buscarColumna($colsUser, ['Tipo_Usuario', 'tipo_usuario', 'rol']);
        if ($id > 0) {
            $sql = $colRol
                ? "DELETE FROM `usuarios` WHERE `$colIdUser` = ? AND LOWER(TRIM(`$colRol`)) != 'administrador'"
                : "DELETE FROM `usuarios` WHERE `$colIdUser` = ?";
            $stmt = $conn->prepare($sql);
            if ($stmt && $stmt->bind_param("i", $id) && $stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    $_SESSION['flash_admin'] = ['tipo' => 'exito', 'msg' => 'Eliminación confirmada: usuario #' . $id . ' eliminado.'];
                } else {
                    $_SESSION['flash_admin'] = ['tipo' => 'aviso', 'msg' => 'No se eliminó el usuario #' . $id . ' (verifica si es administrador).'];
                }
            } else {
                $_SESSION['flash_admin'] = ['tipo' => 'error', 'msg' => 'No se pudo eliminar el usuario #' . $id . '.'];
            }
            if ($stmt) $stmt->close();
        }
        header('Location: admin.php?tabla=usuarios&op=eliminar#usuarios');
        exit;
    }
}

if (isset($_SESSION['flash_admin']) && is_array($_SESSION['flash_admin'])) {
    $flashTipo = $_SESSION['flash_admin']['tipo'] ?? 'info';
    $flashMsg  = $_SESSION['flash_admin']['msg'] ?? '';
    unset($_SESSION['flash_admin']);
}

// Detectar si hay filtro de fecha por GET o POST
$filtroFechaInicio = trim($_GET['fecha_inicio'] ?? $_POST['fecha_inicio'] ?? '');
$filtroFechaFin    = trim($_GET['fecha_fin'] ?? $_POST['fecha_fin'] ?? '');

$sqlPedidos = "SELECT * FROM `pedidos`";
$wherePedidos = [];
$paramsVal = [];
$paramsTipo = "";

// Buscamos la columna de fecha en la tabla pedidos
$colFecha = buscarColumna($colsPedido, ['fecha', 'fecha_pedido', 'created_at', 'fecha_creacion', 'timestamp']);

if ($colFecha) {
    if ($filtroFechaInicio !== '' && $filtroFechaFin !== '') {
        $wherePedidos[] = "DATE(`$colFecha`) BETWEEN ? AND ?";
        $paramsVal[] = $filtroFechaInicio;
        $paramsVal[] = $filtroFechaFin;
        $paramsTipo .= "ss";
    } elseif ($filtroFechaInicio !== '') {
        $wherePedidos[] = "DATE(`$colFecha`) = ?";
        $paramsVal[] = $filtroFechaInicio;
        $paramsTipo .= "s";
    }
}

if (!empty($wherePedidos)) {
    $sqlPedidos .= " WHERE " . implode(" AND ", $wherePedidos);
}

if ($colIdPedido) {
    $sqlPedidos .= " ORDER BY `$colIdPedido` DESC";
}

// Ejecutar consulta de pedidos de forma segura
if (!empty($paramsVal)) {
    $stmtPed = $conn->prepare($sqlPedidos);
    if ($stmtPed) {
        $stmtPed->bind_param($paramsTipo, ...$paramsVal);
        $stmtPed->execute();
        $resPedidos = $stmtPed->get_result();
    } else {
        $resPedidos = $conn->query($sqlPedidos);
    }
} else {
    $resPedidos = $conn->query($sqlPedidos);
}

// Y asegúrate de incluir el campo 'fecha' al armar el arreglo $listaPedidos:
if ($resPedidos) {
    $idx = 1;
    $cCli  = buscarColumna($colsPedido, ['nombre_cliente', 'cliente', 'nombre']);
    $cCor  = buscarColumna($colsPedido, ['correo_cliente', 'correo', 'email']);
    $cRes  = buscarColumna($colsPedido, ['resumen_productos', 'resumen', 'productos', 'categoria']);
    $cTot  = buscarColumna($colsPedido, ['total', 'monto']);
    $cEst  = buscarColumna($colsPedido, ['estado', 'estatus']);
    $cFech = buscarColumna($colsPedido, ['fecha', 'fecha_pedido', 'created_at']);

    while ($r = $resPedidos->fetch_assoc()) {
        $listaPedidos[] = [
            'id'      => ($colIdPedido && isset($r[$colIdPedido])) ? (int)$r[$colIdPedido] : $idx++,
            'cliente' => $cCli ? (string)($r[$cCli] ?? '') : '',
            'correo'  => $cCor ? (string)($r[$cCor] ?? '') : '',
            'resumen' => $cRes ? (string)($r[$cRes] ?? '') : '',
            'total'   => $cTot ? (float)($r[$cTot] ?? 0) : 0.0,
            'estado'  => $cEst ? (string)($r[$cEst] ?? 'Pagado') : 'Pagado',
            'fecha'   => $cFech ? (string)($r[$cFech] ?? '') : '', // Captura la fecha real del pedido
        ];
    }
}

$listaProductos = [];
$resProductos = $conn->query("SELECT * FROM `productos`" . ($colIdProd ? " ORDER BY `$colIdProd` DESC" : ""));
if ($resProductos) {
    $idx = 1;
    $pCat  = buscarColumna($colsProd, ['categoria', 'nombre', 'titulo']);
    $pDesc = buscarColumna($colsProd, ['descripcion', 'detalle', 'subtitulo']);
    $pEst  = buscarColumna($colsProd, ['precio_estandar', 'estandar', 'precio']);
    $pPre  = buscarColumna($colsProd, ['precio_premium', 'premium']);
    $pAct  = buscarColumna($colsProd, ['activo', 'estado']);
    while ($r = $resProductos->fetch_assoc()) {
        $valAct = $pAct ? ($r[$pAct] ?? 1) : 1;
        $esActivo = is_numeric($valAct)
            ? ((int)$valAct === 1)
            : (in_array(strtolower(trim((string)$valAct)), ['1', 'si', 'sí', 'activo', 'true'], true));
        $catTxt = $pCat ? (string)($r[$pCat] ?? '') : '';
        $descTxt = $pDesc ? (string)($r[$pDesc] ?? '') : '';
        if ($descTxt === '' && $catTxt !== '') {
            $descTxt = "Experiencia temática de " . $catTxt;
        }
        $listaProductos[] = [
            'id'          => ($colIdProd && isset($r[$colIdProd])) ? (int)$r[$colIdProd] : $idx++,
            'categoria'   => $catTxt,
            'descripcion' => $descTxt,
            'estandar'    => $pEst ? (float)($r[$pEst] ?? 0) : 0.0,
            'premium'     => $pPre ? (float)($r[$pPre] ?? 0) : 0.0,
            'activo'      => $esActivo,
        ];
    }
}

$listaUsuarios = [];
$resUsuarios = $conn->query("SELECT * FROM `usuarios`" . ($colIdUser ? " ORDER BY `$colIdUser` DESC" : ""));
if ($resUsuarios) {
    $idx = 1;
    $uNom = buscarColumna($colsUser, ['Nombre', 'nombre']);
    $uApe = buscarColumna($colsUser, ['Apellidos', 'apellidos']);
    $uCor = buscarColumna($colsUser, ['Correo', 'correo', 'email']);
    $uRol = buscarColumna($colsUser, ['Tipo_Usuario', 'tipo_usuario', 'rol']);
    $uEst = buscarColumna($colsUser, ['Estado', 'estado']);
    while ($r = $resUsuarios->fetch_assoc()) {
        $rolVal = $uRol ? trim((string)($r[$uRol] ?? 'Cliente')) : 'Cliente';
        $listaUsuarios[] = [
            'id'        => ($colIdUser && isset($r[$colIdUser])) ? (int)$r[$colIdUser] : $idx++,
            'nombre'    => $uNom ? (string)($r[$uNom] ?? '') : '',
            'apellidos' => $uApe ? (string)($r[$uApe] ?? '') : '',
            'correo'    => $uCor ? (string)($r[$uCor] ?? '') : '',
            'rol'       => (stripos($rolVal, 'admin') !== false) ? 'Administrador' : 'Cliente',
            'estado'    => $uEst ? (string)($r[$uEst] ?? 'Activo') : 'Activo',
        ];
    }
}

$totalUsuarios  = obtenerTotalTabla($conn, 'usuarios');
$totalClientes  = (int)($conn->query("SELECT COUNT(*) c FROM `usuarios` WHERE LOWER(TRIM(Tipo_Usuario)) != 'administrador'")->fetch_assoc()['c'] ?? 0);
$totalAdmins    = contarAdmins($conn);
$totalPedidos   = obtenerTotalTabla($conn, 'pedidos');
$totalProductos = obtenerTotalTabla($conn, 'productos');

require __DIR__ . '/admin_vista.php';
$conn->close();
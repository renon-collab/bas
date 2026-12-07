<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo - Cubos de Misterio</title>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif;
            background: linear-gradient(90deg, #fce5c8 0%, #f6ddf0 36%, #e5dcfb 70%, #f9dcf0 100%);
            color: #242634;
        }

        .misterio-script {
            font-family: 'Caveat', cursive;
            font-weight: 700;
            color: #6b3ce0;
            font-size: 1.25em;
        }

        .header {
            background: rgba(245, 239, 252, 0.92);
            backdrop-filter: blur(8px);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e1d9ee;
            gap: 16px;
            flex-wrap: wrap;
        }

        .header-marca {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-box {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(145deg, #8b5cf6, #6534dc);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18px;
            box-shadow: 0 6px 14px rgba(101, 52, 220, 0.22);
        }

        .nav {
            display: flex;
            gap: 18px;
        }

        .nav a {
            text-decoration: none;
            color: #3f4558;
            font-weight: 700;
            font-size: 14px;
        }

        .nav a:hover {
            color: #6534dc;
        }

        .header-sesion {
            display: flex;
            align-items: center;
        }

        .admin-nombre {
            color: #555b6e;
            font-weight: 600;
            margin-right: 14px;
            font-size: 14px;
        }

        .btn-cerrar-sesion {
            text-decoration: none;
            color: #d93848;
            font-weight: 700;
            font-size: 14px;
        }

        main {
            max-width: 1220px;
            margin: 24px auto 40px;
            padding: 0 20px;
        }

        .panel-resumen-card {
            background: #f5effc;
            border-radius: 22px;
            padding: 24px 28px;
            box-shadow: 0 18px 40px rgba(85, 52, 168, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.75);
            margin-bottom: 22px;
        }

        .panel-resumen-card h1 {
            margin: 0 0 4px;
            font-size: 24px;
            font-weight: 700;
            color: #222533;
        }

        .descripcion {
            color: #5f6475;
            margin: 0 0 18px;
            font-size: 13.5px;
        }

        .grid-botones {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }

        .btn-tabla {
            background: linear-gradient(90deg, #7c4dff, #6534dc);
            color: #ffffff;
            border: 2px solid transparent;
            padding: 12px 16px;
            border-radius: 11px;
            font-weight: 700;
            font-family: inherit;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(101, 52, 220, 0.2);
            transition: transform 0.15s, filter 0.15s, box-shadow 0.15s;
        }

        .btn-tabla:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
        }

        .btn-tabla.activa {
            background: linear-gradient(90deg, #5d29d6, #4518b5);
            box-shadow: 0 0 0 3px rgba(124, 77, 255, 0.28);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
        }

        .stat {
            background: #ffffff;
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid #e4dcf2;
        }

        .stat .num {
            font-size: 22px;
            font-weight: 700;
            color: #6534dc;
            margin-bottom: 2px;
        }

        .stat .lbl {
            font-size: 12.5px;
            color: #5f6475;
            font-weight: 600;
        }

        .pizarron-crud {
            display: grid;
            grid-template-columns: 240px 1fr;
            gap: 20px;
            align-items: start;
        }

        .menu-izquierdo {
            background: #f5effc;
            border-radius: 20px;
            padding: 20px 16px;
            box-shadow: 0 18px 40px rgba(85, 52, 168, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.75);
        }

        .menu-izquierdo-titulo {
            margin: 0 0 6px;
            font-size: 17px;
            font-weight: 700;
            color: #222533;
            padding: 0 6px;
        }

        .menu-izquierdo-sub {
            margin: 0 0 14px;
            font-size: 12px;
            color: #6534dc;
            font-weight: 700;
            padding: 0 6px;
        }

        .lista-operaciones {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .btn-op {
            width: 100%;
            text-align: left;
            padding: 11px 14px;
            border-radius: 11px;
            border: 1px solid #dfd5f2;
            background: #ffffff;
            color: #2d3142;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.15s ease;
        }

        .btn-op:hover {
            border-color: #7c4dff;
            color: #6534dc;
            background: #faf6ff;
        }

        .btn-op.activa {
            background: linear-gradient(90deg, #7c4dff, #6534dc);
            color: #ffffff;
            border-color: transparent;
            box-shadow: 0 8px 16px rgba(101, 52, 220, 0.22);
        }

        .area-trabajo {
            background: #f5effc;
            border-radius: 22px;
            padding: 26px 28px;
            box-shadow: 0 18px 40px rgba(85, 52, 168, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.75);
            min-width: 0;
        }

        .cabecera-op {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e4dcf2;
        }

        .cabecera-op h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #222533;
        }

        .pill-tabla {
            background: #e8dffb;
            color: #5b2fd4;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .caja-formulario, .caja-busqueda, .caja-confirmar {
            background: #ffffff;
            border: 1px solid #e4dcf2;
            border-radius: 15px;
            padding: 18px;
            margin-bottom: 18px;
        }

        .caja-confirmar {
            border-color: #f3b8be;
            background: #fff9fa;
        }

        .grid-campos {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .campo {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .campo label {
            font-size: 12.5px;
            font-weight: 700;
            color: #2d3142;
        }

        .campo input, .campo select, .busqueda-fila input, .busqueda-fila select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #dcd3ec;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            background: #ffffff;
            color: #1f2430;
        }

        .busqueda-fila {
            display: grid;
            grid-template-columns: 200px 1fr auto;
            gap: 10px;
            align-items: center;
        }

        .check-fila {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 600;
            color: #2d3142;
            margin-right: 14px;
        }

        .btn-accion {
            background: linear-gradient(90deg, #7c4dff, #6534dc);
            color: #ffffff;
            border: none;
            padding: 10px 16px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-accion:hover {
            filter: brightness(1.05);
        }

        .btn-secundario {
            background: #ede4fa;
            color: #4a23b8;
            border: 1px solid #d4c4f2;
            padding: 9px 14px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-confirmar-eliminar {
            background: #d93848;
            color: #ffffff;
            border: none;
            padding: 11px 18px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-confirmar-eliminar:hover {
            background: #b92837;
        }

        .btn-mini {
            background: #6534dc;
            color: #ffffff;
            border: none;
            padding: 6px 10px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-mini.peligro {
            background: #e5484d;
        }

        .tabla-wrap {
            width: 100%;
            overflow-x: auto;
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e4dcf2;
        }

        table {
    width: 100%;
    table-layout: fixed; 
    border-collapse: collapse;
    font-size: 13px;
}
#tablaRegistros th:nth-child(1), #tablaRegistros td:nth-child(1) { width: 6%; }   /* ID */
#tablaRegistros th:nth-child(2), #tablaRegistros td:nth-child(2) { width: 16%; }  /* Cliente */
#tablaRegistros th:nth-child(3), #tablaRegistros td:nth-child(3) { width: 18%; }  /* Correo */
#tablaRegistros th:nth-child(4), #tablaRegistros td:nth-child(4) { width: 15%; }  /* Fecha de compra */
#tablaRegistros th:nth-child(5), #tablaRegistros td:nth-child(5) { width: 22%; }  /* Resumen */
#tablaRegistros th:nth-child(6), #tablaRegistros td:nth-child(6) { width: 11%; }  /* Total */
#tablaRegistros th:nth-child(7), #tablaRegistros td:nth-child(7) { width: 12%; }  /* Estado */ 

th, td {
    padding: 10px 12px;
    border-bottom: 1px solid #efeaf7;
    text-align: left;
    vertical-align: middle;
    word-break: normal;
    overflow-wrap: break-word;
    white-space: normal;
}

        th {
            background: #ede4fa;
            font-weight: 700;
            color: #352959;
            white-space: nowrap;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-block;
        }

        .badge-admin {
            background: #e8dffb;
            color: #5b2fd4;
        }

        .badge-cliente {
            background: #e6f5ed;
            color: #1f7a4c;
        }

        .alerta {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-weight: 700;
            font-size: 13.5px;
        }

        .alerta-exito {
            background: #e4f6ee;
            color: #16653e;
            border: 1px solid #9ad9bc;
        }

        .alerta-aviso {
            background: #fff4dc;
            color: #8a5300;
            border: 1px solid #f2c97d;
        }

        .alerta-error {
            background: #fdeaea;
            color: #b4233c;
            border: 1px solid #f5b5be;
        }

        .resumen-seleccion {
            font-size: 13px;
            color: #352959;
            margin-bottom: 12px;
            line-height: 1.5;
        }

        @media (max-width: 860px) {
            .pizarron-crud {
                grid-template-columns: 1fr;
            }
            .busqueda-fila {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<script src="varita.js"></script>
<body>
    <header class="header">
        <div class="header-marca">
            <div class="logo-box">?</div>
            <strong>CUBOS DE <span class="misterio-script">Misterio</span></strong>
        </div>
        <nav class="nav">
            <a href="admin.php">Panel</a>
            <a href="categorias.html">Ver sitio</a>
        </nav>
        <div class="header-sesion">
            <span class="admin-nombre"><?php echo htmlspecialchars($nombreAdmin); ?></span>
            <a href="logout.php" class="btn-cerrar-sesion">Cerrar sesión</a>
        </div>
    </header>

    <main>
        <?php if ($flashMsg !== ''):
            $claseAlerta = $flashTipo === 'exito' ? 'alerta-exito' : ($flashTipo === 'error' ? 'alerta-error' : 'alerta-aviso');
        ?>
            <div class="alerta <?php echo $claseAlerta; ?>"><?php echo htmlspecialchars($flashMsg); ?></div>
        <?php endif; ?>

        <section class="panel-resumen-card">
            <h1>Panel Administrativo</h1>
            <p class="descripcion">Selecciona una tabla y utiliza el menú izquierdo de Insertar, Eliminar, Actualizar y Consultar. Máximo <?php echo MAX_ADMINS; ?> administradores.</p>

            <div class="grid-botones">
                <button type="button" id="btnTablaPedidos" class="btn-tabla" onclick="seleccionarTabla('pedidos')">📦 Pedidos</button>
                <button type="button" id="btnTablaProductos" class="btn-tabla" onclick="seleccionarTabla('productos')">🎁 Administrar productos</button>
                <button type="button" id="btnTablaUsuarios" class="btn-tabla" onclick="seleccionarTabla('usuarios')">👥 Administrar usuarios</button>
            </div>

            <div class="stats">
                <div class="stat"><div class="num"><?php echo $totalPedidos; ?></div><div class="lbl">Pedidos</div></div>
                <div class="stat"><div class="num"><?php echo $totalProductos; ?></div><div class="lbl">Productos</div></div>
                <div class="stat"><div class="num"><?php echo $totalClientes; ?></div><div class="lbl">Clientes</div></div>
                <div class="stat"><div class="num"><?php echo $totalAdmins; ?> / <?php echo MAX_ADMINS; ?></div><div class="lbl">Administradores</div></div>
            </div>
        </section>

        <section class="pizarron-crud">
            <aside class="menu-izquierdo">
                <h2 class="menu-izquierdo-titulo">Menú</h2>
                <div id="etiquetaTablaActiva" class="menu-izquierdo-sub">Tabla: Pedidos</div>
                <ul class="lista-operaciones">
                    <li><button type="button" id="op-insertar" class="btn-op activa" onclick="seleccionarOperacion('insertar')">* Insertar</button></li>
                    <li><button type="button" id="op-eliminar" class="btn-op" onclick="seleccionarOperacion('eliminar')">* Eliminar</button></li>
                    <li><button type="button" id="op-actualizar" class="btn-op" onclick="seleccionarOperacion('actualizar')">* Actualizar</button></li>
                    <li><button type="button" id="op-consultar" class="btn-op" onclick="seleccionarOperacion('consultar')">* Consultar</button></li>
                </ul>
            </aside>

            <div class="area-trabajo">
                <div class="cabecera-op">
                    <h2 id="tituloOperacionActual">Insertar en Pedidos</h2>
                    <span id="badgeTablaActual" class="pill-tabla">Pedidos</span>
                </div>

                <div id="bloqueBusqueda" class="caja-busqueda" style="display:none;">
                    <div class="busqueda-fila">
                        <select id="criterioBusqueda" onchange="renderizarVista()"></select>
                        <input type="text" id="valorBusqueda" placeholder="Escribe para buscar..." oninput="renderizarVista()">
                        <button type="button" class="btn-secundario" onclick="limpiarBusqueda()">Limpiar filtro</button>
                    </div>
                    <!-- Apartado de fecha integrado de forma segura -->
                    <div id="bloqueFiltroFechas" style="display:none; gap: 10px; align-items: center; margin-top: 10px; flex-wrap: wrap;">
                        <span style="font-size: 13px; font-weight: 600;">Desde:</span>
                        <input type="date" id="fechaInicio" onchange="renderizarVista()" style="padding: 6px; border: 1px solid #dcd3ec; border-radius: 8px; font-size: 13px;">
                        <span style="font-size: 13px; font-weight: 600;">Hasta:</span>
                        <input type="date" id="fechaFin" onchange="renderizarVista()" style="padding: 6px; border: 1px solid #dcd3ec; border-radius: 8px; font-size: 13px;">
                        <button type="button" class="btn-secundario" onclick="limpiarFechas()" style="padding: 6px 10px; font-size: 12px;">Limpiar fechas</button>
                    </div>
                </div>

                <div id="bloqueConfirmarEliminar" class="caja-confirmar" style="display:none;">
                    <div id="resumenEliminar" class="resumen-seleccion">Selecciona un registro de la tabla para confirmar su eliminación.</div>
                    <form id="formConfirmarEliminar" method="POST" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                        <input type="hidden" name="accion" id="accionEliminarInput" value="confirmar_eliminar_pedido">
                        <input type="hidden" name="id" id="idEliminarPedidoInput">
                        <input type="hidden" name="id_usuario" id="idEliminarUsuarioInput">
                        <button type="submit" id="btnConfirmarEliminacion" class="btn-confirmar-eliminar" disabled>Confirmar su eliminación</button>
                        <button type="button" class="btn-secundario" onclick="cancelarSeleccionEliminar()">Cancelar selección</button>
                    </form>
                </div>

                <div id="bloqueFormulario" class="caja-formulario">
                    <form id="formProducto" method="POST" style="display:none;">
                        <input type="hidden" name="accion" id="prodAccionInput" value="insertar_producto">
                        <input type="hidden" name="id" id="prodIdInput" value="">
                        <div class="grid-campos">
                            <div class="campo">
                                <label for="prodCategoria">Categoría / Producto</label>
                                <input type="text" name="categoria" id="prodCategoria" placeholder="Ej. Noche de juegos" required>
                            </div>
                            <div class="campo">
                                <label for="prodDescripcion">Descripción</label>
                                <input type="text" name="descripcion" id="prodDescripcion" placeholder="Ej. Retos, juegos y diversión en grupo" required>
                            </div>
                            <div class="campo">
                                <label for="prodEstandar">Precio Estándar (MXN)</label>
                                <input type="number" step="0.01" min="1" name="precio_estandar" id="prodEstandar" placeholder="Ej. 280" required>
                            </div>
                            <div class="campo">
                                <label for="prodPremium">Precio Premium (MXN)</label>
                                <input type="number" step="0.01" min="1" name="precio_premium" id="prodPremium" placeholder="Ej. 450" required>
                            </div>
                        </div>
                        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
                            <label class="check-fila">
                                <input type="checkbox" name="activo" id="prodActivo" checked> Activo en catálogo
                            </label>
                            <div style="display:flex; gap:8px;">
                                <button type="submit" id="btnGuardarProducto" class="btn-accion">Registrar producto</button>
                                <button type="button" class="btn-secundario" onclick="limpiarFormularioActual()">Limpiar</button>
                            </div>
                        </div>
                    </form>

                    <form id="formPedido" method="POST" style="display:none;">
                        <input type="hidden" name="accion" id="pedAccionInput" value="insertar_pedido">
                        <input type="hidden" name="id" id="pedIdInput" value="">
                        <div class="grid-campos">
                            <div class="campo">
                                <label for="pedCliente">Cliente</label>
                                <input type="text" name="nombre_cliente" id="pedCliente" placeholder="Nombre del cliente" required>
                            </div>
                            <div class="campo">
                                <label for="pedCorreo">Correo del cliente</label>
                                <input type="email" name="correo_cliente" id="pedCorreo" placeholder="cliente@ejemplo.com" required>
                            </div>
                            <div class="campo">
                                <label for="pedResumen">Resumen de productos</label>
                                <input type="text" name="resumen_productos" id="pedResumen" placeholder="Ej. Pijamada (Estándar) x1" required>
                            </div>
                            <div class="campo">
                                <label for="pedTotal">Total (MXN)</label>
                                <input type="number" step="0.01" min="1" name="total" id="pedTotal" placeholder="Ej. 280" required>
                            </div>
                            <div class="campo">
                                <label for="pedEstado">Estado</label>
                                <select name="estado" id="pedEstado">
                                    <option value="En curso">En curso</option>
                                    <option value="Pagado" selected>Pagado</option>
                                </select>
                            </div>
                        </div>
                        <div style="display:flex; justify-content:flex-end; gap:8px;">
                            <button type="submit" id="btnGuardarPedido" class="btn-accion">Registrar pedido</button>
                            <button type="button" class="btn-secundario" onclick="limpiarFormularioActual()">Limpiar</button>
                        </div>
                    </form>

                    <form id="formUsuario" method="POST" style="display:none;">
                        <input type="hidden" name="accion" id="usrAccionInput" value="insertar_usuario">
                        <input type="hidden" name="id_usuario" id="usrIdInput" value="">
                        <div class="grid-campos">
                            <div class="campo">
                                <label for="usrNombre">Nombre(s)</label>
                                <input type="text" name="nombre" id="usrNombre" placeholder="Ej. Ana" required>
                            </div>
                            <div class="campo">
                                <label for="usrApellidos">Apellidos</label>
                                <input type="text" name="apellidos" id="usrApellidos" placeholder="Ej. López" required>
                            </div>
                            <div class="campo">
                                <label for="usrCorreo">Correo electrónico</label>
                                <input type="email" name="correo" id="usrCorreo" placeholder="ana@ejemplo.com" required>
                            </div>
                            <div class="campo">
                                <label id="lblUsrPass" for="usrPassword">Contraseña (mín. 6)</label>
                                <input type="password" name="password" id="usrPassword" placeholder="Mínimo 6 caracteres">
                            </div>
                            <div class="campo">
                                <label for="usrRol">Rol</label>
                                <select name="rol" id="usrRol">
                                    <option value="Cliente" selected>Cliente</option>
                                    <option value="Administrador">Administrador</option>
                                </select>
                            </div>
                            <div class="campo">
                                <label for="usrEstado">Estado</label>
                                <input type="text" name="estado" id="usrEstado" value="Activo" required>
                            </div>
                        </div>
                        <div style="display:flex; justify-content:flex-end; gap:8px;">
                            <button type="submit" id="btnGuardarUsuario" class="btn-accion">Registrar usuario</button>
                            <button type="button" class="btn-secundario" onclick="limpiarFormularioActual()">Limpiar</button>
                        </div>
                    </form>
                </div>

                <div class="tabla-wrap">
                    <table id="tablaRegistros">
                        <thead id="theadRegistros"></thead>
                        <tbody id="tbodyRegistros"></tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <script>
    const DATOS = {
        pedidos: <?php echo json_encode($listaPedidos, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
        productos: <?php echo json_encode($listaProductos, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
        usuarios: <?php echo json_encode($listaUsuarios, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>
    };

    const CRITERIOS = {
        pedidos: [
            { value: 'todos', label: 'Todos los campos' },
            { value: 'id', label: 'Por ID' },
            { value: 'cliente', label: 'Por Cliente' },
            { value: 'correo', label: 'Por Correo' },
            { value: 'resumen', label: 'Por Producto / Resumen' },
            { value: 'estado', label: 'Por Estado' },
            { value: 'fecha', label: 'Por Fecha o Rango' }
        ],
        productos: [
            { value: 'todos', label: 'Todos los campos' },
            { value: 'id', label: 'Por ID' },
            { value: 'categoria', label: 'Por Categoría / Producto' },
            { value: 'descripcion', label: 'Por Descripción' },
            { value: 'activo', label: 'Por Estado (Activo / No)' }
        ],
        usuarios: [
            { value: 'todos', label: 'Todos los campos' },
            { value: 'id', label: 'Por ID' },
            { value: 'nombre', label: 'Por Nombre / Apellidos' },
            { value: 'correo', label: 'Por Correo' },
            { value: 'rol', label: 'Por Rol' }
        ]
    };

    const NOMBRES_TABLA = {
        pedidos: 'Pedidos',
        productos: 'Administrar productos',
        usuarios: 'Administrar usuarios'
    };

    const NOMBRES_OP = {
        insertar: 'Insertar',
        eliminar: 'Eliminar',
        actualizar: 'Actualizar',
        consultar: 'Consultar'
    };

    let tablaActual = 'pedidos';
    let opActual = 'insertar';
    let registroSeleccionado = null;

    function escaparHTML(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function seleccionarTabla(tabla) {
        if (!DATOS[tabla]) return;
        tablaActual = tabla;
        registroSeleccionado = null;
        actualizarBotonesTabla();
        poblarCriterios();
        limpiarFormularioActual();
        cancelarSeleccionEliminar();
        renderizarVista();
        if (window.location.hash !== '#' + tabla) {
            history.replaceState(null, null, '#' + tabla);
        }
    }

    function seleccionarOperacion(op) {
        if (!NOMBRES_OP[op]) return;
        opActual = op;
        registroSeleccionado = null;
        actualizarBotonesOp();
        cancelarSeleccionEliminar();
        if (op === 'insertar') {
            limpiarFormularioActual();
        }
        renderizarVista();
    }

    function actualizarBotonesTabla() {
        document.getElementById('btnTablaPedidos').classList.toggle('activa', tablaActual === 'pedidos');
        document.getElementById('btnTablaProductos').classList.toggle('activa', tablaActual === 'productos');
        document.getElementById('btnTablaUsuarios').classList.toggle('activa', tablaActual === 'usuarios');
        document.getElementById('etiquetaTablaActiva').textContent = 'Tabla: ' + NOMBRES_TABLA[tablaActual];
        document.getElementById('badgeTablaActual').textContent = NOMBRES_TABLA[tablaActual];
    }

    function actualizarBotonesOp() {
        ['insertar', 'eliminar', 'actualizar', 'consultar'].forEach(k => {
            document.getElementById('op-' + k).classList.toggle('activa', opActual === k);
        });
        document.getElementById('tituloOperacionActual').textContent =
            NOMBRES_OP[opActual] + ' en ' + NOMBRES_TABLA[tablaActual];
    }

    function poblarCriterios() {
        const sel = document.getElementById('criterioBusqueda');
        sel.innerHTML = '';
        (CRITERIOS[tablaActual] || []).forEach(c => {
            const opt = document.createElement('option');
            opt.value = c.value;
            opt.textContent = c.label;
            sel.appendChild(opt);
        });
    }

    function limpiarBusqueda() {
        document.getElementById('valorBusqueda').value = '';
        const fIni = document.getElementById('fechaInicio');
        const fFin = document.getElementById('fechaFin');
        if (fIni) fIni.value = '';
        if (fFin) fFin.value = '';
        renderizarVista();
    }

    function limpiarFechas() {
        const fIni = document.getElementById('fechaInicio');
        const fFin = document.getElementById('fechaFin');
        if (fIni) fIni.value = '';
        if (fFin) fFin.value = '';
        renderizarVista();
    }

    function limpiarFormularioActual() {
        if (tablaActual === 'productos') {
            document.getElementById('prodAccionInput').value = 'insertar_producto';
            document.getElementById('prodIdInput').value = '';
            document.getElementById('prodCategoria').value = '';
            document.getElementById('prodDescripcion').value = '';
            document.getElementById('prodEstandar').value = '';
            document.getElementById('prodPremium').value = '';
            document.getElementById('prodActivo').checked = true;
            document.getElementById('btnGuardarProducto').textContent =
                opActual === 'actualizar' ? 'Confirmar actualización' : 'Registrar producto';
        } else if (tablaActual === 'pedidos') {
            document.getElementById('pedAccionInput').value = 'insertar_pedido';
            document.getElementById('pedIdInput').value = '';
            document.getElementById('pedCliente').value = '';
            document.getElementById('pedCorreo').value = '';
            document.getElementById('pedResumen').value = '';
            document.getElementById('pedTotal').value = '';
            document.getElementById('pedEstado').value = 'Pagado';
            document.getElementById('btnGuardarPedido').textContent =
                opActual === 'actualizar' ? 'Confirmar actualización' : 'Registrar pedido';
        } else if (tablaActual === 'usuarios') {
            document.getElementById('usrAccionInput').value = 'insertar_usuario';
            document.getElementById('usrIdInput').value = '';
            document.getElementById('usrNombre').value = '';
            document.getElementById('usrApellidos').value = '';
            document.getElementById('usrCorreo').value = '';
            document.getElementById('usrPassword').value = '';
            document.getElementById('usrPassword').required = (opActual === 'insertar');
            document.getElementById('lblUsrPass').textContent =
                opActual === 'actualizar' ? 'Nueva contraseña (opcional, mín. 6)' : 'Contraseña (mín. 6)';
            document.getElementById('usrRol').value = 'Cliente';
            document.getElementById('usrEstado').value = 'Activo';
            document.getElementById('btnGuardarUsuario').textContent =
                opActual === 'actualizar' ? 'Confirmar actualización' : 'Registrar usuario';
        }
    }

    function cargarParaActualizar(item) {
        registroSeleccionado = item;
        if (tablaActual === 'productos') {
            document.getElementById('prodAccionInput').value = 'actualizar_producto';
            document.getElementById('prodIdInput').value = item.id;
            document.getElementById('prodCategoria').value = item.categoria;
            document.getElementById('prodDescripcion').value = item.descripcion || ('Experiencia temática de ' + item.categoria);
            document.getElementById('prodEstandar').value = item.estandar;
            document.getElementById('prodPremium').value = item.premium;
            document.getElementById('prodActivo').checked = Boolean(item.activo);
            document.getElementById('btnGuardarProducto').textContent = 'Confirmar actualización #' + item.id;
        } else if (tablaActual === 'pedidos') {
            document.getElementById('pedAccionInput').value = 'actualizar_pedido';
            document.getElementById('pedIdInput').value = item.id;
            document.getElementById('pedCliente').value = item.cliente;
            document.getElementById('pedCorreo').value = item.correo;
            document.getElementById('pedResumen').value = item.resumen;
            document.getElementById('pedTotal').value = item.total;
            document.getElementById('pedEstado').value = item.estado || 'Pagado';
            document.getElementById('btnGuardarPedido').textContent = 'Confirmar actualización #' + item.id;
        } else if (tablaActual === 'usuarios') {
            document.getElementById('usrAccionInput').value = 'actualizar_usuario';
            document.getElementById('usrIdInput').value = item.id;
            document.getElementById('usrNombre').value = item.nombre;
            document.getElementById('usrApellidos').value = item.apellidos;
            document.getElementById('usrCorreo').value = item.correo;
            document.getElementById('usrPassword').value = '';
            document.getElementById('usrPassword').required = false;
            document.getElementById('lblUsrPass').textContent = 'Nueva contraseña (opcional, mín. 6)';
            document.getElementById('usrRol').value = item.rol || 'Cliente';
            document.getElementById('usrEstado').value = item.estado || 'Activo';
            document.getElementById('btnGuardarUsuario').textContent = 'Confirmar actualización #' + item.id;
        }
        document.getElementById('bloqueFormulario').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function seleccionarParaEliminar(item) {
        registroSeleccionado = item;
        const btn = document.getElementById('btnConfirmarEliminacion');
        const res = document.getElementById('resumenEliminar');
        const acc = document.getElementById('accionEliminarInput');
        const idPed = document.getElementById('idEliminarPedidoInput');
        const idUsr = document.getElementById('idEliminarUsuarioInput');

        idPed.value = '';
        idUsr.value = '';

        if (tablaActual === 'pedidos') {
            acc.value = 'confirmar_eliminar_pedido';
            idPed.value = item.id;
            res.innerHTML = 'Registro seleccionado: <strong>Pedido #' + item.id + '</strong> — Cliente: <strong>' +
                escaparHTML(item.cliente) + '</strong> (' + escaparHTML(item.resumen) + ')';
        } else if (tablaActual === 'productos') {
            acc.value = 'confirmar_eliminar_producto';
            idPed.value = item.id;
            res.innerHTML = 'Registro seleccionado: <strong>Producto #' + item.id + '</strong> — Categoría: <strong>' +
                escaparHTML(item.categoria) + '</strong>';
        } else if (tablaActual === 'usuarios') {
            acc.value = 'confirmar_eliminar_usuario';
            idUsr.value = item.id;
            res.innerHTML = 'Registro seleccionado: <strong>Usuario #' + item.id + '</strong> — Nombre: <strong>' +
                escaparHTML(item.nombre + ' ' + item.apellidos) + '</strong> (' + escaparHTML(item.correo) + ')';
        }

        btn.disabled = false;
    }

    function cancelarSeleccionEliminar() {
        registroSeleccionado = null;
        document.getElementById('btnConfirmarEliminacion').disabled = true;
        document.getElementById('idEliminarPedidoInput').value = '';
        document.getElementById('idEliminarUsuarioInput').value = '';
        document.getElementById('resumenEliminar').textContent =
            'Selecciona un registro de la tabla para activar "Confirmar su eliminación".';
    }

    function filtrarRegistros() {
        const criterio = document.getElementById('criterioBusqueda').value || 'todos';
        const q = (document.getElementById('valorBusqueda').value || '').trim().toLowerCase();
        const items = DATOS[tablaActual] || [];

        const fInicio = document.getElementById('fechaInicio')?.value || '';
        const fFin = document.getElementById('fechaFin')?.value || '';

        if (!q && !fInicio && !fFin) return items;

        return items.filter(item => {
            if (tablaActual === 'pedidos') {
                if (criterio === 'fecha') {
                    const fechaItem = (item.fecha || item.fecha_pedido || item.created_at || '').split(' ')[0];
                    if (!fechaItem) return true;
                    if (fInicio && fFin) return fechaItem >= fInicio && fechaItem <= fFin;
                    if (fInicio) return fechaItem === fInicio;
                    return true;
                }
                if (criterio === 'id') return String(item.id).includes(q);
                if (criterio === 'cliente') return item.cliente.toLowerCase().includes(q);
                if (criterio === 'correo') return item.correo.toLowerCase().includes(q);
                if (criterio === 'resumen') return item.resumen.toLowerCase().includes(q);
                if (criterio === 'estado') return item.estado.toLowerCase().includes(q);
                return (String(item.id) + ' ' + item.cliente + ' ' + item.correo + ' ' + item.resumen + ' ' + item.estado)
                    .toLowerCase().includes(q);
            }
            if (tablaActual === 'productos') {
                const estTxt = item.activo ? 'activo si' : 'inactivo no';
                if (criterio === 'id') return String(item.id).includes(q);
                if (criterio === 'categoria') return item.categoria.toLowerCase().includes(q);
                if (criterio === 'descripcion') return (item.descripcion || '').toLowerCase().includes(q);
                if (criterio === 'activo') return estTxt.includes(q);
                return (String(item.id) + ' ' + item.categoria + ' ' + (item.descripcion || '') + ' ' + estTxt).toLowerCase().includes(q);
            }
            if (tablaActual === 'usuarios') {
                const fullName = (item.nombre + ' ' + item.apellidos).toLowerCase();
                if (criterio === 'id') return String(item.id).includes(q);
                if (criterio === 'nombre') return fullName.includes(q);
                if (criterio === 'correo') return item.correo.toLowerCase().includes(q);
                if (criterio === 'rol') return item.rol.toLowerCase().includes(q);
                return (String(item.id) + ' ' + fullName + ' ' + item.correo + ' ' + item.rol + ' ' + item.estado)
                    .toLowerCase().includes(q);
            }
            return true;
        });
    }

    function renderizarTabla(filtrados) {
        const thead = document.getElementById('theadRegistros');
        const tbody = document.getElementById('tbodyRegistros');
        const mostrarAccion = (opActual === 'eliminar' || opActual === 'actualizar');

        if (tablaActual === 'pedidos') {
            thead.innerHTML = '<tr><th>ID</th><th>Cliente</th><th>Correo</th><th>Fecha de compra</th><th>Resumen</th><th>Total</th><th>Estado</th>' +
                (mostrarAccion ? '<th>Seleccionar</th>' : '') + '</tr>';

            if (!filtrados.length) {
                tbody.innerHTML = '<tr><td colspan="' + (mostrarAccion ? 8 : 7) + '">No se encontraron pedidos con ese criterio.</td></tr>';
                return;
            }

            tbody.innerHTML = filtrados.map(p => {
                const jsonStr = escaparHTML(JSON.stringify(p));
                let colAcc = '';
                if (opActual === 'eliminar') {
                    colAcc = `<td><button type="button" class="btn-mini peligro" onclick='seleccionarParaEliminar(${jsonStr})'>Elegir para eliminar</button></td>`;
                } else if (opActual === 'actualizar') {
                    colAcc = `<td><button type="button" class="btn-mini" onclick='cargarParaActualizar(${jsonStr})'>Cargar para editar</button></td>`;
                }
                
                // Formatear la fecha para que se vea limpia (AAAA-MM-DD o YYYY-MM-DD)
                let fechaFormateada = '';
                if (p.fecha) {
                    fechaFormateada = p.fecha.split(' ')[0]; // Toma solo la parte de la fecha
                }

                return `<tr>
                    <td>#${p.id}</td>
                    <td>${escaparHTML(p.cliente)}</td>
                    <td>${escaparHTML(p.correo)}</td>
                    <td>${escaparHTML(fechaFormateada)}</td>
                    <td>${escaparHTML(p.resumen)}</td>
                    <td>$${Number(p.total).toFixed(2)} MXN</td>
                    <td>${escaparHTML(p.estado)}</td>
                    ${colAcc}
                </tr>`;
            }).join('');
        }
 else if (tablaActual === 'productos') {
            thead.innerHTML = '<tr><th>ID</th><th>Categoría</th><th>Descripción</th><th>Precio Estándar</th><th>Precio Premium</th><th>Activo</th>' +
                (mostrarAccion ? '<th>Seleccionar</th>' : '') + '</tr>';

            if (!filtrados.length) {
                tbody.innerHTML = '<tr><td colspan="' + (mostrarAccion ? 7 : 6) + '">No se encontraron productos con ese criterio.</td></tr>';
                return;
            }

            tbody.innerHTML = filtrados.map(pr => {
                const jsonStr = escaparHTML(JSON.stringify(pr));
                let colAcc = '';
                if (opActual === 'eliminar') {
                    colAcc = `<td><button type="button" class="btn-mini peligro" onclick='seleccionarParaEliminar(${jsonStr})'>Elegir para eliminar</button></td>`;
                } else if (opActual === 'actualizar') {
                    colAcc = `<td><button type="button" class="btn-mini" onclick='cargarParaActualizar(${jsonStr})'>Cargar para editar</button></td>`;
                }
                return `<tr>
                    <td>${pr.id}</td>
                    <td>${escaparHTML(pr.categoria)}</td>
                    <td>${escaparHTML(pr.descripcion)}</td>
                    <td>$${Number(pr.estandar).toFixed(2)}</td>
                    <td>$${Number(pr.premium).toFixed(2)}</td>
                    <td>${pr.activo ? 'Sí' : 'No'}</td>
                    ${colAcc}
                </tr>`;
            }).join('');
        } else if (tablaActual === 'usuarios') {
            thead.innerHTML = '<tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th>' +
                (mostrarAccion ? '<th>Seleccionar</th>' : '') + '</tr>';

            if (!filtrados.length) {
                tbody.innerHTML = '<tr><td colspan="' + (mostrarAccion ? 6 : 5) + '">No se encontraron usuarios con ese criterio.</td></tr>';
                return;
            }

            tbody.innerHTML = filtrados.map(u => {
                const jsonStr = escaparHTML(JSON.stringify(u));
                const esAdmin = u.rol === 'Administrador';
                let colAcc = '';
                if (opActual === 'eliminar') {
                    colAcc = esAdmin
                        ? '<td><span style="font-size:12px;color:#6b7285;">Admin protegido</span></td>'
                        : `<td><button type="button" class="btn-mini peligro" onclick='seleccionarParaEliminar(${jsonStr})'>Elegir para eliminar</button></td>`;
                } else if (opActual === 'actualizar') {
                    colAcc = `<td><button type="button" class="btn-mini" onclick='cargarParaActualizar(${jsonStr})'>Cargar para editar</button></td>`;
                }
                return `<tr>
                    <td>#${u.id}</td>
                    <td>${escaparHTML((u.nombre + ' ' + u.apellidos).trim())}</td>
                    <td>${escaparHTML(u.correo)}</td>
                    <td><span class="badge ${esAdmin ? 'badge-admin' : 'badge-cliente'}">${escaparHTML(u.rol)}</span></td>
                    <td>${escaparHTML(u.estado)}</td>
                    ${colAcc}
                </tr>`;
            }).join('');
        }
    }

    function renderizarVista() {
        actualizarBotonesTabla();
        actualizarBotonesOp();

        const verBusqueda = (opActual === 'consultar' || opActual === 'eliminar' || opActual === 'actualizar');
        const verEliminar = (opActual === 'eliminar');
        const verForm     = (opActual === 'insertar' || opActual === 'actualizar');

        document.getElementById('bloqueBusqueda').style.display = verBusqueda ? 'block' : 'none';

        // Mostrar u ocultar el selector de fecha según el criterio seleccionado
        const criterioVal = document.getElementById('criterioBusqueda').value;
        const esFecha = (tablaActual === 'pedidos' && criterioVal === 'fecha');
        const bloqueFechas = document.getElementById('bloqueFiltroFechas');
        const inputTextoBusqueda = document.getElementById('valorBusqueda');

        if (bloqueFechas) {
            bloqueFechas.style.display = (verBusqueda && esFecha) ? 'flex' : 'none';
        }
        if (inputTextoBusqueda) {
            inputTextoBusqueda.style.display = esFecha ? 'none' : 'block';
        }

        document.getElementById('bloqueConfirmarEliminar').style.display = verEliminar ? 'block' : 'none';
        document.getElementById('bloqueFormulario').style.display = verForm ? 'block' : 'none';

        document.getElementById('formProducto').style.display = (verForm && tablaActual === 'productos') ? 'block' : 'none';
        document.getElementById('formPedido').style.display   = (verForm && tablaActual === 'pedidos') ? 'block' : 'none';
        document.getElementById('formUsuario').style.display  = (verForm && tablaActual === 'usuarios') ? 'block' : 'none';

        if (opActual === 'insertar') {
            if (tablaActual === 'productos') {
                document.getElementById('prodAccionInput').value = 'insertar_producto';
                document.getElementById('btnGuardarProducto').textContent = 'Registrar producto';
            } else if (tablaActual === 'pedidos') {
                document.getElementById('pedAccionInput').value = 'insertar_pedido';
                document.getElementById('btnGuardarPedido').textContent = 'Registrar pedido';
            } else if (tablaActual === 'usuarios') {
                document.getElementById('usrAccionInput').value = 'insertar_usuario';
                document.getElementById('btnGuardarUsuario').textContent = 'Registrar usuario';
            }
        } else if (opActual === 'actualizar') {
            if (tablaActual === 'productos') {
                document.getElementById('prodAccionInput').value = 'actualizar_producto';
                document.getElementById('btnGuardarProducto').textContent =
                    registroSeleccionado ? ('Confirmar actualización #' + registroSeleccionado.id) : 'Confirmar actualización';
            } else if (tablaActual === 'pedidos') {
                document.getElementById('pedAccionInput').value = 'actualizar_pedido';
                document.getElementById('btnGuardarPedido').textContent =
                    registroSeleccionado ? ('Confirmar actualización #' + registroSeleccionado.id) : 'Confirmar actualización';
            } else if (tablaActual === 'usuarios') {
                document.getElementById('usrAccionInput').value = 'actualizar_usuario';
                document.getElementById('btnGuardarUsuario').textContent =
                    registroSeleccionado ? ('Confirmar actualización #' + registroSeleccionado.id) : 'Confirmar actualización';
            }
        }

        renderizarTabla(filtrarRegistros());
    }

    document.addEventListener('DOMContentLoaded', () => {
        const params = new URLSearchParams(window.location.search);
        const hashTabla = (window.location.hash || '').replace('#', '');
        const tParam = params.get('tabla') || hashTabla;
        const oParam = params.get('op');

        if (DATOS[tParam]) tablaActual = tParam;
        if (NOMBRES_OP[oParam]) opActual = oParam;

        poblarCriterios();
        limpiarFormularioActual();
        renderizarVista();
    });
    </script>
</body>
</html>
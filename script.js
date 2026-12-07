// Cargar carrito desde localStorage o inicializarlo vacío
let carrito = JSON.parse(localStorage.getItem('cubos_carrito')) || [];

// Variable global para almacenar los datos del producto seleccionado
let categoriaSeleccionada = {
    titulo: '',
    descripcion: '',
    imagen: '',
    emoji: '🎁',
    version: 'Estándar',
    precio: 280,
    cantidad: 1
};

let metodoPagoActual = 'tarjeta';

// 1. Abrir el modal y rellenar la información según la tarjeta presionada
function abrirModal(titulo, descripcion, imagen, emoji) {
    categoriaSeleccionada.titulo = titulo;
    categoriaSeleccionada.descripcion = descripcion;
    categoriaSeleccionada.imagen = imagen;
    categoriaSeleccionada.emoji = emoji;
    categoriaSeleccionada.cantidad = 1; 
    
    categoriaSeleccionada.version = 'Estándar';
    categoriaSeleccionada.precio = 280;

    const modal = document.getElementById('modalProducto');
    if (modal) modal.classList.add('activo');

    document.getElementById('modalTitulo').textContent = titulo;
    document.getElementById('modalSubtitulo').textContent = descripcion;
    document.getElementById('modalEmojiGrande').textContent = emoji;
    document.getElementById('modalPrecioMonto').textContent = '280';
    document.getElementById('cantModalNum').textContent = '1';

    const optEstandar = document.getElementById('optEstandar');
    const optPremium = document.getElementById('optPremium');
    if (optEstandar) {
        optEstandar.classList.add('activo');
        optEstandar.querySelector('input').checked = true;
    }
    if (optPremium) {
        optPremium.classList.remove('activo');
        optPremium.querySelector('input').checked = false;
    }
}

// 2. Cerrar la ventana modal
function cerrarModal() {
    const modal = document.getElementById('modalProducto');
    if (modal) modal.classList.remove('activo');
}

// 3. Cambiar la versión (Estándar / Premium)
function seleccionarVersion(version, precio) {
    categoriaSeleccionada.version = version;
    categoriaSeleccionada.precio = precio;

    document.getElementById('modalPrecioMonto').textContent = precio;

    const optEstandar = document.getElementById('optEstandar');
    const optPremium = document.getElementById('optPremium');

    if (version === 'Estándar') {
        if (optEstandar) {
            optEstandar.classList.add('activo');
            optEstandar.querySelector('input').checked = true;
        }
        if (optPremium) {
            optPremium.classList.remove('activo');
            optPremium.querySelector('input').checked = false;
        }
    } else {
        if (optPremium) {
            optPremium.classList.add('activo');
            optPremium.querySelector('input').checked = true;
        }
        if (optEstandar) {
            optEstandar.classList.remove('activo');
            optEstandar.querySelector('input').checked = false;
        }
    }
}

// 4. Cambiar la cantidad (+ o -)
function cambiarCantModal(delta) {
    let nuevaCantidad = categoriaSeleccionada.cantidad + delta;
    if (nuevaCantidad < 1) nuevaCantidad = 1;

    categoriaSeleccionada.cantidad = nuevaCantidad;
    document.getElementById('cantModalNum').textContent = nuevaCantidad;
}

// 5. Agregar al carrito, guardar y redirigir a carrito.html
function agregarAlCarritoDesdeModal() {
    let idx = carrito.findIndex(
        item => item.titulo === categoriaSeleccionada.titulo && item.version === categoriaSeleccionada.version
    );

    if (idx > -1) {
        carrito[idx].cantidad += categoriaSeleccionada.cantidad;
    } else {
        carrito.push({
            titulo: categoriaSeleccionada.titulo,
            precio: Number(categoriaSeleccionada.precio),
            version: categoriaSeleccionada.version,
            cantidad: Number(categoriaSeleccionada.cantidad),
            imagen: categoriaSeleccionada.imagen,
            emoji: categoriaSeleccionada.emoji
        });
    }

    localStorage.setItem('cubos_carrito', JSON.stringify(carrito));

    cerrarModal();
    window.location.href = 'carrito.html';
}

// 6. Renderizar carrito y calcular subtotales en carrito.html
function renderizarCarrito() {
    const contenedorItems = document.getElementById('contenedorItemsCarrito');
    const vistaLleno = document.getElementById('vistaCarritoLleno');
    const vistaVacio = document.getElementById('vistaCarritoVacio');
    const badgeCount = document.getElementById('cartBadgeCount');

    let totalItemsCount = 0;
    carrito.forEach(item => totalItemsCount += Number(item.cantidad));
    if (badgeCount) badgeCount.textContent = totalItemsCount;

    if (!carrito || carrito.length === 0) {
        if (vistaLleno) vistaLleno.style.display = 'none';
        if (vistaVacio) vistaVacio.style.display = 'block';
        return;
    }

    if (vistaLleno) vistaLleno.style.display = 'block';
    if (vistaVacio) vistaVacio.style.display = 'none';

    if (contenedorItems) {
        let htmlItems = '';
        let subtotal = 0;

        carrito.forEach((item, index) => {
            let precioUnitario = Number(item.precio) || 0;
            let cantidadItem = Number(item.cantidad) || 1;
            let subtotalItem = precioUnitario * cantidadItem;
            subtotal += subtotalItem;

            htmlItems += `
                <div style="background: white; padding: 20px; border-radius: 15px; margin-bottom: 15px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <span style="font-size: 35px;">${item.emoji || '🎁'}</span>
                        <div>
                            <h4 style="margin: 0; font-size: 16px; color: #2a282f;">${item.titulo} (${item.version})</h4>
                            <p style="margin: 5px 0 0; color: #666; font-size: 14px;">$${precioUnitario} MXN x ${cantidadItem}</p>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <span style="font-weight: 700; color: #937bf9;">$${subtotalItem} MXN</span>
                        <button type="button" onclick="eliminarItem(${index})" style="background: #ffe5e5; color: #d32f2f; border: none; padding: 8px 12px; border-radius: 8px; cursor: pointer; font-weight: bold;">🗑️</button>
                    </div>
                </div>
            `;
        });

        contenedorItems.innerHTML = htmlItems;

        let costoEnvio = 50;
        let totalGeneral = subtotal + costoEnvio;

        const montoSubtotal = document.getElementById('montoSubtotal');
        const montoTotal = document.getElementById('montoTotal');

        if (montoSubtotal) montoSubtotal.textContent = `$${subtotal} MXN`;
        if (montoTotal) montoTotal.textContent = `$${totalGeneral} MXN`;
    }
}

// Eliminar un producto individual del carrito
function eliminarItem(index) {
    carrito.splice(index, 1);
    localStorage.setItem('cubos_carrito', JSON.stringify(carrito));
    renderizarCarrito();
}

// Cambiar métodos de pago visualmente
function cambiarMetodoPago(metodo) {
    metodoPagoActual = metodo;
    
    const btnTarjeta = document.getElementById('btnMetodoTarjeta');
    const btnSpei = document.getElementById('btnMetodoSpei');
    const btnPaypal = document.getElementById('btnMetodoPaypal');

    if(btnTarjeta) btnTarjeta.classList.remove('activo');
    if(btnSpei) btnSpei.classList.remove('activo');
    if(btnPaypal) btnPaypal.classList.remove('activo');

    const campoTarjeta = document.getElementById('pagoTarjetaCampos');
    const campoSpei = document.getElementById('pagoSpeiCampos');
    const campoPaypal = document.getElementById('pagoPaypalCampos');

    if(campoTarjeta) campoTarjeta.style.display = 'none';
    if(campoSpei) campoSpei.style.display = 'none';
    if(campoPaypal) campoPaypal.style.display = 'none';

    if (metodo === 'tarjeta') {
        if(btnTarjeta) btnTarjeta.classList.add('activo');
        if(campoTarjeta) campoTarjeta.style.display = 'block';
    } else if (metodo === 'spei') {
        if(btnSpei) btnSpei.classList.add('activo');
        if(campoSpei) campoSpei.style.display = 'block';
    } else if (metodo === 'paypal') {
        if(btnPaypal) btnPaypal.classList.add('activo');
        if(campoPaypal) campoPaypal.style.display = 'block';
    }
}

// -------------------------------------------------------------
// FUNCIONES DE VALIDACIÓN REGEX
// -------------------------------------------------------------
function validarNombre(nombre) {
    const regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;
    return regex.test(nombre.trim());
}

function validarCorreo(correo) {
    const regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{3}$/;
    return regex.test(correo.trim());
}

function validarTelefono(telefono) {
    const regex = /^\d{10}$/;
    return regex.test(telefono.trim());
}

function validarDireccion(direccion) {
    const regex = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ\s.,#-]+$/;
    return regex.test(direccion.trim());
}

function validarNumeroTarjeta(numero) {
    const regex = /^\d{12}$/;
    return regex.test(numero.trim());
}

function validarFecha(fecha) {
    const regex = /^(0[1-9]|1[0-2])\/\d{2}$/;
    return regex.test(fecha.trim());
}

function validarCVV(cvv) {
    const regex = /^\d{3}$/;
    return regex.test(cvv.trim());
}

// Mostrar errores en pantalla
function mostrarErrorEnPantalla(mensaje) {
    let errorBox = document.getElementById('errorFormularioBox');
    
    if (!errorBox) {
        errorBox = document.createElement('div');
        errorBox.id = 'errorFormularioBox';
        errorBox.style.cssText = 'background: #ffe5e5; color: #d32f2f; border: 1px solid #f5c6cb; padding: 12px 15px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; font-size: 14px; text-align: center;';
        
        let form = document.getElementById('formCheckout');
        if(form) form.insertBefore(errorBox, form.firstChild);
    }
    
    errorBox.innerText = mensaje;
    errorBox.style.display = 'block';
}

function ocultarErrorEnPantalla() {
    let errorBox = document.getElementById('errorFormularioBox');
    if (errorBox) errorBox.style.display = 'none';
}

// -------------------------------------------------------------
// VALIDACIÓN PRINCIPAL AL ENVIAR
// -------------------------------------------------------------
function validarFormulario() {
    const nombre = document.getElementById('nombreCliente').value;
    const correo = document.getElementById('correoCliente').value;
    const telefono = document.getElementById('telefonoCliente').value;
    const direccion = document.getElementById('direccionCliente').value;
    const metodoPago = metodoPagoActual;

    if (!validarNombre(nombre)) {
        mostrarErrorEnPantalla("⚠️ El nombre solo puede contener letras.");
        return false;
    }
    if (!validarCorreo(correo)) {
        mostrarErrorEnPantalla("⚠️ El correo no es válido o el dominio después del punto no tiene exactamente 3 letras (ej. ana@ejemplo.com).");
        return false;
    }
    if (!validarTelefono(telefono)) {
        mostrarErrorEnPantalla("⚠️ El teléfono debe tener exactamente 10 números y no aceptar letras.");
        return false;
    }
    if (!validarDireccion(direccion)) {
        mostrarErrorEnPantalla("⚠️ La dirección solo puede contener letras y números.");
        return false;
    }

    if (metodoPago === 'tarjeta') {
        const numTarjeta = document.getElementById('numTarjeta').value;
        const fecha = document.querySelector('#pagoTarjetaCampos input[placeholder="MM/AA"]').value;
        const cvv = document.querySelector('#pagoTarjetaCampos input[placeholder="123"]').value;

        if (!validarNumeroTarjeta(numTarjeta)) {
            mostrarErrorEnPantalla("⚠️ El número de tarjeta debe tener exactamente 12 números y sin letras.");
            return false;
        }
        if (!validarFecha(fecha)) {
            mostrarErrorEnPantalla("⚠️ La fecha debe tener el formato MM/AA (ejemplo: 12/27) y sin letras.");
            return false;
        }
        if (!validarCVV(cvv)) {
            mostrarErrorEnPantalla("⚠️ El código CVC / CVV debe tener exactamente 3 números y sin letras.");
            return false;
        }
    }

    ocultarErrorEnPantalla();

    // ¡Si todo es válido, aquí limpiamos el carrito y avisamos del éxito!
    alert("¡Compra exitosa! Gracias por tu pedido.");
    localStorage.removeItem('cubos_carrito');

    return true;
}

// -------------------------------------------------------------
// INICIALIZADOR Y VALIDACIÓN EN TIEMPO REAL (CORRIGE EL RETARDO EN EDGE)
// -------------------------------------------------------------
document.addEventListener('DOMContentLoaded', () => {
    renderizarCarrito();

    const modal = document.getElementById('modalProducto');
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                cerrarModal();
            }
        });
    }

    // NUEVO: Validación en tiempo real (evento 'input') para limpiar la caja de error al instante
    const inputFecha = document.querySelector('#pagoTarjetaCampos input[placeholder="MM/AA"]');
    if (inputFecha) {
        inputFecha.addEventListener('input', (e) => {
            if (validarFecha(e.target.value)) {
                ocultarErrorEnPantalla();
            }
        });
    }

    const numTarjeta = document.getElementById('numTarjeta');
    if (numTarjeta) {
        numTarjeta.addEventListener('input', (e) => {
            if (validarNumeroTarjeta(e.target.value)) {
                ocultarErrorEnPantalla();
            }
        });
    }
});

document.addEventListener("DOMContentLoaded", function() {
    const contenedor = document.getElementById('contenedorUsuarioHeader');
    if (!contenedor) return;

    fetch('obtener_sesion.php')
        .then(response => response.json())
        .then(data => {
            if (data.login) {
                // Creamos el menú con estilos directos para evitar problemas de caché
                contenedor.innerHTML = `
                    <div style="position: relative; display: inline-block; font-family: 'Plus Jakarta Sans', sans-serif;">
                        <button type="button" id="btnUserMenu" style="background: linear-gradient(135deg, #f4f0fe, #eae2fc); color: #6b3ce0; border: 2px solid #d4c5fc; padding: 8px 16px; border-radius: 999px; font-weight: 800; font-size: 14px; cursor: pointer; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(107, 60, 224, 0.1);">
                            👤 ${data.nombre.split(' ')[0]} ▼
                        </button>
                        <div id="dropdownMenu" style="display: none; position: absolute; right: 0; top: calc(100% + 10px); background: #ffffff; min-width: 200px; box-shadow: 0 16px 40px rgba(107, 60, 224, 0.22); border-radius: 16px; border: 1px solid #dfd3fc; z-index: 1000; overflow: hidden;">
                            <a href="mis_compras.php" style="display: flex; align-items: center; gap: 10px; padding: 13px 18px; color: #3b354d; text-decoration: none; font-size: 14px; font-weight: 700; border-bottom: 1px solid #f4f0fe;">📦 Mis Compras</a>
                            <a href="logout.php" style="display: flex; align-items: center; gap: 10px; padding: 13px 18px; color: #e5484d; text-decoration: none; font-size: 14px; font-weight: 700; border-top: 2px solid #f8f4ff;">🚪 Cerrar Sesión</a>
                        </div>
                    </div>
                `;

                const btn = document.getElementById('btnUserMenu');
                const dropdown = document.getElementById('dropdownMenu');

                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (dropdown.style.display === 'block') {
                        dropdown.style.display = 'none';
                    } else {
                        dropdown.style.display = 'block';
                    }
                });

                window.addEventListener('click', function() {
                    dropdown.style.display = 'none';
                });
            } else {
                contenedor.innerHTML = `
                    <a href="login.html" style="background: #6b3ce0; color: #fff; padding: 8px 16px; border-radius: 999px; text-decoration: none; font-size: 13.5px; font-weight: 700;">
                        Iniciar Sesión
                    </a>
                `;
            }
        })
        .catch(() => {});
});
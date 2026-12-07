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

function validarFormulario() {
    alert("El botón funciona. Validando datos...");

    const nombre = document.getElementById('nombreCliente').value;
    const correo = document.getElementById('correoCliente').value;
    const telefono = document.getElementById('telefonoCliente').value;
    const direccion = document.getElementById('direccionCliente').value;

    if (!validarNombre(nombre)) {
        mostrarErrorEnPantalla("⚠️ El nombre solo puede contener letras.");
        return false;
    }
    if (!validarCorreo(correo)) {
        mostrarErrorEnPantalla("⚠️ El correo no es válido o el dominio después del punto no tiene exactamente 3 letras.");
        return false;
    }
    if (!validarTelefono(telefono)) {
        mostrarErrorEnPantalla("⚠️ El teléfono debe tener exactamente 10 números.");
        return false;
    }
    if (!validarDireccion(direccion)) {
        mostrarErrorEnPantalla("⚠️ La dirección solo puede contener letras y números.");
        return false;
    }

    // Detectamos si el método elegido es tarjeta o efectivo
    const metodoPago = document.getElementById('metodoPagoTipo')?.value || 'tarjeta';

    let numTarjeta = '';
    let fecha = '';
    let cvv = '';

    // Validamos la tarjeta SOLO si el método de pago seleccionado es 'tarjeta'
    if (metodoPago === 'tarjeta') {
        const numTarjetaInput = document.getElementById('numTarjeta');
        numTarjeta = numTarjetaInput ? numTarjetaInput.value : '';
        fecha = document.querySelector('#pagoTarjetaCampos input[placeholder="MM/AA"]')?.value || '';
        cvv = document.querySelector('#pagoTarjetaCampos input[placeholder="123"]')?.value || '';

        if (!validarNumeroTarjeta(numTarjeta)) {
            mostrarErrorEnPantalla("⚠️ El número de tarjeta debe tener exactamente 12 números.");
            return false;
        }
        if (!validarFecha(fecha)) {
            mostrarErrorEnPantalla("⚠️ La fecha debe tener el formato MM/AA.");
            return false;
        }
        if (!validarCVV(cvv)) {
            mostrarErrorEnPantalla("⚠️ El código CVC / CVV debe tener exactamente 3 números.");
            return false;
        }
    }

    const tipoEntrega = document.getElementById('tipoEntrega')?.value || 'estandar';
    const empaqueRadio = document.querySelector('input[name="empaque"]:checked');
    const empaque = empaqueRadio ? empaqueRadio.parentElement.textContent.trim() : 'Caja sellada estándar';

    const subtotalText = document.getElementById('montoSubtotal')?.textContent || '0';
    const totalText = document.getElementById('montoTotal')?.textContent || '0';
    const subtotal = parseFloat(subtotalText.replace(/[^0-9.]/g, '')) || 0;
    const total = parseFloat(totalText.replace(/[^0-9.]/g, '')) || 0;
    const envio = 50;

    const productos = JSON.stringify(carrito);

    const formData = new FormData();
    formData.append('nombre', nombre);
    formData.append('correo', correo);
    formData.append('telefono', telefono);
    formData.append('direccion', direccion);
    formData.append('metodo_pago', metodoPago); // Envía 'tarjeta' o 'efectivo' dinámicamente
    formData.append('num_tarjeta', numTarjeta);
    formData.append('fecha_exp', fecha);
    formData.append('cvv', cvv);
    formData.append('tipo_entrega', tipoEntrega);
    formData.append('empaque', empaque);
    formData.append('subtotal', subtotal);
    formData.append('envio', envio);
    formData.append('total', total);
    formData.append('productos', productos);

    fetch('guardar_pedido.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert("✅ ¡Pedido registrado con éxito! Gracias por tu compra.");
            localStorage.removeItem('cubos_carrito');
            window.location.href = 'categorias.html';
        } else {
            alert("Error del servidor: " + data.message);
            mostrarErrorEnPantalla("⚠️ " + data.message);
        }
    })
    .catch(error => {
        alert("Error de conexión. Revisa que el archivo de procesamiento esté en la misma carpeta.");
        console.error(error);
    });

    return false;
}
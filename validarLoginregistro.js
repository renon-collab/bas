function validarNombre(nombre) {
    const regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;
    return regex.test(nombre.trim());
}

function validarCorreo(correo) {
    const regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{3}$/;
    return regex.test(correo.trim());
}

function mostrarError(mensaje) {
    const errorBox = document.getElementById('errorFormularioBox');
    if (errorBox) {
        errorBox.innerText = mensaje;
        errorBox.style.display = 'block';
        errorBox.style.background = '#ffe3e3';
        errorBox.style.color = '#cf2a2a';
        errorBox.style.border = '1px solid #f8b4b4';
        errorBox.style.padding = '10px';
        errorBox.style.borderRadius = '10px';
        errorBox.style.marginBottom = '14px';
    }
}

function procesarRegistro() {
    const nombre = document.getElementById('nombreUsuario').value;
    const apellidos = document.getElementById('apellidosUsuario').value;
    const correo = document.getElementById('correoRegistro').value;
    const password = document.getElementById('passwordRegistro').value;
    const estado = document.getElementById('regionAcceso').value;
    const aceptaTerminos = document.getElementById('terminosEnvio').checked;

    // Validaciones
    if (!validarNombre(nombre)) {
        mostrarError("⚠️ El nombre solo puede contener letras y espacios.");
        return;
    }
    if (!validarNombre(apellidos)) {
        mostrarError("⚠️ Los apellidos solo pueden contener letras y espacios.");
        return;
    }
    if (!validarCorreo(correo)) {
        mostrarError("⚠️ El correo no es válido o el dominio final no tiene 3 letras.");
        return;
    }
    if (password.trim().length < 6) {
        mostrarError("⚠️ La contraseña debe tener al menos 6 caracteres.");
        return;
    }
    if (estado === "") {
        mostrarError("⚠️ Por favor selecciona tu estado de procedencia.");
        return;
    }
    if (!aceptaTerminos) {
        mostrarError("⚠️ Debes aceptar los términos.");
        return;
    }

    const dispositivo = document.querySelector('input[name="tipoDispositivo"]:checked').value;
    const verificacion = document.querySelector('input[name="metodoSeguridad"]:checked').value;

    const formData = new FormData();
    formData.append('nombre', nombre);
    formData.append('apellidos', apellidos);
    formData.append('correo', correo);
    formData.append('password', password);
    formData.append('estado', estado);
    formData.append('dispositivo', dispositivo);
    formData.append('verificacion', verificacion);
    formData.append('terminos', aceptaTerminos ? 1 : 0);

    fetch('registrar.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert("✅ ¡Registro exitoso! Bienvenido a Cubos de Misterio.");
            window.location.href = "portada.html";
        } else {
            mostrarError("⚠️ " + data.message);
        }
    })
    .catch(error => {
        mostrarError("⚠️ Error de conexión. Revisa que registrar.php exista.");
        console.error(error);
    });
}
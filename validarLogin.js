document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("formLogin");
    const correoInput = document.getElementById("correoLogin");
    const passInput = document.getElementById("passwordLogin");
    const errorBox = document.getElementById("errorFormularioBox");

    if (!form) return;

    function mostrarError(mensaje) {
        if (errorBox) {
            errorBox.textContent = mensaje;
            errorBox.style.display = "block";
        } else {
            alert(mensaje);
        }
    }

    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        e.stopImmediatePropagation();

        if (errorBox) {
            errorBox.textContent = "";
            errorBox.style.display = "none";
        }

        const correo = correoInput ? correoInput.value.trim() : "";
        const password = passInput ? passInput.value : "";

        if (!correo || !password) {
            mostrarError("Por favor escribe tu correo y contraseña.");
            return;
        }

        try {
            const cuerpo = new URLSearchParams();
            cuerpo.append("correo", correo);
            cuerpo.append("password", password);

            const respuesta = await fetch("login.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: cuerpo.toString(),
                credentials: "same-origin"
            });

            const texto = await respuesta.text();
            let datos;

            try {
                datos = JSON.parse(texto);
            } catch {
                mostrarError("El servidor devolvió una respuesta no válida: " + texto);
                return;
            }

            if (!datos.ok) {
                mostrarError(datos.mensaje || "Correo o contraseña incorrectos.");
                return;
            }

            const rol = String(datos.tipo_usuario || "").trim().toLowerCase();
            if (rol === "administrador") {
                window.location.href = "admin.php";
            } else {
                window.location.href = datos.redirect || "categorias.html";
            }
        } catch {
            mostrarError("No se pudo conectar con login.php. Revisa que Apache y MySQL estén encendidos en XAMPP.");
        }
    }, true);
});
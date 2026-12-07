const formulario = document.getElementById("formResena");
const nombreInput = document.getElementById("nombreResena");
const comentarioInput = document.getElementById("comentarioResena");
const calificacionInput = document.getElementById("calificacionResena");
const estrellas = document.querySelectorAll("#estrellasInput span");
const contenedorResenas = document.getElementById("resenasPublicadas");
const resumenCalificacion = document.getElementById("resumenCalificacion");
const etiquetaCategoria = document.getElementById("etiquetaCategoriaResena");
const estadoMensaje = document.getElementById("estadoResena");

const parametros = new URLSearchParams(window.location.search);
const categoria = (parametros.get("categoria") || "general").trim() || "general";

let calificacionSeleccionada = 0;

if (etiquetaCategoria) {
    etiquetaCategoria.textContent = categoria === "general" ? "Categoría general" : categoria;
}

function mostrarEstado(texto, tipo = "info") {
    if (!estadoMensaje) return;
    estadoMensaje.textContent = texto;
    estadoMensaje.className = "estado-resena estado-" + tipo;
    estadoMensaje.style.display = texto ? "block" : "none";
}

function actualizarEstrellas() {
    estrellas.forEach(function (estrella) {
        const valor = Number(estrella.dataset.valor);
        estrella.classList.toggle("seleccionada", valor <= calificacionSeleccionada);
    });
}

estrellas.forEach(function (estrella) {
    estrella.addEventListener("click", function () {
        calificacionSeleccionada = Number(estrella.dataset.valor);
        calificacionInput.value = calificacionSeleccionada;
        actualizarEstrellas();
        mostrarEstado("", "info");
    });
});

function actualizarResumen(resenas) {
    if (!resumenCalificacion) return;
    if (!resenas.length) {
        resumenCalificacion.innerHTML = "<strong>★ 0.0</strong> / 5 <span>(0 opiniones)</span>";
        return;
    }
    const suma = resenas.reduce((acc, item) => acc + Number(item.calificacion || 0), 0);
    const promedio = (suma / resenas.length).toFixed(1);
    resumenCalificacion.innerHTML = `<strong>★ ${promedio}</strong> / 5 <span>(${resenas.length} ${resenas.length === 1 ? "opinión" : "opiniones"})</span>`;
}

function renderizarResenas(resenas) {
    contenedorResenas.innerHTML = "";
    actualizarResumen(resenas);

    if (!Array.isArray(resenas) || resenas.length === 0) {
        const mensaje = document.createElement("p");
        mensaje.className = "sin-resenas";
        mensaje.textContent = "Aún no hay opiniones en esta categoría. ¡Sé la primera persona en compartir tu experiencia!";
        contenedorResenas.appendChild(mensaje);
        return;
    }

    resenas.forEach(function (resena) {
        const calif = Math.min(5, Math.max(1, Number(resena.calificacion) || 5));

        const tarjeta = document.createElement("article");
        tarjeta.className = "resena-card";

        const parteSuperior = document.createElement("div");
        parteSuperior.className = "resena-top";

        const autorWrap = document.createElement("div");
        autorWrap.className = "resena-autor-wrap";

        const avatar = document.createElement("span");
        avatar.className = "resena-avatar";
        avatar.textContent = (resena.nombre || "?").trim().charAt(0).toUpperCase() || "?";

        const nombre = document.createElement("span");
        nombre.className = "resena-nombre";
        nombre.textContent = resena.nombre;

        autorWrap.appendChild(avatar);
        autorWrap.appendChild(nombre);

        const fecha = document.createElement("span");
        fecha.className = "resena-fecha";
        fecha.textContent = resena.fecha || "";

        parteSuperior.appendChild(autorWrap);
        parteSuperior.appendChild(fecha);

        const estrellasTexto = document.createElement("div");
        estrellasTexto.className = "resena-estrellas";
        estrellasTexto.textContent = "★".repeat(calif) + "☆".repeat(5 - calif);

        const comentario = document.createElement("p");
        comentario.className = "resena-comentario";
        comentario.textContent = resena.comentario;

        tarjeta.appendChild(parteSuperior);
        tarjeta.appendChild(estrellasTexto);
        tarjeta.appendChild(comentario);

        contenedorResenas.appendChild(tarjeta);
    });
}

async function leerRespuestaJson(resp) {
    const texto = await resp.text();
    try {
        return JSON.parse(texto);
    } catch (e) {
        throw new Error("Respuesta inválida del servidor (revisa que resenas.php exista en la misma carpeta y Apache esté activo).");
    }
}

async function cargarResenas() {
    contenedorResenas.innerHTML = '<p class="sin-resenas">Cargando opiniones...</p>';
    try {
        const url = "resenas.php?categoria=" + encodeURIComponent(categoria);
        const resp = await fetch(url, { cache: "no-store" });
        const data = await leerRespuestaJson(resp);

        if (!resp.ok || !data.ok) {
            throw new Error(data.mensaje || "No se pudieron cargar las reseñas.");
        }

        renderizarResenas(data.resenas || []);
    } catch (error) {
        console.error(error);
        contenedorResenas.innerHTML = `<p class="sin-resenas">${error.message}</p>`;
    }
}

formulario.addEventListener("submit", async function (evento) {
    evento.preventDefault();

    const nombre = nombreInput.value.trim();
    const comentario = comentarioInput.value.trim();

    if (nombre === "" || comentario === "") {
        mostrarEstado("Completa tu nombre y tu opinión antes de publicar.", "aviso");
        return;
    }

    if (calificacionSeleccionada < 1 || calificacionSeleccionada > 5) {
        mostrarEstado("Selecciona una calificación de 1 a 5 estrellas.", "aviso");
        return;
    }

    const btnSubmit = formulario.querySelector("button[type='submit']");
    if (btnSubmit) btnSubmit.disabled = true;

    try {
        const resp = await fetch("resenas.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                categoria: categoria,
                nombre: nombre,
                calificacion: calificacionSeleccionada,
                comentario: comentario
            })
        });

        const data = await leerRespuestaJson(resp);
        if (!resp.ok || !data.ok) {
            throw new Error(data.mensaje || "No se pudo guardar la reseña.");
        }

        formulario.reset();
        calificacionSeleccionada = 0;
        calificacionInput.value = 0;
        actualizarEstrellas();
        mostrarEstado(data.mensaje || "¡Tu opinión se guardó correctamente!", "exito");
        await cargarResenas();
    } catch (error) {
        console.error(error);
        mostrarEstado(error.message || "Ocurrió un error al guardar tu reseña.", "error");
    } finally {
        if (btnSubmit) btnSubmit.disabled = false;
    }
});

cargarResenas();
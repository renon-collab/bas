/* =====================================================================
   varita.js  ·  Cursor de varita mágica con estela de chispas ✨
   Uso: agrega esta línea antes de </body> en cada página:
        <script src="varita.js"></script>
   No necesita librerías. Solo se activa con mouse (no en pantallas táctiles).
   ===================================================================== */
(function () {
    'use strict';
    if (window.__varitaMagica) return;
    window.__varitaMagica = true;

    /* Solo con mouse o trackpad; en celulares no hay cursor */
    if (!window.matchMedia || !window.matchMedia('(pointer: fine)').matches) return;

    /* ---------- 1. LA VARITA (SVG como cursor) ---------- */
    var svg =
        "<svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 32 32'>" +
        "<line x1='5' y1='27' x2='20' y2='12' stroke='%236b3ce0' stroke-width='4' stroke-linecap='round'/>" +
        "<line x1='5' y1='27' x2='10' y2='22' stroke='%23ffd43b' stroke-width='4' stroke-linecap='round'/>" +
        "<path d='M23 2l2.2 4.8L30 9l-4.8 2.2L23 16l-2.2-4.8L16 9l4.8-2.2z' fill='%23ffd43b' stroke='%23e29a00' stroke-width='1' stroke-linejoin='round'/>" +
        "</svg>";
    var cursor = 'url("data:image/svg+xml;utf8,' + svg + '") 23 9, auto';

    var estilo = document.createElement('style');
    estilo.id = 'varita-estilos';
    /* !important para que también se vea sobre botones, enlaces y objetos arrastrables.
       Si quieres conservar la manita normal en los botones, quita el "*" y deja solo html, body. */
    estilo.textContent = 'html, body, * { cursor: ' + cursor + ' !important; }';
    document.head.appendChild(estilo);

    /* ---------- 2. ESTELA DE CHISPAS ---------- */
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var COLORES = ['#ffd43b', '#ff8fa3', '#b197fc', '#74c0fc', '#fff3bf'];
    var FORMAS = ['✦', '✧', '✨', '⋆'];
    var ultimo = 0;

    document.addEventListener('mousemove', function (e) {
        var ahora = performance.now();
        if (ahora - ultimo < 45) return;   /* una chispa cada ~45 ms */
        ultimo = ahora;

        var s = document.createElement('span');
        s.textContent = FORMAS[Math.floor(Math.random() * FORMAS.length)];
        var tam = 10 + Math.random() * 12;
        s.style.cssText =
            'position:fixed;z-index:2147483647;pointer-events:none;user-select:none;line-height:1;' +
            'left:' + e.clientX + 'px;top:' + e.clientY + 'px;font-size:' + tam + 'px;' +
            'color:' + COLORES[Math.floor(Math.random() * COLORES.length)] + ';' +
            'text-shadow:0 0 6px currentColor;margin:-6px 0 0 -6px;';
        document.body.appendChild(s);

        var dx = (Math.random() - 0.5) * 40;
        var dy = 20 + Math.random() * 40;
        var giro = (Math.random() - 0.5) * 240;
        if (!s.animate) { setTimeout(function () { s.remove(); }, 600); return; }
        var a = s.animate([
            { transform: 'translate(0,0) scale(1) rotate(0deg)', opacity: 1 },
            { transform: 'translate(' + dx + 'px,' + dy + 'px) scale(.2) rotate(' + giro + 'deg)', opacity: 0 }
        ], { duration: 650 + Math.random() * 450, easing: 'ease-out' });
        a.onfinish = function () { s.remove(); };
    }, { passive: true });
})();
/* =====================================================================
   unboxing.js  ·  Cubos de Misterio
   Animación de "unboxing" interactiva: una caja 3D que se abre y deja
   sacar, mover y descubrir los productos de cada categoría.
   Uso:  abrirUnboxing({ cajas:[{categoria:'Pijamada', version:'Premium', cantidad:1}],
                         pedido: 12, resumen: 'texto...', destino: 'categorias.html' })
   Opciones extra de cfg:  sinEnvio:true (salta la pantalla del camión) · probRaro:0.10 (probabilidad del objeto dorado).
   Para probar el dorado: agrega ?dorado=1 a la URL.
   No necesita librerías externas (funciona sin internet).
   ===================================================================== */
(function () {
    'use strict';
    if (window.abrirUnboxing) return;

    /* ---------- 1. PRODUCTOS POR CATEGORÍA (edita aquí emojis, nombres y textos) ---------- */
    var CATALOGO = {
        'pijamada': {
            colores: ['#a48cfb', '#6348ef', '#4a33c4'],
            items: [
                { e: '🍿', n: 'Palomitas', d: 'Para el maratón de películas de la noche.' },
                { e: '🧸', n: 'Peluche', d: 'El compañero más suave para dormir abrazado.' },
                { e: '😴', n: 'Antifaz', d: 'Para dormir hasta tarde sin que entre la luz.' },
                { e: '🧦', n: 'Calcetines', d: 'Calientitos y con diseños divertidos.' },
                { e: '🍬', n: 'Dulces', d: 'Surtido de golosinas para compartir.' },
                { e: '🔦', n: 'Linterna', d: 'Perfecta para contar historias de miedo.' }
            ],
            premium: [
                { e: '☁️', n: 'Almohada nube', d: 'Edición Premium: la almohada más esponjosa.' },
                { e: '☕', n: 'Chocolate caliente', d: 'Edición Premium: con malvaviscos incluidos.' }
            ]
        },
        'noche de peliculas': {
            colores: ['#ff8fa3', '#d6336c', '#8f1d4a'],
            items: [
                { e: '🍿', n: 'Palomitas', d: 'No hay película sin palomitas.' },
                { e: '🎟️', n: 'Boletos', d: 'Entradas para tu función privada.' },
                { e: '🥤', n: 'Refresco', d: 'Bien frío para acompañar la peli.' },
                { e: '🎬', n: 'Claqueta', d: '¡Luces, cámara, acción!' },
                { e: '🍫', n: 'Chocolates', d: 'El snack dulce de la función.' },
                { e: '🕶️', n: 'Lentes 3D', d: 'Para que todo parezca salirse de la pantalla.' }
            ],
            premium: [
                { e: '📽️', n: 'Mini proyector', d: 'Edición Premium: ¡cine en tu pared!' },
                { e: '🛋️', n: 'Cojín cinéfilo', d: 'Edición Premium: el mejor asiento de la sala.' }
            ]
        },
        'reunion familiar': {
            colores: ['#ffc078', '#f08c00', '#b35c00'],
            items: [
                { e: '🎲', n: 'Juego de mesa', d: 'Diversión para todas las edades.' },
                { e: '🃏', n: 'Baraja', d: 'Para la ronda de cartas familiar.' },
                { e: '📸', n: 'Foto instantánea', d: 'Para guardar el recuerdo al momento.' },
                { e: '🍰', n: 'Postre', d: 'Un dulce para compartir en familia.' },
                { e: '🎈', n: 'Globos', d: 'Para decorar y celebrar juntos.' },
                { e: '🧩', n: 'Rompecabezas', d: 'Armen juntos la imagen completa.' }
            ],
            premium: [
                { e: '🖼️', n: 'Marco de fotos', d: 'Edición Premium: para la foto del día.' },
                { e: '🍪', n: 'Galletas', d: 'Edición Premium: horneadas para la ocasión.' }
            ]
        },
        'dia de relajacion': {
            colores: ['#63e6be', '#12b886', '#087f5b'],
            items: [
                { e: '🕯️', n: 'Vela aromática', d: 'Con aroma a lavanda para calmar la mente.' },
                { e: '🧴', n: 'Crema', d: 'Hidratante suave para consentirte.' },
                { e: '🫧', n: 'Sales de baño', d: 'Para un baño lleno de burbujas.' },
                { e: '🍵', n: 'Té relajante', d: 'Manzanilla calientita para desconectarte.' },
                { e: '🧖', n: 'Mascarilla facial', d: 'Un spa en casa en 10 minutos.' },
                { e: '📖', n: 'Libro', d: 'Una buena lectura sin prisa.' }
            ],
            premium: [
                { e: '🌿', n: 'Aceites esenciales', d: 'Edición Premium: aromaterapia completa.' },
                { e: '🎧', n: 'Música zen', d: 'Edición Premium: playlist para relajarte.' }
            ]
        },
        'reunion de amigos': {
            colores: ['#ffe066', '#fab005', '#e8590c'],
            items: [
                { e: '🎲', n: 'Juego de mesa', d: 'Retos y risas garantizadas.' },
                { e: '🃏', n: 'Cartas', d: 'Para el torneo de la tarde.' },
                { e: '🎉', n: 'Confeti', d: '¡Fiesta! Explota en el momento justo.' },
                { e: '🎤', n: 'Micrófono', d: 'Para el karaoke más desafinado.' },
                { e: '🥨', n: 'Botanas', d: 'Snacks salados para todos.' },
                { e: '🎯', n: 'Retos', d: 'Tarjetas con desafíos divertidos.' }
            ],
            premium: [
                { e: '🏆', n: 'Trofeo', d: 'Edición Premium: para el campeón del día.' },
                { e: '📷', n: 'Fotos locas', d: 'Edición Premium: accesorios para selfies.' }
            ]
        },
        'dia en pareja': {
            colores: ['#ffa8c5', '#e64980', '#a61e4d'],
            items: [
                { e: '🌹', n: 'Rosa', d: 'Un detalle clásico que nunca falla.' },
                { e: '🍫', n: 'Chocolates', d: 'Para endulzar el día.' },
                { e: '💌', n: 'Carta', d: 'Un mensaje escrito a mano.' },
                { e: '🕯️', n: 'Velas', d: 'Ambiente perfecto para una cena.' },
                { e: '🥂', n: 'Jugo espumoso', d: 'Para el brindis (sin alcohol).' },
                { e: '🧸', n: 'Peluche corazón', d: 'Suave, tierno y con mucho cariño.' }
            ],
            premium: [
                { e: '🎶', n: 'Playlist para dos', d: 'Edición Premium: canciones para el momento.' },
                { e: '📸', n: 'Foto instantánea', d: 'Edición Premium: el recuerdo de la cita.' }
            ]
        }
    };
    var GENERICO = {
        colores: ['#8c78ff', '#6348ef', '#4a33c4'],
        items: [
            { e: '🎁', n: 'Sorpresa', d: 'Un regalo misterioso.' },
            { e: '🎈', n: 'Globos', d: 'Para celebrar.' },
            { e: '🍬', n: 'Dulces', d: 'Golosinas surtidas.' },
            { e: '🎲', n: 'Juego', d: 'Diversión asegurada.' },
            { e: '🧸', n: 'Peluche', d: 'Suavecito y tierno.' },
            { e: '✨', n: 'Magia', d: 'Un toque especial.' }
        ],
        premium: [
            { e: '🏆', n: 'Premio', d: 'Edición Premium.' },
            { e: '💎', n: 'Joya', d: 'Edición Premium.' }
        ]
    };

    function clave(s) {
        return String(s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
    }
    function datosDe(caja) {
        var cat = CATALOGO[clave(caja.categoria)] || GENERICO;
        var prem = /prem/i.test(caja.version || '');
        return { colores: cat.colores, items: cat.items.concat(prem ? cat.premium : []), premium: prem };
    }

    /* ---------- 1b. OBJETO RARO DORADO ---------- */
    var PROB_RARO = 0.10;   // probabilidad por caja (0.10 = 10 %). 0 = nunca, 1 = siempre
    var RAROS = [
        { e: '👑', n: 'Corona dorada', d: '¡Objeto RARO! Muy pocas cajas lo traen.' },
        { e: '🏆', n: 'Copa dorada', d: '¡Objeto RARO! Eres de los pocos que la consiguen.' },
        { e: '🪙', n: 'Moneda dorada', d: '¡Objeto RARO! Brilla distinto a todo lo demás.' },
        { e: '🌟', n: 'Estrella dorada', d: '¡Objeto RARO! Una estrella solo para ti.' },
        { e: '🥇', n: 'Medalla dorada', d: '¡Objeto RARO! Premio para el mejor explorador.' }
    ];
    function tocaRaro(cfg) {
        if (/[?&]dorado=1/.test(location.search)) return true;   // truco para probar: agrega ?dorado=1 a la URL
        var p = (cfg && typeof cfg.probRaro === 'number') ? cfg.probRaro : PROB_RARO;
        return Math.random() < p;
    }
    function leerDorados() {
        try { return parseInt(localStorage.getItem('cubos_dorados'), 10) || 0; } catch (e) { return 0; }
    }
    function sumarDorado() {
        try { localStorage.setItem('cubos_dorados', String(leerDorados() + 1)); } catch (e) { }
    }

    /* ---------- 1c. FÍSICA (gravedad, rebotes y choques) ---------- */
    var GRAVEDAD = 0.75, REBOTE = 0.62, ROCE_SUELO = 0.88, AIRE = 0.996, VMAX = 34;
    function pasoFisica(L, W, H, r) {
        var xmin = r + 4, xmax = W - r - 4, ymin = r + 6, ymax = H - r - 30;
        var i, j, a, b;
        function limites(p) {
            if (p.x < xmin) { p.x = xmin; p.vx = -p.vx * REBOTE; }
            else if (p.x > xmax) { p.x = xmax; p.vx = -p.vx * REBOTE; }
            if (p.y < ymin) { p.y = ymin; p.vy = -p.vy * REBOTE; }
            if (p.y >= ymax) {
                p.y = ymax;
                if (Math.abs(p.vy) < 2.2) p.vy = 0; else p.vy = -p.vy * REBOTE;
                p.vx *= ROCE_SUELO;
                if (Math.abs(p.vx) < 0.12) p.vx = 0;
            }
        }
        for (i = 0; i < L.length; i++) {
            a = L[i];
            if (!a.fis) continue;
            a.vy += GRAVEDAD; a.vx *= AIRE; a.vy *= AIRE;
            a.vx = Math.max(-VMAX, Math.min(VMAX, a.vx));
            a.vy = Math.max(-VMAX, Math.min(VMAX, a.vy));
            a.x += a.vx; a.y += a.vy;
            limites(a);
        }
        /* choques entre objetos */
        var minimo = r * 1.9;
        for (i = 0; i < L.length; i++) {
            for (j = i + 1; j < L.length; j++) {
                a = L[i]; b = L[j];
                if (!a.fis || !b.fis) continue;
                var dx = b.x - a.x, dy = b.y - a.y, d2 = dx * dx + dy * dy;
                if (d2 >= minimo * minimo) continue;
                var d = Math.sqrt(d2), nx, ny;
                if (d < 0.01) { nx = 0; ny = 1; d = 0.01; } else { nx = dx / d; ny = dy / d; }
                var solape = (minimo - d) / 2;
                a.x -= nx * solape; a.y -= ny * solape;
                b.x += nx * solape; b.y += ny * solape;
                var rel = (b.vx - a.vx) * nx + (b.vy - a.vy) * ny;
                if (rel < 0) {
                    var imp = -(1 + 0.45) * rel / 2;
                    a.vx -= imp * nx; a.vy -= imp * ny;
                    b.vx += imp * nx; b.vy += imp * ny;
                }
            }
        }
        for (i = 0; i < L.length; i++) { if (L[i].fis) limites(L[i]); }
    }

    /* ---------- 1d. CAMIÓN DE ENTREGA (SVG) ---------- */
    var CAMION_SVG = '<svg viewBox="0 0 130 80" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">' +
        '<rect x="4" y="8" width="78" height="46" rx="7" fill="#fff" stroke="#6b3ce0" stroke-width="3"/>' +
        '<text x="43" y="41" font-size="26" text-anchor="middle">🎁</text>' +
        '<path d="M86 22h20l16 18v14H86z" fill="#7b5df0" stroke="#4a33c4" stroke-width="3" stroke-linejoin="round"/>' +
        '<path d="M94 28h10l9 11H94z" fill="#d9f0ff"/>' +
        '<g class="ub-rueda"><circle cx="28" cy="58" r="11" fill="#2a282f"/><circle cx="28" cy="58" r="4.5" fill="#cfc8e8"/><rect x="26.5" y="48.5" width="3" height="6" fill="#cfc8e8"/></g>' +
        '<g class="ub-rueda"><circle cx="102" cy="58" r="11" fill="#2a282f"/><circle cx="102" cy="58" r="4.5" fill="#cfc8e8"/><rect x="100.5" y="48.5" width="3" height="6" fill="#cfc8e8"/></g>' +
        '</svg>';

    /* ---------- 2. ESTILOS ---------- */
    var CSS = '' +
        '.ub-fondo{position:fixed;inset:0;z-index:99998;display:flex;align-items:center;justify-content:center;padding:14px;overflow:auto;' +
        'background:linear-gradient(135deg,#fff3c4 0%,#fcd3e6 50%,#e3cbf9 100%);font-family:"Plus Jakarta Sans",system-ui,-apple-system,"Segoe UI",sans-serif;animation:ub-fade .35s ease-out}' +
        '.ub-card{position:relative;width:100%;max-width:900px;margin:auto;background:rgba(255,255,255,.86);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);' +
        'border-radius:28px;padding:22px 22px 20px;box-shadow:0 28px 70px rgba(123,93,240,.32);animation:ub-pop .45s cubic-bezier(.2,.9,.3,1.15)}' +
        '.ub-top{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap}' +
        '.ub-pedido{display:inline-block;background:#e4f6ee;color:#17734d;font-size:12px;font-weight:800;padding:5px 12px;border-radius:999px;margin-bottom:8px}' +
        '.ub-titulo{margin:0;font-size:24px;font-weight:800;color:#2a282f;line-height:1.2}' +
        '.ub-sub{margin:4px 0 0;font-size:14px;color:#6a6670}' +
        '.ub-pasos{display:flex;gap:6px;align-items:center}' +
        '.ub-paso{width:10px;height:10px;border-radius:50%;background:#d9ccff;transition:all .25s}' +
        '.ub-paso.act{width:28px;border-radius:999px;background:#6b3ce0}' +
        '.ub-paso.hecho{background:#22a06b}' +
        '.ub-escena{position:relative;margin-top:14px;height:clamp(370px,62vh,470px);border-radius:22px;overflow:hidden;touch-action:none;user-select:none;-webkit-user-select:none;' +
        'background:radial-gradient(ellipse at 50% 88%,rgba(123,93,240,.28),transparent 62%),linear-gradient(180deg,#f8f4ff,#ece2ff);cursor:grab}' +
        '.ub-escena.arrastrando{cursor:grabbing}' +
        '.ub-ayuda{position:absolute;left:0;right:0;bottom:10px;text-align:center;font-size:12.5px;font-weight:700;color:#7d73a3;pointer-events:none;z-index:60}' +
        '.ub-sombra{position:absolute;left:50%;width:calc(var(--l)*1.5);height:calc(var(--l)*.38);margin-left:calc(var(--l)*-.75);border-radius:50%;background:radial-gradient(ellipse,rgba(60,35,150,.38),transparent 70%);pointer-events:none}' +
        '.ub-persp{position:absolute;left:50%;width:0;height:0;perspective:1100px}' +
        '.ub-caja{--c1:#a48cfb;--c2:#6348ef;--c3:#4a33c4;position:absolute;width:var(--l);height:var(--l);left:calc(var(--l)/-2);top:calc(var(--l)/-2);transform-style:preserve-3d}' +
        '.ub-cara{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;border:3px solid rgba(255,255,255,.3);border-radius:6px;' +
        'color:#fff;font-weight:800;font-size:calc(var(--l)*.5);backface-visibility:hidden;-webkit-backface-visibility:hidden}' +
        '.ub-cara::before{content:"";position:absolute;inset:0;border-radius:inherit;background:linear-gradient(135deg,rgba(255,255,255,.26),transparent 45%)}' +
        '.ub-f{transform:translateZ(var(--h));background:linear-gradient(145deg,var(--c1),var(--c2))}' +
        '.ub-b{transform:rotateY(180deg) translateZ(var(--h));background:linear-gradient(145deg,var(--c1),var(--c2))}' +
        '.ub-d{transform:rotateY(90deg) translateZ(var(--h));background:linear-gradient(145deg,var(--c2),var(--c3))}' +
        '.ub-i{transform:rotateY(-90deg) translateZ(var(--h));background:linear-gradient(145deg,var(--c1),var(--c2))}' +
        '.ub-fondo-c{transform:rotateX(-90deg) translateZ(var(--h));background:var(--c3)}' +
        /* interior (se ve cuando la caja está abierta) */
        '.ub-if{transform:translateZ(calc(var(--h) - 3px)) rotateY(180deg);background:var(--c3)}' +
        '.ub-ib{transform:rotateY(180deg) translateZ(calc(var(--h) - 3px)) rotateY(180deg);background:var(--c3)}' +
        '.ub-id{transform:rotateY(90deg) translateZ(calc(var(--h) - 3px)) rotateY(180deg);background:var(--c3);filter:brightness(.85)}' +
        '.ub-ii{transform:rotateY(-90deg) translateZ(calc(var(--h) - 3px)) rotateY(180deg);background:var(--c3);filter:brightness(.8)}' +
        '.ub-piso{transform:rotateX(-90deg) translateZ(calc(var(--h) - 3px)) rotateY(180deg);background:radial-gradient(circle,#fff6,transparent 70%),var(--c3);filter:brightness(.7)}' +
        '.ub-cara.ub-f span,.ub-cara.ub-b span,.ub-cara.ub-d span,.ub-cara.ub-i span{text-shadow:0 4px 10px rgba(0,0,0,.2)}' +
        /* tapa con bisagra atrás */
        '.ub-bisagra{position:absolute;left:0;top:0;width:100%;height:0;transform-style:preserve-3d;transform:translateZ(calc(var(--h) * -1))}' +
        '.ub-tapa{position:absolute;left:-4%;top:0;width:108%;height:calc(var(--l)*1.08);transform-origin:50% 0;transform:rotateX(90deg);transform-style:preserve-3d;' +
        'transition:transform 1s cubic-bezier(.3,1.25,.5,1);background:linear-gradient(145deg,var(--c1),var(--c2));border:3px solid rgba(255,255,255,.35);border-radius:8px;' +
        'display:flex;align-items:center;justify-content:center}' +
        '.ub-tapa.abierta{transform:rotateX(228deg)}' +
        '.ub-tapa::before{content:"";position:absolute;left:44%;width:12%;top:0;bottom:0;background:linear-gradient(90deg,#ffe28a,#ffc53d);box-shadow:0 0 0 1px rgba(0,0,0,.05)}' +
        '.ub-tapa::after{content:"";position:absolute;top:44%;height:12%;left:0;right:0;background:linear-gradient(180deg,#ffe28a,#ffc53d)}' +
        '.ub-tapa .ub-sim{position:relative;z-index:2;transform:translateZ(2px);backface-visibility:hidden;-webkit-backface-visibility:hidden;font-size:calc(var(--l)*.4);font-weight:800;color:#fff;' +
        'background:rgba(0,0,0,.18);width:calc(var(--l)*.42);height:calc(var(--l)*.42);border-radius:50%;display:flex;align-items:center;justify-content:center}' +
        /* objetos */
        '.ub-item{position:absolute;left:0;top:0;width:var(--it);margin-left:calc(var(--it)/-2);margin-top:calc(var(--it)/-2);text-align:center;cursor:grab;touch-action:none;outline:none;z-index:10;' +
        'opacity:0;transform:scale(.2);transition:left .85s cubic-bezier(.2,.9,.3,1.12),top .85s cubic-bezier(.2,.9,.3,1.12),transform .5s cubic-bezier(.2,.9,.3,1.3),opacity .3s}' +
        '.ub-item.visible{opacity:1;transform:scale(1) rotate(var(--rot,0deg))}' +
        '.ub-item.arrastrando{transition:transform .15s,opacity .3s;cursor:grabbing;z-index:50;transform:scale(1.18) rotate(var(--rot,0deg))}' +
        '.ub-item.sel .ub-ficha{box-shadow:0 0 0 4px #ffd43b,0 16px 28px rgba(75,50,170,.3)}' +
        '.ub-ficha{position:relative;width:var(--it);height:var(--it);border-radius:26px;background:#fff;border:3px solid #fff;display:flex;align-items:center;justify-content:center;font-size:calc(var(--it)*.55);' +
        'box-shadow:0 12px 24px rgba(75,50,170,.25),inset 0 -6px 0 rgba(123,93,240,.13);animation:ub-flota 3s ease-in-out infinite;animation-delay:var(--dl,0s)}' +
        '.ub-item:not(.visto) .ub-ficha::after{content:"✨";position:absolute;top:-8px;right:-6px;font-size:18px;animation:ub-chispa 1.2s ease-in-out infinite}' +
        '.ub-item.visto .ub-ficha::before{content:"✓";position:absolute;top:-6px;right:-6px;width:22px;height:22px;border-radius:50%;background:#22a06b;color:#fff;font-size:13px;font-weight:800;display:flex;align-items:center;justify-content:center;border:2px solid #fff}' +
        '.ub-nombre{display:inline-block;margin-top:7px;padding:2px 9px;border-radius:999px;background:rgba(255,255,255,.92);color:#3b354d;font-size:11.5px;font-weight:800;white-space:nowrap;box-shadow:0 3px 8px rgba(75,50,170,.12)}' +
        /* panel de info */
        '.ub-panel{display:flex;gap:14px;align-items:center;margin-top:14px;padding:12px 16px;border-radius:18px;background:#faf8ff;border:1px solid #e4dbfb;min-height:78px}' +
        '.ub-panel-emoji{flex:none;width:54px;height:54px;border-radius:16px;background:#fff;display:flex;align-items:center;justify-content:center;font-size:30px;box-shadow:0 6px 14px rgba(107,60,224,.14)}' +
        '.ub-panel-txt{flex:1;min-width:0}' +
        '.ub-panel-txt b{display:block;font-size:15.5px;color:#2a282f}' +
        '.ub-panel-txt span{display:block;font-size:13.5px;color:#6a6670;margin-top:2px}' +
        '.ub-prog{flex:none;text-align:right;min-width:96px;font-size:12px;font-weight:800;color:#6b3ce0}' +
        '.ub-barra{height:8px;border-radius:999px;background:#e4dbfb;margin-top:6px;overflow:hidden}' +
        '.ub-barra i{display:block;height:100%;width:0;border-radius:inherit;background:linear-gradient(90deg,#a48cfb,#6b3ce0);transition:width .4s}' +
        '.ub-botones{display:flex;gap:10px;flex-wrap:wrap;margin-top:14px}' +
        '.ub-btn{flex:1;min-width:150px;padding:14px 18px;border:0;border-radius:14px;cursor:pointer;font:inherit;font-size:15px;font-weight:800;color:#fff;background:linear-gradient(135deg,#a48cfb,#7b5df0);box-shadow:0 10px 22px rgba(123,93,240,.32);transition:transform .15s,filter .15s}' +
        '.ub-btn:hover{transform:translateY(-1px);filter:brightness(1.05)}' +
        '.ub-btn.sec{background:#fff;color:#6b3ce0;border:2px solid #d9ccff;box-shadow:none}' +
        '.ub-btn[hidden]{display:none}' +
        '.ub-final{text-align:center;padding:26px 10px 6px}' +
        '.ub-final .ub-big{font-size:64px;animation:ub-pop .5s}' +
        '.ub-final h2{margin:6px 0 8px;font-size:26px;font-weight:800;color:#2a282f}' +
        '.ub-final pre{margin:14px auto 0;max-width:460px;text-align:left;white-space:pre-wrap;font:inherit;font-size:14px;line-height:1.7;color:#4f4a5c;background:#faf8ff;border:1px solid #e4dbfb;border-radius:16px;padding:16px 18px}' +
        '.ub-confeti{position:fixed;z-index:99999;width:10px;height:14px;border-radius:2px;pointer-events:none}' +
        /* objeto raro dorado */
        '.ub-item.raro::before{content:"";position:absolute;left:-16px;top:-16px;width:calc(var(--it) + 32px);height:calc(var(--it) + 32px);border-radius:50%;pointer-events:none;z-index:-1;' +
        'background:conic-gradient(from 0deg,transparent 0%,rgba(255,212,59,.95) 18%,transparent 40%,rgba(255,244,170,.95) 62%,transparent 85%);filter:blur(4px);animation:ub-gira 2.2s linear infinite}' +
        '.ub-item.raro .ub-ficha{background:radial-gradient(circle at 30% 25%,#fffbe0,#ffd43b 48%,#e29a00);border-color:#fff2a8;' +
        'box-shadow:0 0 0 3px #ffd43b,0 0 24px 8px rgba(255,196,0,.8),inset 0 -6px 0 rgba(160,100,0,.25);animation:ub-flota 3s ease-in-out infinite,ub-brillo 1.3s ease-in-out infinite}' +
        '.ub-item.raro:not(.visto) .ub-ficha::after{content:"✨";top:-16px;right:-14px;font-size:28px;animation:ub-chispa .7s ease-in-out infinite}' +
        '.ub-item.raro .ub-nombre{background:linear-gradient(90deg,#ffe066,#ffc53d);color:#5c3b00}' +
        '.ub-escena.ub-dest::after{content:"";position:absolute;inset:0;pointer-events:none;z-index:70;background:radial-gradient(circle at 50% 50%,rgba(255,236,140,.95),rgba(255,212,59,0) 70%);animation:ub-destello .9s ease-out forwards}' +
        /* fisica: sin transicion de posicion, la mueve el motor */
        '.ub-item.fisica{transition:transform .12s linear,opacity .3s}' +
        /* pantalla "tu caja viene en camino" */
        '.ub-envio{text-align:center;padding:8px 4px 4px}' +
        '.ub-ruta{position:relative;margin-top:16px;height:210px;border-radius:22px;overflow:hidden;background:linear-gradient(180deg,#cfe8ff 0%,#f3ecff 70%)}' +
        '.ub-nube{position:absolute;font-size:34px;opacity:.9;animation:ub-nube 12s linear infinite}' +
        '.ub-suelo{position:absolute;left:0;right:0;bottom:0;height:62px;background:#8d7cc9}' +
        '.ub-via{position:absolute;left:0;right:0;bottom:26px;height:6px;background:repeating-linear-gradient(90deg,#fff 0 26px,transparent 26px 52px);animation:ub-via .45s linear infinite}' +
        '.ub-casa{position:absolute;right:5%;bottom:58px;font-size:60px;line-height:1}' +
        '.ub-paquete{position:absolute;right:calc(5% + 72px);bottom:62px;font-size:40px;line-height:1;animation:ub-paq .55s 2.75s both}' +
        '.ub-camion{--fin:calc(100% - 270px);position:absolute;bottom:50px;left:-150px;width:130px;animation:ub-conduce 2.7s cubic-bezier(.35,.6,.35,1) forwards}' +
        '.ub-camion svg{display:block;width:100%;height:auto;animation:ub-bote .35s ease-in-out infinite alternate}' +
        '.ub-rueda{transform-box:fill-box;transform-origin:center;animation:ub-gira .5s linear infinite}' +
        '@media (max-width:640px){.ub-camion{--fin:calc(100% - 215px);width:100px}.ub-casa{font-size:48px}.ub-paquete{right:calc(5% + 58px);font-size:32px}}' +
        /* final */
        '.ub-dorado{margin:12px auto 0;max-width:460px;padding:10px 14px;border-radius:14px;font-weight:800;font-size:14px;background:linear-gradient(90deg,#fff3bf,#ffe066);color:#6b4a00;border:2px solid #ffd43b}' +
        '.ub-dorado.ub-nodorado{background:#faf8ff;color:#6b3ce0;border-color:#e4dbfb}' +
        '@keyframes ub-gira{to{transform:rotate(360deg)}}' +
        '@keyframes ub-brillo{0%,100%{filter:brightness(1);box-shadow:0 0 0 3px #ffd43b,0 0 18px 5px rgba(255,196,0,.6)}50%{filter:brightness(1.25) saturate(1.2);box-shadow:0 0 0 4px #fff3a8,0 0 34px 12px rgba(255,210,40,.95)}}' +
        '@keyframes ub-destello{0%{opacity:0}20%{opacity:1}100%{opacity:0}}' +
        '@keyframes ub-conduce{from{left:-150px}to{left:var(--fin)}}' +
        '@keyframes ub-bote{from{transform:translateY(0)}to{transform:translateY(-3px)}}' +
        '@keyframes ub-via{to{background-position-x:-52px}}' +
        '@keyframes ub-nube{from{transform:translateX(0)}to{transform:translateX(-130vw)}}' +
        '@keyframes ub-paq{0%{opacity:0;transform:translateY(-40px) scale(.4)}60%{opacity:1;transform:translateY(6px) scale(1.15)}100%{opacity:1;transform:none}}' +
        '@keyframes ub-llena{from{width:0}to{width:100%}}' +
        '@media (prefers-reduced-motion:reduce){.ub-camion{animation-duration:.01s}.ub-camion svg,.ub-rueda,.ub-via,.ub-nube,.ub-item.raro::before,.ub-item.raro .ub-ficha{animation:none}}' +
        '@keyframes ub-fade{from{opacity:0}to{opacity:1}}' +
        '@keyframes ub-pop{from{opacity:0;transform:translateY(18px) scale(.95)}to{opacity:1;transform:none}}' +
        '@keyframes ub-flota{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}' +
        '@keyframes ub-chispa{0%,100%{transform:scale(.8) rotate(0);opacity:.7}50%{transform:scale(1.2) rotate(20deg);opacity:1}}' +
        '.ub-escena{--l:170px;--h:85px;--it:84px}' +
        '@media (max-width:640px){.ub-escena{--l:128px;--h:64px;--it:66px}.ub-card{padding:16px 14px}.ub-titulo{font-size:20px}.ub-prog{min-width:70px}.ub-nombre{font-size:10.5px}}' +
        '@media (prefers-reduced-motion:reduce){.ub-ficha{animation:none}.ub-tapa{transition-duration:.01s}}';

    function estilos() {
        if (document.getElementById('ub-estilos')) return;
        var s = document.createElement('style');
        s.id = 'ub-estilos';
        s.textContent = CSS;
        document.head.appendChild(s);
    }
    function el(tag, cls, txt) {
        var e = document.createElement(tag);
        if (cls) e.className = cls;
        if (txt != null) e.textContent = txt;
        return e;
    }

    /* ---------- 3. FUNCIÓN PRINCIPAL ---------- */
    window.abrirUnboxing = function (cfg) {
        cfg = cfg || {};
        var cajas = (cfg.cajas && cfg.cajas.length) ? cfg.cajas : [{ categoria: '', version: 'Estándar', cantidad: 1 }];
        var actual = 0;
        var cerrarEscena = null;
        var doradosPedido = 0;
        estilos();

        var fondo = el('div', 'ub-fondo');
        var card = el('div', 'ub-card');
        fondo.appendChild(card);
        document.body.appendChild(fondo);
        document.body.style.overflow = 'hidden';

        function mostrarCaja() {
            if (cerrarEscena) cerrarEscena();
            card.innerHTML = '';
            var caja = cajas[actual];
            var datos = datosDe(caja);
            var abierta = false, descubiertos = {}, anunciado = false, total;
            var rareza = tocaRaro(cfg), lista = datos.items.slice();
            if (rareza) {
                var rr = RAROS[Math.floor(Math.random() * RAROS.length)];
                lista.splice(Math.floor(Math.random() * (lista.length + 1)), 0, { e: rr.e, n: rr.n, d: rr.d, raro: true });
            }
            total = lista.length;
            var sacudida = 0, L = [], geo, rItem = 40, ultimoSac = 0;
            var rx = -24, ry = 32, vx = 0, vy = 0, arrastrando = false, t0 = performance.now(), raf = 0, vivo = true;
            var itemsEls = [];

            /* cabecera */
            var top = el('div', 'ub-top');
            var izq = el('div');
            izq.appendChild(el('h2', 'ub-titulo', 'Tu caja: ' + caja.categoria + (datos.premium ? ' · Premium ⭐' : '')));
            izq.appendChild(el('p', 'ub-sub', 'Arrastra la caja para girarla y tócala para abrirla 🎁 · ✨ ¡Puede traer un objeto dorado!' + ((caja.cantidad || 1) > 1 ? '  (pediste ' + caja.cantidad + ' cajas iguales)' : '')));
            top.appendChild(izq);
            if (cajas.length > 1) {
                var pasos = el('div', 'ub-pasos');
                cajas.forEach(function (_, i) { pasos.appendChild(el('span', 'ub-paso' + (i === actual ? ' act' : (i < actual ? ' hecho' : '')))); });
                top.appendChild(pasos);
            }
            card.appendChild(top);

            /* escena 3D */
            var escena = el('div', 'ub-escena');
            var c = datos.colores;
            var sombra = el('div', 'ub-sombra');
            var persp = el('div', 'ub-persp');
            var cajaEl = el('div', 'ub-caja');
            cajaEl.style.setProperty('--c1', c[0]); cajaEl.style.setProperty('--c2', c[1]); cajaEl.style.setProperty('--c3', c[2]);
            [['ub-f', '?'], ['ub-b', '?'], ['ub-d', '?'], ['ub-i', '?'], ['ub-fondo-c', ''],
            ['ub-if', ''], ['ub-ib', ''], ['ub-id', ''], ['ub-ii', ''], ['ub-piso', '']].forEach(function (p) {
                var f = el('div', 'ub-cara ' + p[0]);
                if (p[1]) f.appendChild(el('span', '', p[1]));
                cajaEl.appendChild(f);
            });
            var bis = el('div', 'ub-bisagra');
            var tapa = el('div', 'ub-tapa');
            tapa.appendChild(el('span', 'ub-sim', '?'));
            bis.appendChild(tapa);
            cajaEl.appendChild(bis);
            persp.appendChild(cajaEl);
            escena.appendChild(sombra);
            escena.appendChild(persp);
            var ayuda = el('div', 'ub-ayuda', '👆 Arrastra para girar · toca la caja para abrirla');
            escena.appendChild(ayuda);
            card.appendChild(escena);

            /* panel */
            var panel = el('div', 'ub-panel');
            var pEmoji = el('div', 'ub-panel-emoji', '🎁');
            var pTxt = el('div', 'ub-panel-txt');
            var pTit = el('b', '', '¿Qué habrá dentro?');
            var pDes = el('span', '', 'Abre la caja para descubrirlo.');
            pTxt.appendChild(pTit); pTxt.appendChild(pDes);
            var prog = el('div', 'ub-prog');
            var progTxt = el('div', '', '0 / ' + total + ' descubiertos');
            var barra = el('div', 'ub-barra'); var barraI = el('i'); barra.appendChild(barraI);
            prog.appendChild(progTxt); prog.appendChild(barra);
            panel.appendChild(pEmoji); panel.appendChild(pTxt); panel.appendChild(prog);
            card.appendChild(panel);

            /* botones */
            var botones = el('div', 'ub-botones');
            var bAbrir = el('button', 'ub-btn', 'Abrir la caja 🎁'); bAbrir.type = 'button';
            var bSacudir = el('button', 'ub-btn sec', 'Sacudir 📳'); bSacudir.type = 'button';
            var bGuardar = el('button', 'ub-btn sec', '↩ Guardar todo y cerrar'); bGuardar.type = 'button'; bGuardar.hidden = true;
            var ultima = actual === cajas.length - 1;
            var bSig = el('button', 'ub-btn', ultima ? 'Ver resumen del pedido →' : 'Siguiente caja →'); bSig.type = 'button'; bSig.hidden = true;
            botones.appendChild(bAbrir); botones.appendChild(bSacudir); botones.appendChild(bGuardar); botones.appendChild(bSig);
            card.appendChild(botones);

            /* ---- geometría ---- */
            function medidas() {
                var W = escena.clientWidth, H = escena.clientHeight;
                var cy = H * 0.5;
                persp.style.top = cy + 'px';
                sombra.style.top = (cy + parseFloat(getComputedStyle(escena).getPropertyValue('--l')) * 0.62) + 'px';
                return { W: W, H: H, cx: W / 2, cy: cy };
            }
            function pintaCaja() { cajaEl.style.transform = 'rotateX(' + rx + 'deg) rotateY(' + ry + 'deg)'; }
            function recalcula() {
                geo = medidas();
                rItem = (parseFloat(getComputedStyle(escena).getPropertyValue('--it')) || 80) / 2;
            }
            pintaCaja(); recalcula();

            /* giro suave + inercia */
            function bucle(t) {
                if (!vivo) return;
                if (!arrastrando) {
                    ry += vy; rx += vx; vy *= 0.94; vx *= 0.94;
                    rx = Math.max(-80, Math.min(-5, rx));
                    if (!abierta && Math.abs(vy) < 0.05) ry += Math.sin((t - t0) / 900) * 0.18;
                }
                pintaCaja();
                if (sacudida > 0) {
                    persp.style.transform = 'translateX(' + (Math.sin(t / 22) * sacudida * 0.7) + 'px) rotate(' + (Math.sin(t / 30) * sacudida * 0.25) + 'deg)';
                    sacudida--;
                    if (sacudida <= 0) persp.style.transform = '';
                }
                if (abierta) fisica();
                raf = requestAnimationFrame(bucle);
            }
            raf = requestAnimationFrame(bucle);

            /* ---- objetos ---- */
            var m = medidas();
            lista.forEach(function (it, i) {
                var d = el('div', 'ub-item' + (it.raro ? ' raro' : ''));
                d.tabIndex = 0;
                d.setAttribute('role', 'button');
                d.setAttribute('aria-label', it.n + ': ' + it.d);
                d.style.left = m.cx + 'px'; d.style.top = (m.cy - 20) + 'px';
                d.style.setProperty('--dl', (i * 0.35) + 's');
                var f = el('div', 'ub-ficha', it.e);
                d.appendChild(f);
                d.appendChild(el('span', 'ub-nombre', it.n));
                d._it = it; d._i = i;
                d._p = { x: 0, y: 0, vx: 0, vy: 0, fis: false };
                L.push(d._p);
                escena.appendChild(d);
                itemsEls.push(d);
                activarArrastre(d);
            });

            function fisica() {
                pasoFisica(L, geo.W, geo.H, rItem);
                itemsEls.forEach(function (d) {
                    var p = d._p;
                    if (!p.fis) return;
                    d.style.left = p.x + 'px'; d.style.top = p.y + 'px';
                    d.style.setProperty('--rot', Math.max(-22, Math.min(22, p.vx * 2)) + 'deg');
                });
            }

            function sacudir() {
                sacudida = 26;
                if (!abierta) {
                    var frases = ['¡Suena algo ahí dentro! 👂', '¡Hay cosas moviéndose! 🤔', 'Shhh… ¿qué será? 🎁', '¡Algo rebota adentro! 📦'];
                    pEmoji.textContent = '📳'; pTit.textContent = frases[Math.floor(Math.random() * frases.length)];
                    pDes.textContent = 'Ábrela para descubrirlo.';
                    return;
                }
                itemsEls.forEach(function (d) {
                    var p = d._p;
                    if (!p.fis) { p.x = parseFloat(d.style.left) || geo.cx; p.y = parseFloat(d.style.top) || geo.cy; }
                    p.fis = true;
                    d.classList.remove('arrastrando');
                    d.classList.add('fisica');
                    p.vx = (Math.random() - 0.5) * 26;
                    p.vy = -(10 + Math.random() * 14);
                });
                pEmoji.textContent = '📳'; pTit.textContent = '¡Sacudida!';
                pDes.textContent = 'Mira cómo rebotan. ¡Puedes lanzar los objetos con el dedo!';
            }

            function posicionFinal(i, n) {
                var mm = medidas();
                var rxr = Math.min(mm.W * 0.40, 330), ryr = Math.min(mm.H * 0.33, 150);
                var ang = (-90 + i * (360 / n) + (n % 2 ? 0 : 360 / n / 2)) * Math.PI / 180;
                return { x: mm.cx + Math.cos(ang) * rxr, y: mm.cy + 6 + Math.sin(ang) * ryr };
            }

            function seleccionar(d) {
                itemsEls.forEach(function (x) { x.classList.remove('sel'); });
                d.classList.add('sel');
                pEmoji.textContent = d._it.e; pTit.textContent = d._it.n; pDes.textContent = d._it.d;
                if (!descubiertos[d._i]) {
                    descubiertos[d._i] = true;
                    d.classList.add('visto');
                    if (d._it.raro) confeti(70, true);
                    var n = Object.keys(descubiertos).length;
                    progTxt.textContent = n + ' / ' + total + ' descubiertos';
                    barraI.style.width = (n / total * 100) + '%';
                    if (n === total) {
                        pEmoji.textContent = '🎉'; pTit.textContent = '¡Descubriste todo lo que trae tu caja!';
                        pDes.textContent = 'Eres un experto del unboxing. Puedes seguir moviendo los objetos.';
                        confeti();
                    }
                }
                try { d.firstChild.animate([{ transform: 'rotate(0) scale(1)' }, { transform: 'rotate(-12deg) scale(1.18)' }, { transform: 'rotate(10deg) scale(1.18)' }, { transform: 'rotate(0) scale(1)' }], { duration: 450, easing: 'ease-out' }); } catch (e) { }
            }

            function activarArrastre(d) {
                var sx, sy, ox, oy, muestras = [];
                d.addEventListener('pointerdown', function (e) {
                    if (!abierta) return;
                    e.stopPropagation(); e.preventDefault();
                    try { d.setPointerCapture(e.pointerId); } catch (x) { }
                    sx = e.clientX; sy = e.clientY;
                    ox = d._p.fis ? d._p.x : parseFloat(d.style.left);
                    oy = d._p.fis ? d._p.y : parseFloat(d.style.top);
                    d._p.fis = false; d._p.vx = 0; d._p.vy = 0;
                    d.classList.remove('fisica');
                    d.style.transitionDelay = '0ms';
                    d.classList.add('arrastrando');
                    muestras = [{ x: e.clientX, y: e.clientY, t: performance.now() }];
                    itemsEls.forEach(function (x) { x.style.zIndex = x === d ? 50 : 10; });
                });
                d.addEventListener('pointermove', function (e) {
                    if (!d.classList.contains('arrastrando')) return;
                    var dx = e.clientX - sx, dy = e.clientY - sy;
                    var nx = Math.max(rItem + 4, Math.min(geo.W - rItem - 4, ox + dx));
                    var ny = Math.max(rItem + 6, Math.min(geo.H - rItem - 30, oy + dy));
                    d.style.left = nx + 'px'; d.style.top = ny + 'px';
                    d.style.setProperty('--rot', Math.max(-18, Math.min(18, e.movementX * 1.6)) + 'deg');
                    muestras.push({ x: e.clientX, y: e.clientY, t: performance.now() });
                    if (muestras.length > 6) muestras.shift();
                });
                function soltar() {
                    if (!d.classList.contains('arrastrando')) return;
                    d.classList.remove('arrastrando');
                    d.style.zIndex = 20;
                    var p = d._p, vx = 0, vy = 0, n = muestras.length;
                    if (n > 1) {
                        var m0 = muestras[0], m1 = muestras[n - 1], dt = Math.max(16, m1.t - m0.t);
                        if (performance.now() - m1.t < 90) {        /* si el dedo se detuvo antes de soltar, solo cae */
                            vx = (m1.x - m0.x) / dt * 16 * 1.2;
                            vy = (m1.y - m0.y) / dt * 16 * 1.2;
                        }
                    }
                    p.x = parseFloat(d.style.left); p.y = parseFloat(d.style.top);
                    p.vx = vx; p.vy = vy; p.fis = true;
                    d.classList.add('fisica');
                    seleccionar(d);
                }
                d.addEventListener('pointerup', soltar);
                d.addEventListener('pointercancel', soltar);
                d.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); if (abierta) seleccionar(d); }
                });
            }

            /* ---- abrir / cerrar ---- */
            function abrir() {
                if (abierta) return;
                abierta = true;
                ayuda.style.opacity = '0';
                tapa.classList.add('abierta');
                vx = 0; vy = 0;
                var objetivoRx = -42;
                (function inclinar() { if (!vivo) return; rx += (objetivoRx - rx) * 0.08; if (Math.abs(objetivoRx - rx) > 0.5) requestAnimationFrame(inclinar); })();
                bAbrir.hidden = true; bGuardar.hidden = false; bSig.hidden = false;
                pEmoji.textContent = '👀'; pTit.textContent = '¡Tu caja se abrió!'; pDes.textContent = 'Toca, arrastra o lanza cada objeto. ¡También puedes sacudir la caja!';
                var n = itemsEls.length;
                setTimeout(function () {
                    itemsEls.forEach(function (d, i) {
                        var p = posicionFinal(i, n);
                        d.style.transitionDelay = (i * 90) + 'ms';
                        d.classList.add('visible');
                        d.style.left = p.x + 'px'; d.style.top = p.y + 'px';
                        setTimeout(function () { d.style.transitionDelay = '0ms'; }, 1400 + i * 90);
                    });
                }, 350);
                setTimeout(function () { confeti(18); }, 450);
                if (rareza && !anunciado) {
                    anunciado = true; doradosPedido++; sumarDorado();
                    setTimeout(function () {
                        if (!vivo || !abierta) return;
                        escena.classList.add('ub-dest');
                        setTimeout(function () { escena.classList.remove('ub-dest'); }, 1000);
                        confeti(90, true);
                        pEmoji.textContent = '🌟'; pTit.textContent = '¡¡Salió un objeto DORADO!!';
                        pDes.textContent = 'Es rarísimo. Búscalo: brilla distinto a los demás ✨';
                    }, 1500);
                }
            }
            function guardar() {
                if (!abierta) return;
                abierta = false;
                var mm = medidas();
                itemsEls.forEach(function (d, i) {
                    d.classList.remove('sel');
                    d._p.fis = false;
                    d.classList.remove('fisica');
                    d.style.setProperty('--rot', '0deg');
                    d.style.transitionDelay = (i * 50) + 'ms';
                    d.classList.remove('visible');
                    d.style.left = mm.cx + 'px'; d.style.top = (mm.cy - 20) + 'px';
                });
                setTimeout(function () { tapa.classList.remove('abierta'); }, 500 + itemsEls.length * 50);
                bAbrir.hidden = false; bGuardar.hidden = true; bSig.hidden = true;
                ayuda.style.opacity = '1';
                pEmoji.textContent = '🎁'; pTit.textContent = '¿Qué habrá dentro?'; pDes.textContent = 'Vuelve a abrir la caja para sacar los objetos.';
            }
            bAbrir.addEventListener('click', abrir);
            bGuardar.addEventListener('click', guardar);
            bSacudir.addEventListener('click', sacudir);
            function movimiento(e) {      /* sacudir el celular = sacudir la caja (Android) */
                var g = e.accelerationIncludingGravity;
                if (!g) return;
                var f = Math.abs(g.x || 0) + Math.abs(g.y || 0) + Math.abs(g.z || 0);
                if (f > 38 && performance.now() - ultimoSac > 900) { ultimoSac = performance.now(); sacudir(); }
            }
            window.addEventListener('devicemotion', movimiento);
            bSig.addEventListener('click', function () {
                if (ultima) finalizar(); else { actual++; mostrarCaja(); }
            });

            /* ---- girar la caja con el dedo / mouse ---- */
            var px, py, mov;
            escena.addEventListener('pointerdown', function (e) {
                if (e.target.closest && e.target.closest('.ub-item')) return;
                arrastrando = true; mov = 0; px = e.clientX; py = e.clientY;
                escena.classList.add('arrastrando');
                try { escena.setPointerCapture(e.pointerId); } catch (x) { }
            });
            escena.addEventListener('pointermove', function (e) {
                if (!arrastrando) return;
                var dx = e.clientX - px, dy = e.clientY - py;
                px = e.clientX; py = e.clientY; mov += Math.abs(dx) + Math.abs(dy);
                ry += dx * 0.6; rx = Math.max(-80, Math.min(-5, rx - dy * 0.4));
                vy = dx * 0.25; vx = -dy * 0.12;
            });
            function finGiro(e) {
                if (!arrastrando) return;
                arrastrando = false; escena.classList.remove('arrastrando');
                if (mov < 8 && !abierta) abrir();
            }
            escena.addEventListener('pointerup', finGiro);
            escena.addEventListener('pointercancel', function () { arrastrando = false; escena.classList.remove('arrastrando'); });
            window.addEventListener('resize', recalcula);

            cerrarEscena = function () {
                vivo = false; cancelAnimationFrame(raf);
                window.removeEventListener('resize', recalcula);
                window.removeEventListener('devicemotion', movimiento);
            };
            setTimeout(function () { bAbrir.focus(); }, 50);
        }

        /* ---- pantalla "tu caja viene en camino" (3.7 s) ---- */
        function envio(alTerminar) {
            var terminado = false, tiempos = [];
            card.innerHTML = '';
            var w = el('div', 'ub-envio');
            w.appendChild(el('h2', 'ub-titulo', 'Tu caja viene en camino'));
            var sub = el('p', 'ub-sub', 'Estamos preparando tu caja sorpresa… 📦');
            w.appendChild(sub);

            var ruta = el('div', 'ub-ruta');
            [{ l: '70%', t: '14px', s: '12s', dl: '-3s' }, { l: '25%', t: '48px', s: '16s', dl: '-9s' }].forEach(function (n) {
                var c = el('span', 'ub-nube', '☁️');
                c.style.left = n.l; c.style.top = n.t; c.style.animationDuration = n.s; c.style.animationDelay = n.dl;
                ruta.appendChild(c);
            });
            ruta.appendChild(el('div', 'ub-suelo'));
            ruta.appendChild(el('div', 'ub-via'));
            ruta.appendChild(el('div', 'ub-casa', '🏠'));
            ruta.appendChild(el('div', 'ub-paquete', '📦'));
            var cam = el('div', 'ub-camion');
            cam.innerHTML = CAMION_SVG;
            ruta.appendChild(cam);
            w.appendChild(ruta);

            var barra = el('div', 'ub-barra');
            barra.style.maxWidth = '420px'; barra.style.margin = '16px auto 0';
            var bi = el('i'); bi.style.animation = 'ub-llena 3.6s linear forwards';
            barra.appendChild(bi);
            w.appendChild(barra);

            var salto = el('button', 'ub-btn sec', 'Saltar ▸'); salto.type = 'button';
            salto.style.flex = 'none'; salto.style.minWidth = '0'; salto.style.marginTop = '14px';
            salto.style.padding = '8px 18px'; salto.style.fontSize = '13px';
            w.appendChild(salto);
            card.appendChild(w);

            function listo() {
                if (terminado) return;
                terminado = true;
                tiempos.forEach(clearTimeout);
                alTerminar();
            }
            tiempos.push(setTimeout(function () { sub.textContent = '¡Tu caja ya va en camino! 🚚'; }, 700));
            tiempos.push(setTimeout(function () { sub.textContent = '¡Llegó! Prepárate para abrirla… 📦'; confeti(30); }, 2900));
            tiempos.push(setTimeout(listo, 3700));
            salto.addEventListener('click', listo);
            setTimeout(function () { salto.focus(); }, 50);
        }

        /* ---- confeti ---- */
        function confeti(cantidad, dorado) {
            var colores = dorado ? ['#ffd43b', '#ffec99', '#fab005', '#fff3bf', '#e8a800']
                : ['#ff6b6b', '#ffd43b', '#69db7c', '#4dabf7', '#b197fc', '#ff8fa3'];
            var esc = fondo.querySelector('.ub-escena, .ub-ruta');
            if (!esc || !esc.animate) return;
            var r = esc.getBoundingClientRect();
            for (var i = 0; i < (cantidad || 70); i++) {
                var p = el('span', 'ub-confeti');
                p.style.background = colores[i % colores.length];
                p.style.left = (r.left + r.width / 2) + 'px';
                p.style.top = (r.top + r.height * 0.45) + 'px';
                document.body.appendChild(p);
                var ang = Math.random() * Math.PI * 2, dist = 120 + Math.random() * 260;
                var dx = Math.cos(ang) * dist, dy = Math.sin(ang) * dist - 80;
                var a = p.animate([
                    { transform: 'translate(0,0) rotate(0deg)', opacity: 1 },
                    { transform: 'translate(' + dx + 'px,' + dy + 'px) rotate(' + (Math.random() * 720 - 360) + 'deg)', opacity: 1, offset: 0.6 },
                    { transform: 'translate(' + (dx * 1.1) + 'px,' + (dy + 220) + 'px) rotate(' + (Math.random() * 900) + 'deg)', opacity: 0 }
                ], { duration: 1400 + Math.random() * 900, easing: 'cubic-bezier(.2,.8,.3,1)' });
                a.onfinish = (function (n) { return function () { if (n.parentNode) n.parentNode.removeChild(n); }; })(p);
            }
        }

        /* ---- pantalla final con el resumen del pedido ---- */
        function finalizar() {
            if (cerrarEscena) cerrarEscena();
            card.innerHTML = '';
            var f = el('div', 'ub-final');
            f.appendChild(el('div', 'ub-big', '🎉'));
            f.appendChild(el('h2', '', '¡Pedido realizado!'));
            f.appendChild(el('p', 'ub-sub', 'Gracias por probar Cubos de Misterio.'));
            if (doradosPedido > 0) {
                f.appendChild(el('div', 'ub-dorado', '🌟 ¡Encontraste ' + doradosPedido + (doradosPedido === 1 ? ' objeto dorado' : ' objetos dorados') + ' en este pedido!'));
            } else {
                f.appendChild(el('div', 'ub-dorado ub-nodorado', '✨ Esta vez no salió el objeto dorado… ¡quizá en tu próxima caja!'));
            }
            var coleccion = leerDorados();
            if (coleccion > 0) f.appendChild(el('p', 'ub-sub', 'Tu colección: ' + coleccion + (coleccion === 1 ? ' objeto dorado' : ' objetos dorados') + ' 🏅'));
            if (cfg.resumen) f.appendChild(el('pre', '', cfg.resumen));
            var b = el('button', 'ub-btn', cfg.textoBoton || 'Seguir explorando'); b.type = 'button';
            b.style.marginTop = '20px'; b.style.maxWidth = '320px';
            b.addEventListener('click', function () { window.location.href = cfg.destino || 'categorias.html'; });
            f.appendChild(b);
            card.appendChild(f);
            confeti(90);
        }

        if (cfg.sinEnvio) mostrarCaja(); else envio(mostrarCaja);
    };
})();
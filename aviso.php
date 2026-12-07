<?php

function aviso($tipo, $titulo, $mensaje = '', $destino = '', $boton = 'Continuar', $auto = 0, $detalle = '', $extraJs = '') {
    $cfg = json_encode([
        'tipo' => $tipo, 'titulo' => $titulo, 'mensaje' => $mensaje, 'detalle' => $detalle,
        'boton' => $boton, 'auto' => (int)$auto, 'destino' => $destino
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    if (!headers_sent()) header('Content-Type: text/html; charset=utf-8');
    $js = <<<'JS'

(function () {
    if (window.avisoPro) return;

    var ICONOS = {
        exito: { color: '#22a06b', fondo: '#e4f6ee', svg: '<path d="M5 12.5l4.5 4.5L19 7.5" />' },
        error: { color: '#e5484d', fondo: '#fdeaea', svg: '<path d="M7 7l10 10M17 7L7 17" />' },
        aviso: { color: '#e08a00', fondo: '#fff3dc', svg: '<path d="M12 6.5v7M12 17.2v.3" />' },
        info:  { color: '#7b5df0', fondo: '#efeafe', svg: '<path d="M12 11v6M12 7.3v.3" />' }
    };

    var CSS = '' +
    '.avp-fondo{position:fixed;inset:0;z-index:99999;display:flex;align-items:center;justify-content:center;padding:16px;' +
      'background:rgba(42,40,47,.45);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);animation:avp-fade .2s ease-out}' +
    '.avp-caja{position:relative;overflow:hidden;width:100%;max-width:420px;background:#fff;border-radius:24px;padding:34px 28px 26px;' +
      'text-align:center;font-family:"Plus Jakarta Sans","Poppins",system-ui,-apple-system,"Segoe UI",sans-serif;' +
      'box-shadow:0 28px 70px rgba(123,93,240,.35),0 4px 14px rgba(0,0,0,.08);animation:avp-pop .28s cubic-bezier(.2,.9,.3,1.2)}' +
    '.avp-icono{width:68px;height:68px;margin:0 auto 18px;border-radius:50%;display:flex;align-items:center;justify-content:center;animation:avp-icono .45s .1s both cubic-bezier(.2,.9,.3,1.3)}' +
    '.avp-icono svg{width:34px;height:34px;fill:none;stroke-width:2.6;stroke-linecap:round;stroke-linejoin:round}' +
    '.avp-titulo{margin:0 0 8px;font-size:21px;font-weight:800;color:#2a282f;line-height:1.25}' +
    '.avp-texto{margin:0;font-size:14.5px;line-height:1.6;color:#6a6670;white-space:pre-line}' +
    '.avp-detalle{margin:12px 0 0;font-size:11.5px;color:#a09ca8;word-break:break-word}' +
    '.avp-boton{display:block;width:100%;margin-top:24px;padding:14px 18px;border:0;border-radius:14px;cursor:pointer;font:inherit;font-size:15px;font-weight:700;color:#fff;' +
      'background:linear-gradient(135deg,#a48cfb,#7b5df0);box-shadow:0 10px 22px rgba(123,93,240,.35);transition:transform .15s,box-shadow .15s}' +
    '.avp-boton:hover{transform:translateY(-1px);box-shadow:0 14px 26px rgba(123,93,240,.42)}' +
    '.avp-boton:focus-visible{outline:3px solid rgba(123,93,240,.4);outline-offset:3px}' +
    '.avp-barra{position:absolute;left:0;bottom:0;height:4px;width:100%;transform-origin:left;background:linear-gradient(90deg,#a48cfb,#7b5df0);animation:avp-barra linear forwards}' +
    '@keyframes avp-fade{from{opacity:0}to{opacity:1}}' +
    '@keyframes avp-pop{from{opacity:0;transform:translateY(14px) scale(.94)}to{opacity:1;transform:none}}' +
    '@keyframes avp-icono{from{transform:scale(.4);opacity:0}to{transform:scale(1);opacity:1}}' +
    '@keyframes avp-barra{from{transform:scaleX(1)}to{transform:scaleX(0)}}' +
    '@media (prefers-reduced-motion:reduce){.avp-fondo,.avp-caja,.avp-icono{animation:none}}';

    function estilos() {
        if (document.getElementById('avp-estilos')) return;
        var s = document.createElement('style');
        s.id = 'avp-estilos';
        s.textContent = CSS;
        document.head.appendChild(s);
    }

    function texto(el, valor) { el.textContent = valor == null ? '' : String(valor); return el; }

    window.avisoPro = function (o) {
        o = o || {};
        estilos();
        var tipo = ICONOS[o.tipo] ? o.tipo : 'info';
        var ic = ICONOS[tipo];
        var cerrado = false, timer = null, previo = document.activeElement;

        var fondo = document.createElement('div');
        fondo.className = 'avp-fondo';
        var caja = document.createElement('div');
        caja.className = 'avp-caja';
        caja.setAttribute('role', 'alertdialog');
        caja.setAttribute('aria-modal', 'true');
        caja.setAttribute('aria-labelledby', 'avp-t');

        var icono = document.createElement('div');
        icono.className = 'avp-icono';
        icono.style.background = ic.fondo;
        icono.innerHTML = '<svg viewBox="0 0 24 24" stroke="' + ic.color + '" aria-hidden="true">' + ic.svg + '</svg>';

        var t = texto(document.createElement('h2'), o.titulo || '');
        t.className = 'avp-titulo'; t.id = 'avp-t';
        caja.appendChild(icono); caja.appendChild(t);
        if (o.mensaje) caja.appendChild(texto(Object.assign(document.createElement('p'), { className: 'avp-texto' }), o.mensaje));
        if (o.detalle) caja.appendChild(texto(Object.assign(document.createElement('p'), { className: 'avp-detalle' }), o.detalle));

        var b = texto(document.createElement('button'), o.boton || 'Aceptar');
        b.type = 'button'; b.className = 'avp-boton';
        caja.appendChild(b);

        if (o.auto > 0) {
            var barra = document.createElement('div');
            barra.className = 'avp-barra';
            barra.style.animationDuration = o.auto + 'ms';
            caja.appendChild(barra);
        }
        fondo.appendChild(caja);
        document.body.appendChild(fondo);
        b.focus();

        function cerrar() {
            if (cerrado) return;
            cerrado = true;
            clearTimeout(timer);
            document.removeEventListener('keydown', tecla, true);
            if (fondo.parentNode) fondo.parentNode.removeChild(fondo);
            try { if (previo && previo.focus) previo.focus(); } catch (e) {}
            if (typeof o.alCerrar === 'function') o.alCerrar();
        }
        function tecla(e) {
            if (e.key === 'Escape') { e.preventDefault(); cerrar(); }
            else if (e.key === 'Tab') { e.preventDefault(); b.focus(); }
        }
        document.addEventListener('keydown', tecla, true);
        b.addEventListener('click', cerrar);
        fondo.addEventListener('click', function (e) { if (e.target === fondo) cerrar(); });
        if (o.auto > 0) timer = setTimeout(cerrar, o.auto);
        return { cerrar: cerrar };
    };
})();
JS;
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Cubos de Misterio</title>'
       . '<style>html,body{height:100%;margin:0}body{background:linear-gradient(135deg,#fff3c4 0%,#fcd3e6 50%,#e3cbf9 100%)}.avp-fondo{background:rgba(147,123,249,.16)!important}</style>'
       . '</head><body><script>' . $js . '</script><script>'
       . 'try{' . $extraJs . '}catch(e){}'
       . 'var c=' . $cfg . ';'
       . 'avisoPro({tipo:c.tipo,titulo:c.titulo,mensaje:c.mensaje,detalle:c.detalle,boton:c.boton,auto:c.auto,'
       . 'alCerrar:function(){if(c.destino){location.href=c.destino;}else{history.back();}}});'
       . '</script></body></html>';
    exit;
}
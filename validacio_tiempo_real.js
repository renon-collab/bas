
(function () {
    const reglas = [
        { sel: '#nombre, #nombreCliente', fn: v => {
            if (!v) return 'Escribe tu nombre.';
            if (/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/.test(v)) return 'Este recuadro solo acepta letras (sin números ni símbolos).';
            return ''; } },
        { sel: '#apellidos', fn: v => {
            if (!v) return 'Escribe tus apellidos.';
            if (/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/.test(v)) return 'Este recuadro solo acepta letras (sin números ni símbolos).';
            return ''; } },
        { sel: '#correo, #correoCliente, #correoLogin', fn: v => {
            if (!v) return 'Escribe tu correo.';
            if (!v.includes('@')) return 'Falta el símbolo @ (ej. ana@ejemplo.com).';
            const dom = v.split('@')[1] || '';
            if (!dom) return 'Falta el dominio después del @ (ej. ejemplo.com).';
            if (!dom.includes('.')) return 'Falta el punto en el dominio (ej. ejemplo.com).';
            if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{3}$/.test(v)) return 'Después del punto deben ir exactamente 3 letras (com, net, org...).';
            return ''; } },
        { sel: '#password, #passwordLogin', contador: 6, fn: v => {
            if (!v) return 'Escribe tu contraseña.';
            if (v.length < 6) return 'La contraseña debe tener mínimo 6 caracteres (llevas ' + v.length + ').';
            return ''; } },
        { sel: '#telefonoCliente', fn: v => {
            if (!v) return 'Escribe tu teléfono.';
            if (/\D/.test(v)) return 'Este recuadro solo acepta números.';
            if (v.length !== 10) return 'El teléfono debe tener exactamente 10 dígitos (llevas ' + v.length + ').';
            return ''; } },
        { sel: '#direccionCliente', fn: v => {
            if (!v) return 'Escribe tu dirección.';
            if (/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑ\s.,#-]/.test(v)) return 'Solo se permiten letras, números y . , # -';
            return ''; } },
        { sel: '#numTarjeta', fn: v => {
            if (!v) return 'Escribe el número de tarjeta.';
            if (/\D/.test(v)) return 'Este recuadro solo acepta números (sin letras ni espacios).';
            if (v.length !== 12) return 'El número de tarjeta debe tener exactamente 12 dígitos (llevas ' + v.length + ').';
            return ''; } },
        { sel: 'input[name="fecha_exp"]', fn: v => {
            if (!v) return 'Escribe la fecha de expiración.';
            if (/[^0-9\/]/.test(v)) return 'Solo se aceptan números y la diagonal /.';
            if (!/^(0[1-9]|1[0-2])\/\d{2}$/.test(v)) return 'Usa el formato MM/AA (ejemplo: 12/27).';
            return ''; } },
        { sel: 'input[name="cvv"]', fn: v => {
            if (!v) return 'Escribe el código CVV.';
            if (/\D/.test(v)) return 'Este recuadro solo acepta números.';
            if (v.length !== 3) return 'El CVV debe tener exactamente 3 dígitos (llevas ' + v.length + ').';
            return ''; } }
    ];
 
    function mensajeDe(input) {
        let m = input.parentNode.querySelector('.msg-tiempo-real');
        if (!m) {
            m = document.createElement('div');
            m.className = 'msg-tiempo-real';
            m.style.cssText = 'font-size:12px;font-weight:600;margin-top:4px;min-height:16px;';
            input.insertAdjacentElement('afterend', m);
        }
        return m;
    }
 
    function revisar(input, regla) {
        const valor = input.value;
        const m = mensajeDe(input);
        const error = regla.fn(regla.sinTrim ? valor : valor.trim());
        if (error) {
            m.textContent = '⚠️ ' + error;
            m.style.color = '#d32f2f';
            input.style.borderColor = '#d32f2f';
        } else {
            m.textContent = '✅ Correcto';
            m.style.color = '#1b7a3d';
            input.style.borderColor = '#2e9e55';
        }
    }
 
    // Delegación de eventos: funciona sin importar cuándo cargue el script
    function manejar(e) {
        const input = e.target;
        if (!input || input.tagName !== 'INPUT') return;
        for (const regla of reglas) {
            if (input.matches(regla.sel)) {
                if (e.type === 'blur' && input.value === '') return;
                revisar(input, regla);
                return;
            }
        }
    }
    document.addEventListener('input', manejar, true);
    document.addEventListener('blur', manejar, true);
    console.log('validacion_tiempo_real.js cargado');
})();
 
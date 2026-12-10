/*
 * Editor de fotografías compartido (fichas y landings). Requiere rma-imagenes.js.
 * Marcado: ver resources/views/marketing/_fotos_editor.blade.php
 *  - #fotos .foto: fotos guardadas (orden[], portada, quitar[])
 *  - #fotos-nuevas: input de fotos nuevas; #fotos-nuevas-vista: vista previa
 *  - input[type=file][data-rma-imagen]: otros archivos de imagen (p. ej. mapa) que también se preparan
 * Configuración en #fotos: data-usos (JSON índice → uso), data-respaldo (texto para las demás),
 * data-limite-envio (bytes por envío).
 */
(() => {
    const fotos = document.getElementById('fotos');
    if (!fotos) return;
    const { preparar, mb, LIMITE } = window.RmaImagenes;
    const USOS = JSON.parse(fotos.dataset.usos || '{}');
    const RESPALDO = fotos.dataset.respaldo || 'Respaldo';
    const LIMITE_ENVIO = Number(fotos.dataset.limiteEnvio) || 8 * 1024 * 1024;
    const vistaNuevas = document.getElementById('fotos-nuevas-vista');
    const errorFotos = document.getElementById('error-fotos');
    const avisoFotos = document.getElementById('aviso-fotos');
    const formulario = fotos.closest('form');
    // Botón principal (el que muestra el progreso) y todos los botones que envían el formulario
    const botones = [...formulario.querySelectorAll('button[type=submit]')];
    const botonGuardar = formulario.querySelector('button[type=submit][data-principal]') || botones[0];
    const bloquear = (si) => botones.forEach(b => { b.disabled = si; });

    // Etiqueta cada foto con su número y dónde se usará
    function etiquetar() {
        let n = 0;
        const pintar = (tarjeta, quitada) => {
            const et = tarjeta.querySelector('.etiqueta');
            if (quitada) {
                et.textContent = 'Se eliminará al guardar';
                et.className = 'etiqueta mb-1 rounded px-1 py-0.5 text-[10px] font-bold leading-tight bg-red-100 text-red-800';
                tarjeta.classList.add('opacity-50');
                tarjeta.classList.replace('border-[#CCB203]', 'border-stone-200');
                return;
            }
            const uso = USOS[n];
            et.textContent = '#' + (n + 1) + ' · ' + (uso || RESPALDO);
            et.className = 'etiqueta mb-1 rounded px-1 py-0.5 text-[10px] font-bold leading-tight ' +
                (uso ? 'bg-[#1C2020] text-[#CCB203]' : 'bg-stone-100 text-stone-500');
            tarjeta.classList.remove('opacity-50');
            tarjeta.classList.toggle('border-[#CCB203]', n === 0);
            tarjeta.classList.toggle('border-stone-200', n !== 0);
            const radio = tarjeta.querySelector('input[type=radio]');
            if (radio) radio.checked = n === 0;
            n++;
        };
        fotos.querySelectorAll('.foto').forEach(t => pintar(t, t.querySelector('input[name="quitar[]"]')?.checked));
        vistaNuevas.querySelectorAll('.foto').forEach(t => pintar(t, false));
    }

    fotos.addEventListener('click', (e) => {
        const boton = e.target.closest('[data-mover]');
        if (!boton) return;
        const tarjeta = boton.closest('.foto');
        if (boton.dataset.mover === '-1' && tarjeta.previousElementSibling) {
            tarjeta.parentNode.insertBefore(tarjeta, tarjeta.previousElementSibling);
        } else if (boton.dataset.mover === '1' && tarjeta.nextElementSibling) {
            tarjeta.parentNode.insertBefore(tarjeta.nextElementSibling, tarjeta);
        }
        etiquetar();
    });

    fotos.addEventListener('change', (e) => {
        if (e.target.name === 'portada') fotos.prepend(e.target.closest('.foto'));
        etiquetar();
    });

    // Mientras se convierten/reducen fotos no se debe enviar el formulario (se enviaría la foto original)
    const pendientes = new Set();
    async function prepararInput(input, alTerminar) {
        const trabajo = prepararInputAhora(input, alTerminar);
        pendientes.add(trabajo);
        try { await trabajo; } finally { pendientes.delete(trabajo); }
    }

    async function prepararInputAhora(input, alTerminar) {
        if (!input.files.length) { alTerminar([]); return; }
        bloquear(true);
        botonGuardar.dataset.texto ??= botonGuardar.textContent;
        botonGuardar.textContent = 'Preparando fotos…';
        const originales = [...input.files];
        const listos = [], fallidas = [];
        for (const [i, f] of originales.entries()) {
            try {
                listos.push(await preparar(f, {
                    alConvertir: () => { botonGuardar.textContent = 'Convirtiendo HEIC (' + (i + 1) + ' de ' + originales.length + ')…'; },
                }));
                botonGuardar.textContent = 'Preparando fotos…';
            } catch (error) {
                console.error('No se pudo preparar', f.name, error);
                fallidas.push(f.name);
            }
        }
        errorFotos.textContent = fallidas.length
            ? 'No se pudo leer: ' + fallidas.join(', ') + '. Esa(s) foto(s) no se subirán; conviértelas a JPG o intenta con otra copia del archivo.'
            : '';
        errorFotos.classList.toggle('hidden', !fallidas.length);
        const dt = new DataTransfer();
        listos.forEach(x => dt.items.add(x.final));
        input.files = dt.files;
        bloquear(false);
        botonGuardar.textContent = botonGuardar.dataset.texto;
        alTerminar(listos);
    }

    function revisarPeso() {
        const archivos = [...formulario.querySelectorAll('input[type=file]')].flatMap(i => [...i.files]);
        const total = archivos.reduce((s, f) => s + f.size, 0);
        const grandes = archivos.filter(f => f.size > LIMITE);
        let msg = '';
        if (grandes.length) msg = 'Hay ' + grandes.length + ' archivo(s) que pesan más de ' + mb(LIMITE) + ' y el servidor no los aceptará.';
        else if (total > LIMITE_ENVIO * 0.95) msg = 'Los archivos juntos pesan ' + mb(total) + ' y el servidor acepta ' + mb(LIMITE_ENVIO) + ' por envío. Guarda en partes (algunos ahora y otros después).';
        avisoFotos.textContent = msg;
        avisoFotos.classList.toggle('hidden', !msg);
        return !msg;
    }

    document.getElementById('fotos-nuevas').addEventListener('change', (e) => {
        prepararInput(e.target, (listos) => {
            vistaNuevas.querySelectorAll('img').forEach(img => URL.revokeObjectURL(img.src));
            vistaNuevas.replaceChildren();
            for (const { original, final, heic } of listos) {
                const t = document.createElement('div');
                t.className = 'foto rounded-lg border-2 border-dashed p-1.5 text-center border-stone-200';
                t.innerHTML = '<div class="etiqueta"></div><img class="w-full h-28 object-cover rounded"><p class="peso mt-1 text-[10px] text-stone-500"></p>';
                t.querySelector('img').src = URL.createObjectURL(final);
                t.querySelector('.peso').textContent = 'Nueva · ' + (heic ? 'HEIC → JPG · ' : '') + (final !== original ? mb(original.size) + ' → ' + mb(final.size) : mb(final.size));
                vistaNuevas.append(t);
            }
            etiquetar();
            revisarPeso();
        });
    });

    formulario.querySelectorAll('input[type=file][data-rma-imagen]').forEach(input => {
        input.addEventListener('change', () => prepararInput(input, () => revisarPeso()));
    });
    // Otros archivos (p. ej. PDF) también cuentan para el peso total del envío
    formulario.querySelectorAll('input[type=file]:not([data-rma-imagen]):not(#fotos-nuevas)').forEach(input => {
        input.addEventListener('change', () => revisarPeso());
    });

    formulario.addEventListener('submit', async (e) => {
        if (pendientes.size) {
            e.preventDefault();
            const elegido = e.submitter || botonGuardar;
            bloquear(true);
            botonGuardar.textContent = 'Terminando de preparar fotos…';
            await Promise.allSettled([...pendientes]);
            bloquear(false);
            botonGuardar.textContent = botonGuardar.dataset.texto || botonGuardar.textContent;
            formulario.requestSubmit(elegido);
            return;
        }
        if (!revisarPeso()) { e.preventDefault(); avisoFotos.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
    });

    // Arrastrar y soltar para reordenar fotos guardadas
    let arrastrada = null;
    fotos.querySelectorAll('.foto').forEach(t => t.setAttribute('draggable', 'true'));
    fotos.addEventListener('dragstart', (e) => {
        arrastrada = e.target.closest('.foto');
        arrastrada?.classList.add('opacity-40');
    });
    fotos.addEventListener('dragend', () => { arrastrada?.classList.remove('opacity-40'); arrastrada = null; etiquetar(); });
    fotos.addEventListener('dragover', (e) => {
        e.preventDefault();
        const destino = e.target.closest('.foto');
        if (!arrastrada || !destino || destino === arrastrada) return;
        const r = destino.getBoundingClientRect();
        const antes = (e.clientX - r.left) < r.width / 2;
        destino.parentNode.insertBefore(arrastrada, antes ? destino : destino.nextSibling);
        etiquetar();
    });

    etiquetar();
})();

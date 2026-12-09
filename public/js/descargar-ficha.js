/*
 * Descarga una ficha (Global o Técnica) directamente como PDF.
 * Cada hoja se convierte en imagen con el diseño exacto (html-to-image) y se coloca
 * en un PDF del tamaño de la hoja (jsPDF). Encima se vuelven a poner los enlaces
 * (WhatsApp, Google Maps, Fotos, Video, redes) para que el PDF siga siendo clicable.
 */
/** Copia el dibujo de cada <use href="#icono"> dentro de su <svg>, para que el ícono viaje con la hoja. */
function incrustarIconos(raiz) {
    raiz.querySelectorAll('svg use').forEach(uso => {
        const id = (uso.getAttribute('href') || uso.getAttribute('xlink:href') || '').replace(/^#/, '');
        const simbolo = id && document.getElementById(id);
        const svg = uso.closest('svg');
        if (!simbolo || !svg) return;
        if (!svg.getAttribute('viewBox') && simbolo.getAttribute('viewBox')) {
            svg.setAttribute('viewBox', simbolo.getAttribute('viewBox'));
        }
        const grupo = document.createElementNS('http://www.w3.org/2000/svg', 'g');
        simbolo.childNodes.forEach(n => grupo.appendChild(n.cloneNode(true)));
        uso.replaceWith(grupo);
    });
}

window.descargarFicha = async function ({ selector, ancho, alto, nombre, boton }) {
    const textoOriginal = boton ? boton.innerHTML : '';
    if (boton) {
        boton.setAttribute('aria-busy', 'true');
        boton.style.pointerEvents = 'none';
        boton.textContent = 'Generando PDF…';
    }
    document.body.classList.add('exportando');

    try {
        if (document.fonts) await document.fonts.ready;
        // Esperar a que todas las imágenes de la ficha terminen de cargar
        await Promise.all([...document.querySelectorAll(selector + ' img')].map(img =>
            img.complete ? null : new Promise(r => { img.onload = img.onerror = r; })));

        const { jsPDF } = window.jspdf;
        const hojas = [...document.querySelectorAll(selector)];
        hojas.forEach(incrustarIconos);
        let pdf = null;

        for (const hoja of hojas) {
            const caja = hoja.getBoundingClientRect();
            // Si una hoja quedó más alta que el tamaño carta, se respeta su alto en vez de cortarla
            const altoHoja = Math.max(alto, Math.round((caja.height / caja.width) * ancho * 1000) / 1000);
            const formato = [ancho, altoHoja];

            if (!pdf) pdf = new jsPDF({ unit: 'in', format: formato, orientation: 'portrait', compress: true });
            else pdf.addPage(formato, 'portrait');

            const lienzo = await htmlToImage.toCanvas(hoja, { pixelRatio: 2, cacheBust: false });
            pdf.addImage(lienzo.toDataURL('image/jpeg', 0.92), 'JPEG', 0, 0, ancho, altoHoja, undefined, 'FAST');

            for (const a of hoja.querySelectorAll('a[href]')) {
                const url = a.getAttribute('href');
                if (!url || url === '#' || url.startsWith('javascript:')) continue;
                const r = a.getBoundingClientRect();
                if (!r.width || !r.height) continue;
                pdf.link(
                    ((r.left - caja.left) / caja.width) * ancho,
                    ((r.top - caja.top) / caja.height) * altoHoja,
                    (r.width / caja.width) * ancho,
                    (r.height / caja.height) * altoHoja,
                    { url: a.href }
                );
            }
        }

        pdf.save(nombre);
    } catch (error) {
        console.error('No se pudo generar el PDF', error);
        alert('No se pudo generar el PDF automáticamente. Se abrirá la ventana de impresión: elige "Guardar como PDF".');
        window.print();
    } finally {
        document.body.classList.remove('exportando');
        if (boton) {
            boton.innerHTML = textoOriginal;
            boton.style.pointerEvents = '';
            boton.removeAttribute('aria-busy');
        }
    }
};

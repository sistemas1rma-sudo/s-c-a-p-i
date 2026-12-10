/*
 * Utilidades de imágenes compartidas (fichas, flyers y landings).
 * - Convierte HEIC/HEIF (iPhone) a JPG en el navegador (heic-to, se carga solo si hace falta).
 * - Reduce fotos pesadas (máx. 2400 px) para no chocar con el límite de subida de PHP.
 * Configuración: <script src="rma-imagenes.js" data-heic="URL de heic-to" data-limite="bytes por archivo">
 */
(() => {
    const script = document.currentScript;
    const HEIC_URL = script?.dataset.heic || '/vendor/heic/heic-to-1.6.7.js';
    const LIMITE = Number(script?.dataset.limite) || 2 * 1024 * 1024;
    const LADO_MAX = 2400;
    const MARCAS_HEIC = ['heic', 'heix', 'hevc', 'hevx', 'heim', 'heis', 'mif1', 'msf1'];

    // Se revisa el contenido real del archivo: hay fotos HEIC que llegan con nombre .jpg
    async function esHeic(archivo) {
        const cabecera = new TextDecoder('latin1').decode(await archivo.slice(4, 12).arrayBuffer());
        if (cabecera.startsWith('ftyp')) return MARCAS_HEIC.includes(cabecera.slice(4).trim());
        return /\.(heic|heif)$/i.test(archivo.name) || /^image\/hei[cf]/i.test(archivo.type);
    }

    let carga = null;
    function cargarConvertidor() {
        carga ??= new Promise((ok, falla) => {
            const s = document.createElement('script');
            s.src = HEIC_URL;
            s.onload = () => ok(window.HeicTo);
            s.onerror = () => { carga = null; falla(new Error('No se pudo cargar el convertidor HEIC')); };
            document.head.append(s);
        });
        return carga;
    }

    const comoJpg = (blob, nombre) => new File([blob], nombre.replace(/\.[^.]+$/, '') + '.jpg', { type: 'image/jpeg', lastModified: Date.now() });

    async function convertirHeic(archivo) {
        const heicTo = await cargarConvertidor();
        return comoJpg(await heicTo({ blob: archivo, type: 'image/jpeg', quality: 0.92 }), archivo.name);
    }

    async function reducir(archivo, limite = LIMITE) {
        if (!archivo.type.startsWith('image/')) return archivo;
        const bmp = await createImageBitmap(archivo).catch(() => null);
        if (!bmp) return archivo;
        const escala = Math.min(1, LADO_MAX / Math.max(bmp.width, bmp.height));
        if (escala === 1 && archivo.size <= Math.min(limite, 1.5 * 1024 * 1024)) return archivo;
        const c = document.createElement('canvas');
        c.width = Math.round(bmp.width * escala);
        c.height = Math.round(bmp.height * escala);
        c.getContext('2d').drawImage(bmp, 0, 0, c.width, c.height);
        let calidad = 0.88, blob;
        do {
            blob = await new Promise(r => c.toBlob(r, 'image/jpeg', calidad));
            calidad -= 0.1;
        } while (blob && blob.size > limite && calidad > 0.4);
        return blob ? comoJpg(blob, archivo.name) : archivo;
    }

    /** Deja un archivo listo para subir o dibujar: HEIC → JPG y tamaño razonable. */
    async function preparar(archivo, { alConvertir } = {}) {
        let actual = archivo, heic = false;
        if (await esHeic(archivo)) {
            heic = true;
            alConvertir?.();
            actual = await convertirHeic(archivo);
        }
        let final = await reducir(actual);
        // Si el navegador no pudo leerla como imagen normal, se intenta como HEIC
        if (!heic && final === actual && !(await createImageBitmap(actual).then(() => true, () => false))) {
            heic = true;
            alConvertir?.();
            final = await reducir(await convertirHeic(archivo));
        }
        return { original: archivo, final, heic };
    }

    const mb = (n) => (n / 1024 / 1024).toFixed(1) + ' MB';

    window.RmaImagenes = { esHeic, convertirHeic, reducir, preparar, mb, LIMITE };
})();

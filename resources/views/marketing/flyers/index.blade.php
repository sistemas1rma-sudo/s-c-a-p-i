@extends('layouts.app')

@section('title', 'RMA FlyerExpress — RMA360°')
@section('header_title', 'RMA FlyerExpress')

@php
    $input = 'mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm bg-white';
    $etiqueta = 'block text-xs font-bold uppercase text-[#3D3839]';
    $d = $datos ?? [];
@endphp

@section('content')
    <div class="grid xl:grid-cols-[minmax(320px,440px)_1fr] gap-6 items-start">
        <div class="space-y-5">
            <div class="bg-[#1C2020] text-white rounded-xl border-b-4 border-[#CCB203] shadow-sm p-5">
                <p class="text-xs font-bold uppercase text-[#CCB203] mb-2">Llenar con una ficha propia</p>
                @if($fichas->isEmpty())
                    <p class="text-xs text-stone-300">Aún no hay fichas propias; captura los datos a mano.</p>
                @else
                    <form method="GET" action="{{ route('marketing.flyers.index') }}" class="flex gap-2">
                        <select name="ficha" class="flex-1 rounded-lg px-3 py-2 text-xs text-[#1C2020]">
                            <option value="">— Elegir ficha —</option>
                            @foreach($fichas as $f)
                                <option value="{{ $f->id }}" @selected($ficha?->id === $f->id)>FM-{{ $f->id }} · {{ $f->nombre }}</option>
                            @endforeach
                        </select>
                        <button class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] text-xs font-bold px-3 py-2 rounded-lg">Cargar</button>
                    </form>
                    @if($ficha)
                        <p class="mt-2 text-[11px] text-stone-300">Se cargaron los datos y las fotos #1–#3 de <strong>{{ $ficha->nombre }}</strong>. Puedes ajustarlos aquí sin cambiar la ficha.</p>
                    @endif
                @endif
            </div>

            <div class="bg-white p-5 rounded-xl border border-stone-300 shadow-sm">
                <h3 class="text-sm font-bold uppercase text-[#1C2020] border-b-2 border-[#CCB203] pb-2 mb-4">01 · Datos del inmueble</h3>
                <div class="grid grid-cols-2 gap-3">
                    <label class="block"><span class="{{ $etiqueta }}">Tipo de inmueble</span>
                        <input id="tipo" list="tipos-flyer" maxlength="24" value="{{ $d['tipo'] ?? 'Casa' }}" class="{{ $input }}">
                        <datalist id="tipos-flyer">@foreach(['Casa', 'Departamento', 'Local comercial', 'Terreno', 'Oficina', 'Bodega'] as $t)<option value="{{ $t }}">@endforeach</datalist></label>
                    <label class="block"><span class="{{ $etiqueta }}">Operación</span>
                        <select id="op" class="{{ $input }}">
                            @foreach(['Renta', 'Venta'] as $o)<option @selected(($d['op'] ?? 'Renta') === $o)>{{ $o }}</option>@endforeach
                        </select></label>
                </div>
                <label class="block mt-3"><span class="{{ $etiqueta }}">Precio MXN (vacío = “Consultar”)</span>
                    <input id="price" type="number" min="0" value="{{ $d['price'] ?? '' }}" class="{{ $input }}"></label>
                <label class="block mt-3"><span class="{{ $etiqueta }}">Texto breve / ubicación</span>
                    <input id="tag" maxlength="65" value="{{ $d['tag'] ?? '' }}" placeholder="Zibatá · Incluye mantenimiento" class="{{ $input }}"></label>
                <span class="{{ $etiqueta }} mt-3">Características (hasta 3, opcionales)</span>
                @foreach(['f1', 'f2', 'f3'] as $i => $f)
                    <input id="{{ $f }}" maxlength="32" value="{{ $d[$f] ?? '' }}" placeholder="{{ ['3 habitaciones', '2.5 baños', 'Cocina integral'][$i] }}" class="{{ $input }}">
                @endforeach
                <label class="block mt-3"><span class="{{ $etiqueta }}">Llamado a la acción</span>
                    <input id="cta" maxlength="25" value="¡CONTÁCTANOS!" class="{{ $input }}"></label>
                <label class="block mt-3"><span class="{{ $etiqueta }}">Formato</span>
                    <select id="format" class="{{ $input }}">
                        <option value="1350">Publicación 4:5 · 1080 × 1350</option>
                        <option value="1920">Historia 9:16 · 1080 × 1920</option>
                        <option value="1080">Cuadrado 1:1 · 1080 × 1080</option>
                    </select></label>
            </div>

            <div class="bg-white p-5 rounded-xl border border-stone-300 shadow-sm">
                <h3 class="text-sm font-bold uppercase text-[#1C2020] border-b-2 border-[#CCB203] pb-2 mb-1">02 · Fotografías</h3>
                <p class="text-xs text-stone-500 mb-3">JPG, PNG, WEBP o HEIC de iPhone. Se procesan en tu navegador; no se suben al servidor. Ajusta el encuadre con los controles.</p>
                <div id="slots" class="space-y-4"></div>
                <p id="error-flyer" class="hidden mt-3 rounded-lg border-l-4 border-amber-500 bg-amber-50 p-3 text-xs font-bold text-amber-900"></p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-stone-300 shadow-sm xl:sticky xl:top-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h3 class="text-sm font-bold uppercase text-[#1C2020]">03 · Vista previa en tiempo real</h3>
                <div class="flex gap-2">
                    <button type="button" id="png" class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] font-bold text-xs px-5 py-2.5 rounded-lg shadow">⬇️ Descargar PNG</button>
                    <button type="button" id="jpg" class="bg-white border border-stone-300 hover:bg-stone-100 text-[#1C2020] font-bold text-xs px-4 py-2.5 rounded-lg">JPG</button>
                </div>
            </div>
            <canvas id="canvas" width="1080" height="1350" class="w-full h-auto max-w-[620px] mx-auto block bg-black rounded"></canvas>
            <p id="status" role="status" class="mt-3 text-xs text-stone-500 text-center">Plantilla corporativa · Poppins / Open Sans · #CDB303</p>
        </div>
    </div>
@endsection

@push('scripts')
    @include('marketing._rma_imagenes_script')
    <script>
    (async () => {
        const $ = id => document.getElementById(id);
        const c = $('canvas'), g = c.getContext('2d'), gold = '#CDB303';
        const PRINCIPAL = 'Poppins', SECUNDARIA = 'Open Sans';
        const FOTOS_FICHA = @json($d['fotos'] ?? []);
        const imgs = [], logo = new Image();
        logo.src = @json(asset(config('rma.logo_serif')));
        logo.onload = () => draw();

        // Tipografías del manual cargadas antes de dibujar (el canvas no espera a las fuentes)
        try {
            await Promise.all(['400 30px "Open Sans"', '400 30px Poppins', '700 30px Poppins', '800 30px Poppins'].map(f => document.fonts.load(f)));
        } catch (e) {}

        const slots = ['#1 · Principal / fachada', '#2 · Secundaria izquierda', '#3 · Secundaria derecha'];
        slots.forEach((s, i) => {
            $('slots').insertAdjacentHTML('beforeend', `
                <div class="rounded-lg border border-stone-200 p-3">
                    <span class="block text-xs font-bold uppercase text-[#1C2020] mb-1">${s}</span>
                    <input type="file" id="file${i}" accept="image/jpeg,image/png,image/webp,image/heic,image/heif,.heic,.heif" class="text-xs">
                    <div class="grid grid-cols-3 gap-2 mt-2 text-[11px] text-stone-600">
                        <label>Horizontal<input type="range" id="x${i}" min="0" max="100" value="50" class="w-full accent-[#CCB203]"></label>
                        <label>Vertical<input type="range" id="y${i}" min="0" max="100" value="50" class="w-full accent-[#CCB203]"></label>
                        <label>Zoom<input type="range" id="z${i}" min="100" max="220" value="100" class="w-full accent-[#CCB203]"></label>
                    </div>
                </div>`);
            $(`file${i}`).onchange = async e => {
                const f = e.target.files[0];
                if (!f) return;
                $('status').textContent = 'Preparando fotografía…';
                try {
                    const { final, heic } = await RmaImagenes.preparar(f, { alConvertir: () => $('status').textContent = 'Convirtiendo HEIC…' });
                    const u = URL.createObjectURL(final);
                    cargar(i, u, () => URL.revokeObjectURL(u));
                    $('status').textContent = heic ? 'Foto HEIC convertida a JPG.' : 'Foto cargada.';
                    $('error-flyer').classList.add('hidden');
                } catch (err) {
                    $('error-flyer').textContent = 'No se pudo leer «' + f.name + '». Usa JPG, PNG, WEBP o HEIC.';
                    $('error-flyer').classList.remove('hidden');
                    $('status').textContent = '';
                }
            };
        });

        function cargar(i, src, listo) {
            const im = new Image();
            im.onload = () => { imgs[i] = im; draw(); listo?.(); };
            im.onerror = () => { $('status').textContent = 'No se pudo abrir la fotografía.'; listo?.(); };
            im.src = src;
        }
        FOTOS_FICHA.forEach((u, i) => cargar(i, u));

        function poly(points, color) { g.beginPath(); points.forEach(([x, y], i) => i ? g.lineTo(x, y) : g.moveTo(x, y)); g.closePath(); if (color) { g.fillStyle = color; g.fill(); } }
        function rect(x, y, w, h, color) { g.fillStyle = color; g.fillRect(x, y, w, h); }
        function photo(i, x, y, w, h, points, rotulo) {
            g.save(); poly(points || [[x, y], [x + w, y], [x + w, y + h], [x, y + h]]); g.clip();
            rect(x, y, w, h, '#2b2b2b');
            const im = imgs[i];
            if (im) {
                const z = +$(`z${i}`).value / 100, scale = Math.max(w / im.width, h / im.height) * z, iw = im.width * scale, ih = im.height * scale;
                g.drawImage(im, x + (w - iw) * +$(`x${i}`).value / 100, y + (h - ih) * +$(`y${i}`).value / 100, iw, ih);
            } else {
                txt(rotulo, x + w / 2, y + h / 2, 30, w - 40, '#777', 600, 'center');
            }
            g.restore();
        }
        function fuente(weight) { return weight >= 600 ? PRINCIPAL : SECUNDARIA; }
        function txt(t, x, y, size, max, color = '#fff', weight = 700, align = 'left') {
            g.textAlign = align; g.textBaseline = 'middle'; g.fillStyle = color;
            do { g.font = `${weight} ${size}px "${fuente(weight)}", Arial`; if (g.measureText(t).width <= max || size <= 12) break; size--; } while (true);
            g.fillText(t, x, y);
        }
        function wrap(t, x, y, size, max, color, align = 'left', lines = 2) {
            const words = t.split(/\s+/); let a = [], s = '';
            g.font = `400 ${size}px "${SECUNDARIA}", Arial`;
            for (const w of words) { if (s && g.measureText(s + ' ' + w).width > max) { a.push(s); s = w; } else s += (s ? ' ' : '') + w; }
            if (s) a.push(s);
            if (a.length > lines) a = a.slice(0, lines - 1).concat(a.slice(lines - 1).join(' '));
            a.forEach((v, i) => txt(v, x, y + i * size * 1.2, size, max, color, 400, align));
        }

        function draw() {
            const W = 1080, H = +$('format').value; c.height = H;
            const foot = Math.round(H * .105), end = H - foot, hero = Math.round(H * .56), mid = 535, slant = 105;
            rect(0, 0, W, H, '#000');
            photo(0, 0, 0, W, hero, null, 'Foto #1 · fachada');
            const sombra = g.createLinearGradient(0, 0, 0, Math.min(hero * .55, 340));
            sombra.addColorStop(0, 'rgba(0,0,0,.48)'); sombra.addColorStop(1, 'rgba(0,0,0,0)');
            rect(0, 0, W, Math.min(hero * .55, 340), sombra);

            // Logotipo RMA sobre trapecio negro con filo dorado
            poly([[0, 0], [455, 0], [385, 178], [0, 178]], gold); poly([[0, 0], [445, 0], [377, 172], [0, 172]], '#000');
            if (logo.complete && logo.naturalWidth) {
                // Logotipo serif horizontal: se ajusta al área del trapecio y se centra en ella
                const s = Math.min(300 / logo.width, 112 / logo.height), w = logo.width * s, h = logo.height * s;
                g.drawImage(logo, 196 - w / 2, 84 - h / 2, w, h);
            }

            const tipo = ($('tipo').value.trim() || 'Inmueble').toUpperCase();
            txt(tipo + ' EN', 1040, 62, 53, 580, '#fff', 700, 'right');
            poly([[690, 96], [1080, 96], [1080, 185], [650, 185]], gold);
            txt($('op').value.toUpperCase(), 1040, 143, 80, 365, '#000', 800, 'right');
            if ($('tag').value.trim()) wrap($('tag').value.trim(), 1040, 222, 32, 480, '#fff', 'right');

            const ph = Math.min(160, hero * .27), py = hero - ph;
            poly([[700, py], [1080, py], [1080, hero], [635, hero]], gold); poly([[706, py + 6], [1080, py + 6], [1080, hero - 6], [646, hero - 6]], '#000');
            txt($('op').value === 'Renta' ? 'Renta mensual:' : 'Precio de venta:', 1050, py + ph * .27, 32, 330, '#fff', 400, 'right');
            const val = $('price').value;
            txt(val !== '' ? '$' + Number(val).toLocaleString('es-MX') : 'Consultar', 1050, py + ph * .68, 72, 365, gold, 800, 'right');

            rect(0, hero, W, 6, gold);
            const y = hero + 6, h = end - y;
            photo(1, 0, y, mid, h, [[0, y], [mid, y], [mid - slant, end], [0, end]], 'Foto #2');
            photo(2, mid - slant, y, W - mid + slant, h, [[mid, y], [W, y], [W, end], [mid - slant, end]], 'Foto #3');
            poly([[mid - 4, y], [mid + 4, y], [mid - slant + 4, end], [mid - slant - 4, end]], gold);
            rect(0, end, W, 5, gold);

            const features = ['f1', 'f2', 'f3'].map(id => $(id).value.trim()).filter(Boolean), cta = $('cta').value.trim();
            const fw = cta ? 700 : 1040, each = fw / Math.max(features.length, 1);
            features.forEach((v, i) => {
                const x = 20 + i * each;
                if (i) rect(x - 9, end + foot * .22, 2, foot * .56, gold);
                rect(x, end + foot * .27, 5, foot * .46, gold);
                wrap(v, x + 15, end + foot * .40, 24, each - 30, '#fff');
            });
            if (cta) { rect(730, end + foot * .25, 330, foot * .50, gold); txt(cta, 895, end + foot * .50, 31, 310, '#000', 800, 'center'); }
            rect(0, H - 5, W, 5, gold);
        }

        document.querySelectorAll('#tipo,#op,#price,#tag,#f1,#f2,#f3,#cta,#format,input[type=range]').forEach(el => el.addEventListener('input', draw));
        $('format').addEventListener('change', draw);

        function guardar(tipo) {
            draw();
            c.toBlob(b => {
                if (!b) { $('status').textContent = 'Error al exportar'; return; }
                const a = document.createElement('a'), u = URL.createObjectURL(b);
                const limpio = s => s.normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[^A-Za-z0-9]+/g, '_').replace(/^_|_$/g, '');
                a.href = u;
                a.download = ['RMA_Flyer', limpio($('tipo').value), $('op').value, $('price').value || 'consultar', $('format').value].filter(Boolean).join('_') + (tipo === 'image/png' ? '.png' : '.jpg');
                a.click();
                setTimeout(() => URL.revokeObjectURL(u), 3000);
                $('status').textContent = 'Archivo generado: ' + a.download;
            }, tipo, .95);
        }
        $('png').onclick = () => guardar('image/png');
        $('jpg').onclick = () => guardar('image/jpeg');

        draw();
    })();
    </script>
@endpush

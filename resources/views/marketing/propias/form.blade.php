@extends('layouts.app')

@php
    use App\Models\FichaMarketing;

    $esNueva = ! $ficha->exists;
    $siNo = FichaMarketing::OPCIONES_SI_NO;

    // [campo, etiqueta, tipo|opciones, ancho completo, placeholder]
    $grupos = [
        '01 · Datos generales' => [
            ['nombre', 'Nombre / referencia *', 'text'],
            ['operacion', 'Operación *', FichaMarketing::OPERACIONES],
            ['tipo_inmueble', 'Tipo de inmueble *', FichaMarketing::TIPOS],
            ['precio', 'Precio MXN *', 'number'],
            ['zona', 'Zona / fraccionamiento', 'text'],
            ['domicilio', 'Domicilio público', 'text'],
            ['url_google_maps', 'Enlace Google Maps', 'url'],
            ['incluye_mantenimiento', 'Incluye mantenimiento', $siNo],
            ['costo_mantenimiento', 'Costo de mantenimiento', 'text', false, 'Ej. $1,200'],
            ['telefono_contacto', 'Teléfono / WhatsApp del asesor', 'tel', false, 'Ej. 442-551-5347'],
            ['url_video', 'Enlace de video', 'url'],
            ['url_fotos', 'Enlace de fotos compartidas', 'url'],
            ['url_descripcion', 'Enlace de descripción', 'url'],
        ],
        '02 · Características' => [
            ['terreno_m2', 'T2 · Terreno m²', 'number'],
            ['construccion_m2', 'M2 · Construcción m²', 'number'],
            ['prototipo', 'Prototipo', 'text', false, 'Ej. Galeta'],
            ['recamaras', 'Habitaciones', 'integer'],
            ['banos', 'Baños', 'number', false, 'Ej. 2.5'],
            ['estacionamientos', 'Cocheras / estacionamientos', 'integer'],
            ['materiales', 'Materiales', 'text', false, 'Ej. Concreto'],
            ['plantas', 'Plantas', 'integer'],
            ['condominio', 'Condominio', $siNo],
            ['amueblado', 'Amueblado', $siNo],
            ['descripcion', 'Descripción para la Ficha Técnica (separa los párrafos con una línea en blanco)', 'textarea', true],
            ['caracteristicas', 'Características · generan los íconos de la Ficha Global', 'lista', true, 'opciones_caracteristicas'],
            ['amenidades', 'Amenidades · cada una lleva ícono en la Ficha Técnica', 'lista', true, 'opciones_amenidades'],
        ],
        '03 · Perfil del arrendatario' => [
            ['acepta_mascotas', '¿Acepta mascotas?', 'text', false, 'Ej. Sí (1 mediana)'],
            ['acepta_ninos', '¿Acepta niños?', 'text', false, 'Ej. Sí'],
            ['perfil_profesional', 'Perfil profesional', 'text', false, 'Ej. Familia - ejecutivos'],
            ['cupo_maximo', 'Ocupación máxima (personas)', 'integer'],
        ],
        '04 · Contrato y servicios' => [
            ['uso_inmueble', 'Uso del inmueble', 'text', false, 'Ej. Habitacional'],
            ['vigencia_minima', 'Vigencia mínima', 'text', false, 'Ej. 1 año'],
            ['aval_sin_poliza', '¿Acepta aval sin póliza?', $siNo],
            ['penalizacion_anticipada', 'Penalización por terminación anticipada', 'text', false, 'Ej. 2 meses'],
            ['forma_pago', '¿Pago a cuenta o efectivo?', 'text', false, 'Ej. Cuenta'],
            ['plazo_gracia', 'Plazo de gracia', 'text', false, 'Ej. 2 días'],
            ['poliza_juridica', 'Póliza jurídica', 'text', false, 'Opcional. Ej. Sí, 35%'],
            ['facturacion', '¿Puede facturar?', $siNo],
            ['internet', 'Internet dentro de la zona', 'text', false, 'Ej. Telmex'],
            ['agua', 'Servicio de agua', 'text', false, 'Ej. Sí'],
            ['gas', 'Servicio de gas', 'text', false, 'Ej. Estacionario'],
        ],
    ];

    $input = 'mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm bg-white';
    $valor = fn ($campo) => old($campo, $ficha->{$campo});
@endphp

@section('title', ($esNueva ? 'Nueva ficha' : 'Editar ficha — ' . $ficha->nombre) . ' · Marketing RMA')
@section('header_title', $esNueva ? 'Alta de propiedad (Ficha propia de Marketing)' : 'Ficha FM-' . $ficha->id . ' · ' . $ficha->nombre)

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('marketing.propias.index') }}" class="text-xs font-bold text-[#1C2020] underline">← Volver al listado</a>
            @if($esNueva)
                <a href="{{ route('marketing.propias.create', ['molde' => 1]) }}" class="bg-white border border-[#CCB203] hover:bg-amber-50 text-[#1C2020] font-bold text-xs px-4 py-2 rounded-lg shadow" @if(! ($desdeMolde ?? false)) onclick="return confirm('¿Llenar el formulario con el molde general? Se perderá lo que hayas capturado aquí.')" @endif>📋 Llenar con molde general</a>
            @endif
            @unless($esNueva)
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('marketing.propias.imprimir', [$ficha, 'global']) }}" target="_blank" class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] font-bold text-xs px-4 py-2 rounded-lg shadow">📣 Ficha Global</a>
                    <a href="{{ route('marketing.propias.imprimir', [$ficha, 'tecnica']) }}" target="_blank" class="bg-[#1C2020] hover:bg-[#3D3839] text-[#CCB203] font-bold text-xs px-4 py-2 rounded-lg shadow">📐 Ficha Técnica</a>
                    <a href="{{ route('marketing.propias.create', ['molde' => 1]) }}" class="bg-white border border-[#CCB203] hover:bg-amber-50 text-[#1C2020] font-bold text-xs px-4 py-2 rounded-lg shadow">📋 Nueva con molde</a>
                    <form method="POST" action="{{ route('marketing.propias.duplicar', $ficha) }}">
                        @csrf
                        <button class="bg-white border border-stone-300 hover:bg-stone-100 font-bold text-xs px-4 py-2 rounded-lg shadow">⧉ Duplicar</button>
                    </form>
                </div>
            @endunless
        </div>

        <div class="mb-5 bg-amber-50 border-l-4 border-[#CCB203] text-[#5c4a12] p-3 rounded-r-lg text-xs">
            Esta ficha se guarda <strong>aparte de los expedientes</strong> de Asesores y Administración. No captures datos bancarios ni personales del propietario: todo lo que pongas aquí puede aparecer en las fichas públicas.
        </div>

        @if($desdeMolde ?? false)
            <div class="mb-5 bg-sky-50 border-l-4 border-sky-600 text-sky-900 p-3 rounded-r-lg text-xs">
                <strong>Formulario prellenado con el molde general.</strong> Revisa cada sección, reemplaza los textos entre [CORCHETES] y captura nombre, precio, zona, fotos y lugares cercanos antes de crear la ficha.
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 bg-red-50 border-l-4 border-red-600 text-red-800 p-4 rounded-r-lg text-sm shadow-sm">
                <p class="font-bold mb-1">Revisa los siguientes campos:</p>
                <ul class="list-disc pl-5 text-xs space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $esNueva ? route('marketing.propias.store') : route('marketing.propias.update', $ficha) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @unless($esNueva) @method('PUT') @endunless

            @foreach($grupos as $titulo => $campos)
                <div class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm">
                    <h3 class="text-sm font-bold uppercase text-[#1C2020] border-b-2 border-[#CCB203] pb-2 mb-4">{{ $titulo }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach($campos as $def)
                            @php [$campo, $etiqueta, $tipo] = $def; $completo = $def[3] ?? false; $ayuda = $def[4] ?? null; @endphp
                            <{{ $tipo === 'lista' ? 'div' : 'label' }} class="block {{ $completo ? 'md:col-span-3' : '' }}">
                                <span class="block text-xs font-bold uppercase text-[#3D3839]">{{ $etiqueta }}</span>
                                @if(is_array($tipo))
                                    <select name="{{ $campo }}" class="{{ $input }}">
                                        @foreach($tipo as $opcion)
                                            <option value="{{ $opcion }}" @selected($valor($campo) === $opcion || ($valor($campo) === null && $loop->first))>{{ $opcion }}</option>
                                        @endforeach
                                    </select>
                                @elseif($tipo === 'lista')
                                    @php
                                        $filasLista = old($campo . '_lista', $ficha->lineas($campo));
                                        $filasLista = count($filasLista) ? $filasLista : [''];
                                    @endphp
                                    <div class="lista mt-1 grid grid-cols-1 md:grid-cols-2 gap-2" data-lista="{{ $campo }}">
                                        @foreach($filasLista as $v)
                                            <div class="fila-lista flex gap-2">
                                                <input type="text" name="{{ $campo }}_lista[]" list="opciones-{{ $campo }}" value="{{ $v }}" placeholder="Elige de la lista o escribe…" maxlength="120" class="{{ $input }} mt-0 flex-1">
                                                <button type="button" data-quitar-fila class="px-3 rounded-lg border border-stone-300 text-red-700 hover:bg-red-50" title="Quitar">✕</button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <datalist id="opciones-{{ $campo }}">
                                        @foreach(config('rma.' . $ayuda, []) as $opcion)
                                            <option value="{{ $opcion }}">
                                        @endforeach
                                    </datalist>
                                    <button type="button" data-agregar="{{ $campo }}" class="mt-2 text-xs font-bold text-[#1C2020] underline">+ Agregar {{ $campo === 'amenidades' ? 'amenidad' : 'característica' }}</button>
                                @elseif($tipo === 'textarea')
                                    <textarea name="{{ $campo }}" rows="5" class="{{ $input }}" @if($ayuda) placeholder="{{ $ayuda }}" @endif>{{ $valor($campo) }}</textarea>
                                @else
                                    <input
                                        name="{{ $campo }}"
                                        value="{{ $valor($campo) }}"
                                        type="{{ in_array($tipo, ['integer', 'number']) ? 'number' : $tipo }}"
                                        @if($tipo === 'integer') min="0" step="1" @elseif($tipo === 'number') min="0" step="any" @endif
                                        @if($tipo === 'url') placeholder="https://…" @elseif($ayuda) placeholder="{{ $ayuda }}" @endif
                                        @if($campo === 'nombre') required maxlength="255" @endif
                                        @if($campo === 'precio') required @endif
                                        class="{{ $input }}">
                                @endif
                            </{{ $tipo === 'lista' ? 'div' : 'label' }}>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- Beneficios de la ubicación -->
            @php
                $llenas = collect($beneficios)->filter(fn ($b) => trim($b['lugar']) !== '' || old('ben_lugar') !== null)->count();
                $visibles = max($llenas + 3, 8);
            @endphp
            <div class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm">
                <h3 class="text-sm font-bold uppercase text-[#1C2020] border-b-2 border-[#CCB203] pb-2 mb-1">05 · Beneficios de la ubicación</h3>
                <p class="text-xs text-stone-500 mb-4">Solo datos verificados. En la Ficha Técnica se agrupan por categoría, en el orden en que los captures. Las filas sin lugar no se guardan.</p>
                <datalist id="categorias-beneficios">
                    @foreach(config('rma.categorias_beneficios') as $cat)
                        <option value="{{ $cat }}">
                    @endforeach
                </datalist>
                <div class="grid grid-cols-12 gap-2 text-[11px] font-bold uppercase text-[#3D3839] mb-1">
                    <span class="col-span-3">Categoría</span><span class="col-span-5">Lugar / vialidad</span><span class="col-span-2">Distancia</span><span class="col-span-2">Tiempo</span>
                </div>
                <div id="beneficios" class="space-y-2">
                    @foreach($beneficios as $i => $b)
                        <div class="fila-beneficio grid grid-cols-12 gap-2 {{ $i >= $visibles ? 'hidden' : '' }}">
                            <input type="text" name="ben_categoria[]" list="categorias-beneficios" value="{{ old("ben_categoria.$i", $b['categoria'] ?? '') }}" placeholder="Ej. Vialidades" class="col-span-3 rounded-lg border border-stone-300 px-2.5 py-1.5 text-xs">
                            <input type="text" name="ben_lugar[]" value="{{ old("ben_lugar.$i", $b['lugar']) }}" placeholder="Ej. Circuito Universidades" class="col-span-5 rounded-lg border border-stone-300 px-2.5 py-1.5 text-xs">
                            <input type="text" name="ben_km[]" value="{{ old("ben_km.$i", $b['km']) }}" placeholder="Ej. 2.5 km" class="col-span-2 rounded-lg border border-stone-300 px-2.5 py-1.5 text-xs">
                            <input type="text" name="ben_tiempo[]" value="{{ old("ben_tiempo.$i", $b['tiempo']) }}" placeholder="Ej. 6 min" class="col-span-2 rounded-lg border border-stone-300 px-2.5 py-1.5 text-xs">
                        </div>
                    @endforeach
                </div>
                <button type="button" id="mas-beneficios" class="mt-3 text-xs font-bold text-[#1C2020] underline">+ Agregar más filas</button>
            </div>

            <!-- Fotografías -->
            <div class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm">
                <h3 class="text-sm font-bold uppercase text-[#1C2020] border-b-2 border-[#CCB203] pb-2 mb-1">06 · Fotografías e imágenes</h3>

                <!-- Guía: qué imagen va en cada ficha -->
                <div class="my-4 grid md:grid-cols-2 gap-3 text-xs">
                    <div class="rounded-lg border border-stone-300 p-3">
                        <p class="font-bold uppercase text-[#1C2020] mb-2">📣 Ficha Global</p>
                        <div class="grid grid-cols-3 gap-2 text-center">
                            <div class="rounded bg-[#1C2020] text-white p-2"><span class="block text-lg font-black text-[#CCB203]">#1</span>Portada<br><span class="text-[10px] text-stone-300">foto grande</span></div>
                            <div class="rounded bg-[#1C2020] text-white p-2"><span class="block text-lg font-black text-[#CCB203]">#2</span>Recuadro<br>FOTOS</div>
                            <div class="rounded bg-[#1C2020] text-white p-2"><span class="block text-lg font-black text-[#CCB203]">#3</span>Recuadro<br>VIDEO</div>
                        </div>
                    </div>
                    <div class="rounded-lg border border-stone-300 p-3">
                        <p class="font-bold uppercase text-[#1C2020] mb-2">📐 Ficha Técnica</p>
                        <div class="grid grid-cols-3 gap-2 text-center">
                            <div class="rounded bg-[#CCB203] text-[#1C2020] p-2"><span class="block text-lg font-black">🗺️</span>Imagen de mapa<br><span class="text-[10px]">recuadro de ubicación</span></div>
                            <div class="col-span-2 rounded border border-dashed border-stone-300 p-2 text-stone-500 flex items-center">No usa fotografías. Si no subes mapa, se dibuja un mapa genérico con enlace a Google Maps.</div>
                        </div>
                    </div>
                </div>
                <p class="text-xs text-stone-500 mb-4">Cada foto muestra su número y dónde aparecerá. Arrastra las fotos o usa ← → o “Portada” para cambiar el orden; las etiquetas se actualizan al momento. Las fotos muy pesadas se reducen automáticamente (máx. 2400 px) antes de subirlas. Las fotos #4 en adelante solo se guardan como respaldo.</p>

                <div id="fotos" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3 mb-5">
                    @foreach($ficha->fotosOrdenadas() as $i => $ruta)
                        <div class="foto rounded-lg border-2 p-1.5 text-center border-stone-200" data-existente="1">
                            <div class="etiqueta mb-1 rounded px-1 py-0.5 text-[10px] font-bold leading-tight"></div>
                            <input type="hidden" name="orden[]" value="{{ $ruta }}">
                            <img src="{{ $ficha->urlFoto($ruta) }}" alt="Foto {{ $i + 1 }}" class="w-full h-28 object-cover rounded">
                            <label class="mt-1 flex items-center justify-center gap-1 text-[11px] font-bold">
                                <input type="radio" name="portada" value="{{ $ruta }}" @checked($i === 0)> Portada
                            </label>
                            <div class="mt-1 flex justify-center gap-1">
                                <button type="button" data-mover="-1" class="px-2 py-0.5 text-xs rounded bg-stone-100 hover:bg-stone-200" title="Mover antes">←</button>
                                <button type="button" data-mover="1" class="px-2 py-0.5 text-xs rounded bg-stone-100 hover:bg-stone-200" title="Mover después">→</button>
                            </div>
                            <label class="mt-1 flex items-center justify-center gap-1 text-[11px] text-red-700">
                                <input type="checkbox" name="quitar[]" value="{{ $ruta }}"> Quitar
                            </label>
                        </div>
                    @endforeach
                </div>

                <label class="block">
                    <span class="block text-xs font-bold uppercase text-[#3D3839]">Agregar fotografías (JPG, PNG, WEBP o HEIC de iPhone · se agregan al final)</span>
                    <input type="file" id="fotos-nuevas" name="fotos_nuevas[]" accept="image/jpeg,image/png,image/webp,image/heic,image/heif,.heic,.heif" multiple class="mt-1 text-xs">
                </label>
                <p id="error-fotos" class="hidden mt-3 rounded-lg border-l-4 border-amber-500 bg-amber-50 p-3 text-xs font-bold text-amber-900"></p>
                <p id="aviso-fotos" class="hidden mt-3 rounded-lg border-l-4 border-red-600 bg-red-50 p-3 text-xs font-bold text-red-800"></p>
                <div id="fotos-nuevas-vista" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3 mt-3"></div>

                <div class="mt-5 pt-4 border-t border-stone-200">
                    <span class="block text-xs font-bold uppercase text-[#3D3839]">🗺️ Imagen del mapa · Ficha Técnica, recuadro de ubicación (opcional)</span>
                    @if($ficha->foto_mapa)
                        <div class="mt-2 flex items-center gap-4">
                            <img src="{{ $ficha->urlMapa() }}" alt="Mapa" class="h-24 rounded border border-stone-300">
                            <label class="flex items-center gap-1 text-xs text-red-700"><input type="checkbox" name="quitar_mapa" value="1"> Quitar mapa</label>
                        </div>
                    @endif
                    <input type="file" name="foto_mapa" accept="image/jpeg,image/png,image/webp,image/heic,image/heif,.heic,.heif" class="mt-2 text-xs">
                </div>
            </div>

            <div class="flex flex-wrap justify-between items-center gap-3">
                <span class="text-xs text-stone-500">* Campos obligatorios</span>
                <button type="submit" class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] font-bold text-xs px-6 py-3 rounded-lg shadow transition">
                    {{ $esNueva ? 'Crear ficha ✓' : 'Guardar cambios ✓' }}
                </button>
            </div>
        </form>

        @unless($esNueva)
            <form method="POST" action="{{ route('marketing.propias.destroy', $ficha) }}" class="mt-8 text-right"
                  onsubmit="return confirm('¿Eliminar esta ficha y todas sus fotografías? Esta acción no se puede deshacer.')">
                @csrf
                @method('DELETE')
                <button class="text-xs font-bold text-red-700 underline">Eliminar ficha</button>
            </form>
        @endunless
    </div>

    <script>
        (() => {
            const USOS = @json(App\Models\FichaMarketing::USO_FOTOS);
            const fotos = document.getElementById('fotos');
            const vistaNuevas = document.getElementById('fotos-nuevas-vista');

            // Etiqueta cada foto con su número y la sección donde se usará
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
                    et.textContent = '#' + (n + 1) + ' · ' + (uso || 'Respaldo (no aparece en fichas)');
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
                if (e.target.name === 'portada') {
                    fotos.prepend(e.target.closest('.foto'));
                }
                etiquetar();
            });

            // ---- Fotos nuevas: se reducen en el navegador si pesan mucho y se muestra el número que tendrán ----
            const LIMITE_SERVIDOR = {{ (int) min(\App\Support\LimitesSubida::porArchivo(), 10 * 1024 * 1024) }};
            const LIMITE_ENVIO = {{ (int) \App\Support\LimitesSubida::porEnvio() }};
            const LADO_MAX = 2400;

            async function reducir(archivo) {
                if (!archivo.type.startsWith('image/')) return archivo;
                const bmp = await createImageBitmap(archivo).catch(() => null);
                if (!bmp) return archivo;
                const escala = Math.min(1, LADO_MAX / Math.max(bmp.width, bmp.height));
                if (escala === 1 && archivo.size <= Math.min(LIMITE_SERVIDOR, 1.5 * 1024 * 1024)) return archivo;
                const c = document.createElement('canvas');
                c.width = Math.round(bmp.width * escala);
                c.height = Math.round(bmp.height * escala);
                c.getContext('2d').drawImage(bmp, 0, 0, c.width, c.height);
                let calidad = 0.88, blob;
                do {
                    blob = await new Promise(r => c.toBlob(r, 'image/jpeg', calidad));
                    calidad -= 0.1;
                } while (blob && blob.size > LIMITE_SERVIDOR && calidad > 0.4);
                if (!blob) return archivo;
                const nombre = archivo.name.replace(/\.[^.]+$/, '') + '.jpg';
                return new File([blob], nombre, { type: 'image/jpeg', lastModified: Date.now() });
            }

            // ---- HEIC / HEIF (fotos de iPhone): se convierten a JPG en el navegador ----
            const MARCAS_HEIC = ['heic', 'heix', 'hevc', 'hevx', 'heim', 'heis', 'mif1', 'msf1'];
            // Se revisa el contenido real del archivo: hay fotos HEIC que llegan con nombre .jpg
            async function esHeic(archivo) {
                const cabecera = new TextDecoder('latin1').decode(await archivo.slice(4, 12).arrayBuffer());
                if (cabecera.startsWith('ftyp')) return MARCAS_HEIC.includes(cabecera.slice(4).trim());
                return /\.(heic|heif)$/i.test(archivo.name) || /^image\/hei[cf]/i.test(archivo.type);
            }
            let cargaHeic = null;
            function cargarConvertidorHeic() {
                cargaHeic ??= new Promise((ok, falla) => {
                    const script = document.createElement('script');
                    script.src = @json(asset('vendor/heic/heic-to-1.6.7.js'));
                    script.onload = () => ok(window.HeicTo);
                    script.onerror = () => { cargaHeic = null; falla(new Error('No se pudo cargar el convertidor HEIC')); };
                    document.head.append(script);
                });
                return cargaHeic;
            }
            async function convertirHeic(archivo) {
                const heicTo = await cargarConvertidorHeic();
                const blob = await heicTo({ blob: archivo, type: 'image/jpeg', quality: 0.92 });
                const nombre = archivo.name.replace(/\.[^.]+$/, '') + '.jpg';
                return new File([blob], nombre, { type: 'image/jpeg', lastModified: Date.now() });
            }

            const mb = (n) => (n / 1024 / 1024).toFixed(1) + ' MB';
            const errorFotos = document.getElementById('error-fotos');
            const avisoFotos = document.getElementById('aviso-fotos');
            // Botón "Guardar" del formulario de la ficha (no confundir con otros formularios de la página)
            const formulario = document.querySelector('form[enctype="multipart/form-data"]');
            const botonGuardar = formulario.querySelector('button[type=submit]');

            // Mientras se convierten/reducen fotos no se debe enviar el formulario (se enviaría la foto original)
            const pendientes = new Set();
            async function prepararInput(input, alTerminar) {
                const trabajo = prepararInputAhora(input, alTerminar);
                pendientes.add(trabajo);
                try { await trabajo; } finally { pendientes.delete(trabajo); }
            }

            async function prepararInputAhora(input, alTerminar) {
                if (!input.files.length) { alTerminar([]); return; }
                botonGuardar.disabled = true;
                botonGuardar.dataset.texto ??= botonGuardar.textContent;
                botonGuardar.textContent = 'Preparando fotos…';
                const originales = [...input.files];
                const listos = [];
                const fallidas = [];
                for (const [i, f] of originales.entries()) {
                    try {
                        let archivo = f, heic = false;
                        if (await esHeic(f)) {
                            heic = true;
                            botonGuardar.textContent = 'Convirtiendo HEIC (' + (i + 1) + ' de ' + originales.length + ')…';
                            archivo = await convertirHeic(f);
                            botonGuardar.textContent = 'Preparando fotos…';
                        }
                        let final = await reducir(archivo);
                        // Si el navegador no pudo leerla como imagen normal, se intenta como HEIC
                        if (!heic && final === archivo && !(await createImageBitmap(archivo).then(() => true, () => false))) {
                            heic = true;
                            final = await reducir(await convertirHeic(f));
                        }
                        listos.push({ original: f, final, heic });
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
                botonGuardar.disabled = false;
                botonGuardar.textContent = botonGuardar.dataset.texto;
                alTerminar(listos);
            }

            function revisarPeso() {
                const total = [...document.querySelectorAll('input[type=file]')]
                    .flatMap(i => [...i.files]).reduce((s, f) => s + f.size, 0);
                const grandes = [...document.querySelectorAll('input[type=file]')]
                    .flatMap(i => [...i.files]).filter(f => f.size > LIMITE_SERVIDOR);
                let msg = '';
                if (grandes.length) msg = 'Hay ' + grandes.length + ' archivo(s) que siguen pesando más de ' + mb(LIMITE_SERVIDOR) + ' y el servidor no los aceptará.';
                else if (total > LIMITE_ENVIO * 0.95) msg = 'Las fotos juntas pesan ' + mb(total) + ' y el servidor acepta ' + mb(LIMITE_ENVIO) + ' por envío. Guarda en partes (algunas fotos ahora y otras después).';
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

            document.querySelector('input[name=foto_mapa]').addEventListener('change', (e) => {
                prepararInput(e.target, () => revisarPeso());
            });

            formulario.addEventListener('submit', async (e) => {
                if (pendientes.size) {
                    // Esperar a que terminen las fotos y enviar en cuanto estén listas
                    e.preventDefault();
                    botonGuardar.disabled = true;
                    botonGuardar.textContent = 'Terminando de preparar fotos…';
                    await Promise.allSettled([...pendientes]);
                    botonGuardar.disabled = false;
                    botonGuardar.textContent = botonGuardar.dataset.texto || botonGuardar.textContent;
                    formulario.requestSubmit(botonGuardar);
                    return;
                }
                if (!revisarPeso()) { e.preventDefault(); avisoFotos.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
            });

            // ---- Arrastrar y soltar para reordenar fotos guardadas ----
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

            // Listas con opciones (características y amenidades): agregar / quitar filas
            document.addEventListener('click', (e) => {
                const agregar = e.target.closest('[data-agregar]');
                if (agregar) {
                    const lista = document.querySelector('[data-lista="' + agregar.dataset.agregar + '"]');
                    const fila = lista.querySelector('.fila-lista').cloneNode(true);
                    fila.querySelector('input').value = '';
                    lista.append(fila);
                    fila.querySelector('input').focus();
                    return;
                }
                const quitar = e.target.closest('[data-quitar-fila]');
                if (quitar) {
                    const fila = quitar.closest('.fila-lista');
                    if (fila.parentNode.querySelectorAll('.fila-lista').length > 1) {
                        fila.remove();
                    } else {
                        fila.querySelector('input').value = '';
                    }
                }
            });

            document.getElementById('mas-beneficios').addEventListener('click', (e) => {
                const ocultas = document.querySelectorAll('#beneficios .fila-beneficio.hidden');
                [...ocultas].slice(0, 5).forEach(f => f.classList.remove('hidden'));
                if (ocultas.length <= 5) e.target.remove();
            });

            etiquetar();
        })();
    </script>
@endsection

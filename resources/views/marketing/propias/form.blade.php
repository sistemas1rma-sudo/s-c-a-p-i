@extends('layouts.app')

@php
    use App\Models\FichaMarketing;

    $esNueva = ! $ficha->exists;
    $siNo = FichaMarketing::OPCIONES_SI_NO;

    // [campo, etiqueta, tipo|opciones, ancho completo]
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
            ['telefono_contacto', 'Teléfono comercial (WhatsApp)', 'tel'],
            ['url_video', 'Enlace de video', 'url'],
            ['url_fotos', 'Enlace de fotos compartidas', 'url'],
            ['url_descripcion', 'Enlace de descripción', 'url'],
        ],
        '02 · Características' => [
            ['recamaras', 'Recámaras', 'integer'],
            ['banos', 'Baños', 'number'],
            ['estacionamientos', 'Estacionamientos', 'integer'],
            ['plantas', 'Plantas', 'integer'],
            ['terreno_m2', 'Terreno m²', 'number'],
            ['construccion_m2', 'Construcción m²', 'number'],
            ['condominio', 'Condominio', $siNo],
            ['amueblado', 'Amueblado', $siNo],
            ['acepta_mascotas', 'Acepta mascotas', $siNo],
            ['cupo_maximo', 'Cupo máximo', 'integer'],
            ['caracteristicas', 'Características (una por línea)', 'textarea', true],
            ['amenidades', 'Amenidades (una por línea)', 'textarea', true],
        ],
        '03 · Contrato y servicios' => [
            ['uso_inmueble', 'Uso del inmueble', 'text'],
            ['vigencia_minima', 'Vigencia mínima', 'text'],
            ['aval_sin_poliza', 'Aval sin póliza', $siNo],
            ['penalizacion_anticipada', 'Penalización anticipada', $siNo],
            ['forma_pago', 'Forma de pago', 'text'],
            ['plazo_gracia', 'Plazo de gracia', 'text'],
            ['poliza_juridica', 'Póliza jurídica', 'text'],
            ['facturacion', 'Facturación', $siNo],
            ['internet', 'Internet', 'text'],
            ['agua', 'Agua', 'text'],
            ['gas', 'Gas', 'text'],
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
            @unless($esNueva)
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('marketing.propias.imprimir', [$ficha, 'global']) }}" target="_blank" class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] font-bold text-xs px-4 py-2 rounded-lg shadow">📣 Ficha Global</a>
                    <a href="{{ route('marketing.propias.imprimir', [$ficha, 'tecnica']) }}" target="_blank" class="bg-[#1C2020] hover:bg-[#3D3839] text-[#CCB203] font-bold text-xs px-4 py-2 rounded-lg shadow">📐 Ficha Técnica</a>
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
                            @php [$campo, $etiqueta, $tipo] = $def; $completo = $def[3] ?? false; @endphp
                            <label class="block {{ $completo ? 'md:col-span-3' : '' }}">
                                <span class="block text-xs font-bold uppercase text-[#3D3839]">{{ $etiqueta }}</span>
                                @if(is_array($tipo))
                                    <select name="{{ $campo }}" class="{{ $input }}">
                                        @foreach($tipo as $opcion)
                                            <option value="{{ $opcion }}" @selected($valor($campo) === $opcion || ($valor($campo) === null && $loop->first))>{{ $opcion }}</option>
                                        @endforeach
                                    </select>
                                @elseif($tipo === 'textarea')
                                    <textarea name="{{ $campo }}" rows="5" class="{{ $input }}">{{ $valor($campo) }}</textarea>
                                @else
                                    <input
                                        name="{{ $campo }}"
                                        value="{{ $valor($campo) }}"
                                        type="{{ in_array($tipo, ['integer', 'number']) ? 'number' : $tipo }}"
                                        @if($tipo === 'integer') min="0" step="1" @elseif($tipo === 'number') min="0" step="any" @endif
                                        @if($tipo === 'url') placeholder="https://…" @endif
                                        @if($campo === 'nombre') required maxlength="255" @endif
                                        @if($campo === 'precio') required @endif
                                        class="{{ $input }}">
                                @endif
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- Beneficios de la ubicación -->
            <div class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm">
                <h3 class="text-sm font-bold uppercase text-[#1C2020] border-b-2 border-[#CCB203] pb-2 mb-1">04 · Beneficios de la ubicación</h3>
                <p class="text-xs text-stone-500 mb-4">Solo datos verificados. Las filas vacías no se guardan.</p>
                <div class="grid grid-cols-12 gap-2 text-[11px] font-bold uppercase text-[#3D3839] mb-1">
                    <span class="col-span-6">Lugar / vialidad</span><span class="col-span-3">Distancia</span><span class="col-span-3">Tiempo</span>
                </div>
                <div class="space-y-2">
                    @foreach($beneficios as $i => $b)
                        <div class="grid grid-cols-12 gap-2">
                            <input type="text" name="ben_lugar[]" value="{{ old("ben_lugar.$i", $b['lugar']) }}" placeholder="Ej. Autopista México–Querétaro 57" class="col-span-6 rounded-lg border border-stone-300 px-2.5 py-1.5 text-xs">
                            <input type="text" name="ben_km[]" value="{{ old("ben_km.$i", $b['km']) }}" placeholder="Ej. 2 km" class="col-span-3 rounded-lg border border-stone-300 px-2.5 py-1.5 text-xs">
                            <input type="text" name="ben_tiempo[]" value="{{ old("ben_tiempo.$i", $b['tiempo']) }}" placeholder="Ej. 5 min" class="col-span-3 rounded-lg border border-stone-300 px-2.5 py-1.5 text-xs">
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Fotografías -->
            <div class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm">
                <h3 class="text-sm font-bold uppercase text-[#1C2020] border-b-2 border-[#CCB203] pb-2 mb-1">05 · Fotografías originales</h3>
                <p class="text-xs text-stone-500 mb-4">La primera foto es la portada; la 2.ª y 3.ª aparecen en la Ficha Global. Las fotografías no se modifican.</p>

                @if(count($ficha->fotos ?? []))
                    <div id="fotos" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3 mb-5">
                        @foreach($ficha->fotosOrdenadas() as $i => $ruta)
                            <div class="foto rounded-lg border-2 p-1.5 text-center {{ $i === 0 ? 'border-[#CCB203]' : 'border-stone-200' }}">
                                <input type="hidden" name="orden[]" value="{{ $ruta }}">
                                <img src="{{ route('marketing.propias.foto', [$ficha, $i]) }}" alt="Foto {{ $i + 1 }}" class="w-full h-28 object-cover rounded">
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
                @endif

                <label class="block">
                    <span class="block text-xs font-bold uppercase text-[#3D3839]">Agregar fotografías (JPG, PNG o WEBP · máx. 10 MB c/u)</span>
                    <input type="file" name="fotos_nuevas[]" accept="image/jpeg,image/png,image/webp" multiple class="mt-1 text-xs">
                </label>

                <div class="mt-5 pt-4 border-t border-stone-200">
                    <span class="block text-xs font-bold uppercase text-[#3D3839]">Imagen del mapa de ubicación (opcional, para la Ficha Técnica)</span>
                    @if($ficha->foto_mapa)
                        <div class="mt-2 flex items-center gap-4">
                            <img src="{{ route('marketing.propias.mapa', $ficha) }}" alt="Mapa" class="h-24 rounded border border-stone-300">
                            <label class="flex items-center gap-1 text-xs text-red-700"><input type="checkbox" name="quitar_mapa" value="1"> Quitar mapa</label>
                        </div>
                    @endif
                    <input type="file" name="foto_mapa" accept="image/jpeg,image/png,image/webp" class="mt-2 text-xs">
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
        // Reordenar fotografías sin recargar: mueve la tarjeta y su input oculto "orden[]"
        document.getElementById('fotos')?.addEventListener('click', (e) => {
            const boton = e.target.closest('[data-mover]');
            if (!boton) return;
            const tarjeta = boton.closest('.foto');
            if (boton.dataset.mover === '-1' && tarjeta.previousElementSibling) {
                tarjeta.parentNode.insertBefore(tarjeta, tarjeta.previousElementSibling);
            } else if (boton.dataset.mover === '1' && tarjeta.nextElementSibling) {
                tarjeta.parentNode.insertBefore(tarjeta.nextElementSibling, tarjeta);
            }
        });
    </script>
@endsection

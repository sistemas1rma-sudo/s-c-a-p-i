@extends('layouts.app')

@section('title', 'Editar Fichas — ' . $expediente->inmueble_titulo)
@section('header_title', 'Configuración de Ficha Global y Ficha Técnica')

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('marketing.fichas.index') }}" class="text-xs font-bold text-[#1C2020] underline">← Volver al listado</a>
            <div class="flex gap-2">
                <a href="{{ route('marketing.fichas.pdf_global', $expediente->id) }}" class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] font-bold text-xs px-4 py-2 rounded-lg shadow">
                    📣 Descargar Ficha Global (PDF)
                </a>
                <a href="{{ route('marketing.fichas.pdf_tecnica', $expediente->id) }}" class="bg-[#1C2020] hover:bg-[#3D3839] text-[#CCB203] font-bold text-xs px-4 py-2 rounded-lg shadow">
                    📐 Descargar Ficha Técnica (PDF)
                </a>
            </div>
        </div>

        <form action="{{ route('marketing.fichas.update', $expediente->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- BLOQUE 1: DATOS COMERCIALES Y CARACTERÍSTICAS -->
            <div class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm">
                <h3 class="text-sm font-bold uppercase text-[#1C2020] border-b-2 border-[#CCB203] pb-2 mb-4">1. Encabezado y Características Destacadas (Ficha Global y Técnica)</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Título Comercial *</label>
                        <input type="text" name="inmueble_titulo" value="{{ old('inmueble_titulo', $expediente->inmueble_titulo) }}" required class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Precio Publicado (MXN) *</label>
                        <input type="number" step="0.01" name="precio_inmueble" value="{{ old('precio_inmueble', $expediente->precio_inmueble) }}" required class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Construcción (m²)</label>
                        <input type="number" step="0.01" name="superficie_construccion" value="{{ old('superficie_construccion', $expediente->superficie_construccion) }}" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Habitaciones</label>
                        <input type="number" name="habitaciones" value="{{ old('habitaciones', $expediente->habitaciones ?? 3) }}" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Baños</label>
                        <input type="text" name="banos" value="{{ old('banos', $expediente->banos ?? '1.5') }}" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Estacionamientos</label>
                        <input type="number" name="estacionamientos" value="{{ old('estacionamientos', $expediente->estacionamientos ?? 2) }}" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Icono Destacado 1</label>
                        <input type="text" name="destacado_1" value="{{ old('destacado_1', $expediente->destacado_1 ?? 'FRENTE AL PARQUE') }}" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Icono Destacado 2</label>
                        <input type="text" name="destacado_2" value="{{ old('destacado_2', $expediente->destacado_2 ?? 'COCINA EQUIPADA') }}" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Icono Destacado 3</label>
                        <input type="text" name="destacado_3" value="{{ old('destacado_3', $expediente->destacado_3 ?? 'PATIO TRASERO') }}" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Mantenimiento (MXN)</label>
                        <input type="number" step="0.01" name="costo_mantenimiento" value="{{ old('costo_mantenimiento', $expediente->costo_mantenimiento) }}" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">¿Acepta Mascotas?</label>
                        <input type="text" name="acepta_mascotas" value="{{ old('acepta_mascotas', $expediente->acepta_mascotas ?? 'SÍ (UNA PEQUEÑA)') }}" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">¿Acepta Niños?</label>
                        <input type="text" name="acepta_ninos" value="{{ old('acepta_ninos', $expediente->acepta_ninos ?? 'SÍ') }}" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Servicio de Agua</label>
                        <input type="text" name="servicio_agua" value="{{ old('servicio_agua', $expediente->servicio_agua) }}" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Servicio de Gas</label>
                        <input type="text" name="servicio_gas" value="{{ old('servicio_gas', $expediente->servicio_gas) }}" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>

                    <div class="md:col-span-4">
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Descripción Publicitaria (Copy para Ficha Técnica)</label>
                        <textarea name="descripcion_comercial" rows="4" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">{{ old('descripcion_comercial', $expediente->descripcion_comercial) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- BLOQUE 2: ENLACES INTERACTIVOS Y MULTIMEDIA (FICHA GLOBAL) -->
            <div class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm">
                <h3 class="text-sm font-bold uppercase text-[#1C2020] border-b-2 border-[#CCB203] pb-2 mb-4">2. Enlaces Interactivos y Fotografías</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Enlace Carpeta de Fotos (Drive / Web)</label>
                        <input type="url" name="url_fotos_drive" value="{{ old('url_fotos_drive', $expediente->url_fotos_drive) }}" placeholder="https://..." class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Enlace Recorrido Virtual 360°</label>
                        <input type="url" name="url_recorrido_360" value="{{ old('url_recorrido_360', $expediente->url_recorrido_360) }}" placeholder="https://..." class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Enlace Video YouTube</label>
                        <input type="url" name="url_youtube" value="{{ old('url_youtube', $expediente->url_youtube) }}" placeholder="https://youtube.com/..." class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Enlace Google Maps (Ubicación)</label>
                        <input type="url" name="url_google_maps" value="{{ old('url_google_maps', $expediente->url_google_maps) }}" placeholder="https://maps.app.goo.gl/..." class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Enlace Externo a Ficha Técnica (Opcional — si se deja vacío enlaza al PDF interno)</label>
                        <input type="url" name="url_ficha_tecnica" value="{{ old('url_ficha_tecnica', $expediente->url_ficha_tecnica) }}" placeholder="https://..." class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4 border-t border-stone-200">
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Foto Principal Fachada</label>
                        <input type="file" name="foto_portada" accept="image/*" class="mt-1 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Miniatura 1 (Fotos)</label>
                        <input type="file" name="foto_interior_1" accept="image/*" class="mt-1 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Miniatura 2 (Recorrido 360)</label>
                        <input type="file" name="foto_interior_2" accept="image/*" class="mt-1 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Miniatura 3 (Video YouTube)</label>
                        <input type="file" name="foto_interior_3" accept="image/*" class="mt-1 text-xs">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold uppercase text-[#3D3839]">Captura de Mapa Google Maps (Ficha Técnica)</label>
                        <input type="file" name="foto_mapa" accept="image/*" class="mt-1 text-xs">
                    </div>
                </div>
            </div>

            <!-- BLOQUE 3: BENEFICIOS DE LA UBICACIÓN (TABLA DE CERCANÍAS) -->
            <div class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm">
                <h3 class="text-sm font-bold uppercase text-[#1C2020] border-b-2 border-[#CCB203] pb-2 mb-4">3. Beneficios de la Ubicación (Distancias y Tiempos)</h3>
                <div class="space-y-2">
                    @for($i = 0; $i < 8; $i++)
                        @php $item = $beneficios[$i] ?? ['categoria' => 'VIALIDADES', 'lugar' => '', 'km' => '', 'tiempo' => '']; @endphp
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-2">
                            <select name="ben_categoria[]" class="rounded-lg border border-stone-300 px-2 py-1.5 text-xs">
                                <option value="VIALIDADES" {{ $item['categoria'] === 'VIALIDADES' ? 'selected' : '' }}>VIALIDADES</option>
                                <option value="EMPRESAS O PARQUES INDUSTRIALES" {{ $item['categoria'] === 'EMPRESAS O PARQUES INDUSTRIALES' ? 'selected' : '' }}>PARQUES INDUSTRIALES</option>
                                <option value="ESCUELAS" {{ $item['categoria'] === 'ESCUELAS' ? 'selected' : '' }}>ESCUELAS</option>
                                <option value="SUPERMERCADOS Y TIENDAS PEQUEÑAS" {{ $item['categoria'] === 'SUPERMERCADOS Y TIENDAS PEQUEÑAS' ? 'selected' : '' }}>SUPERMERCADOS / TIENDAS</option>
                            </select>
                            <input type="text" name="ben_lugar[]" value="{{ $item['lugar'] }}" placeholder="Ej. Avenida del Marqués" class="rounded-lg border border-stone-300 px-2.5 py-1.5 text-xs">
                            <input type="text" name="ben_km[]" value="{{ $item['km'] }}" placeholder="Ej. 1.5 KM" class="rounded-lg border border-stone-300 px-2.5 py-1.5 text-xs">
                            <input type="text" name="ben_tiempo[]" value="{{ $item['tiempo'] }}" placeholder="Ej. 4 MIN" class="rounded-lg border border-stone-300 px-2.5 py-1.5 text-xs">
                        </div>
                    @endfor
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] font-bold text-xs px-6 py-3 rounded-lg shadow transition">
                    Guardar Información y Actualizar Fichas ✓
                </button>
            </div>
        </form>
    </div>
@endsection
@extends('layouts.app')

@php
    /** @var \App\Models\Landing $landing */
    $esNueva = ! $landing->exists;
    $input = 'mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm bg-white';
    $etiqueta = 'block text-xs font-bold uppercase text-[#3D3839]';
    $valor = fn ($campo) => old($campo, $landing->{$campo});
    $caracteristicas = old('car_valor')
        ? array_map(null, old('car_valor', []), old('car_etiqueta', []))
        : ($landing->caracteristicas ?? []);
    $caracteristicas = count($caracteristicas) ? $caracteristicas : [['', '']];
    $amenidades = old('amenidades_lista', $landing->amenidades ?? []);
    $amenidades = count($amenidades) ? $amenidades : [''];
@endphp

@section('title', ($esNueva ? 'Nueva landing' : 'Landing — ' . $landing->nombre) . ' · RMA Landing Studio')
@section('header_title', $esNueva ? 'Nueva landing page' : 'Landing · ' . $landing->nombre)

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('marketing.landings.index') }}" class="text-xs font-bold text-[#1C2020] underline">← Volver a landings</a>
            @unless($esNueva)
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('marketing.landings.vista_previa', $landing) }}" target="_blank" class="bg-white border border-stone-300 hover:bg-stone-100 font-bold text-xs px-4 py-2 rounded-lg shadow">👁️ Vista previa</a>
                    @if($landing->publicada)
                        <a href="{{ $landing->urlPublica() }}" target="_blank" class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] font-bold text-xs px-4 py-2 rounded-lg shadow">🌐 Ver publicada</a>
                    @endif
                    <a href="{{ route('marketing.landings.exportar', $landing) }}" onclick="return confirm('El ZIP incluye la landing lista para Hostinger. Para que su formulario funcione, la landing quedará PUBLICADA en RMA360°. ¿Continuar?')" class="bg-[#1C2020] hover:bg-[#3D3839] text-[#CCB203] font-bold text-xs px-4 py-2 rounded-lg shadow">⬇️ Descargar ZIP (Hostinger)</a>
                    <form method="POST" action="{{ route('marketing.landings.duplicar', $landing) }}">
                        @csrf
                        <button class="bg-white border border-stone-300 hover:bg-stone-100 font-bold text-xs px-4 py-2 rounded-lg shadow">⧉ Duplicar</button>
                    </form>
                </div>
            @endunless
        </div>

        @unless($esNueva)
            <div class="mb-5 rounded-lg p-3 text-xs flex flex-wrap items-center gap-3 {{ $landing->publicada ? 'bg-emerald-50 border-l-4 border-emerald-600 text-emerald-900' : 'bg-stone-100 border-l-4 border-stone-400 text-stone-700' }}">
                @if($landing->publicada)
                    <strong>Publicada</strong>
                    <a href="{{ $landing->urlPublica() }}" target="_blank" class="underline break-all">{{ $landing->urlPublica() }}</a>
                    <button type="button" class="ml-auto font-bold underline" onclick="navigator.clipboard.writeText(@js($landing->urlPublica())); this.textContent='¡Copiado!'">Copiar enlace</button>
                @else
                    <strong>Borrador</strong> · no es visible para el público hasta que la publiques.
                @endif
            </div>
        @endunless
        @if($landing->ficha)
            <p class="mb-5 text-xs text-stone-500">Creada a partir de la ficha propia <a class="underline font-bold" href="{{ route('marketing.propias.edit', $landing->ficha) }}">FM-{{ $landing->ficha->id }} · {{ $landing->ficha->nombre }}</a>.</p>
        @endif

        @if($errors->any())
            <div class="mb-5 bg-red-50 border-l-4 border-red-600 text-red-800 p-4 rounded-r-lg text-sm shadow-sm">
                <p class="font-bold mb-1">Revisa los siguientes campos:</p>
                <ul class="list-disc pl-5 text-xs space-y-0.5">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $esNueva ? route('marketing.landings.store') : route('marketing.landings.update', $landing) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @unless($esNueva) @method('PUT') @endunless

            <div class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm">
                <h3 class="text-sm font-bold uppercase text-[#1C2020] border-b-2 border-[#CCB203] pb-2 mb-4">01 · Datos generales</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <label class="block md:col-span-2"><span class="{{ $etiqueta }}">Nombre del inmueble *</span>
                        <input name="nombre" value="{{ $valor('nombre') }}" required maxlength="255" class="{{ $input }}" placeholder="Zibatá · Iolita II"></label>
                    <label class="block"><span class="{{ $etiqueta }}">URL · identificador único *</span>
                        <div class="mt-1 flex items-center rounded-lg border border-stone-300 bg-stone-50 text-sm overflow-hidden">
                            <span class="px-2 text-stone-500 text-xs whitespace-nowrap">/p/</span>
                            <input name="slug" value="{{ $valor('slug') }}" required pattern="[a-z0-9][a-z0-9\-]{0,79}" class="flex-1 px-2 py-2 bg-white outline-none" placeholder="zibata-iolita">
                        </div></label>
                    <label class="block"><span class="{{ $etiqueta }}">Título principal *</span>
                        <input name="titulo" value="{{ $valor('titulo') }}" required maxlength="120" class="{{ $input }}" placeholder="Casa en renta"></label>
                    <label class="block"><span class="{{ $etiqueta }}">Modelo / categoría</span>
                        <input name="modelo" value="{{ $valor('modelo') }}" maxlength="120" class="{{ $input }}" placeholder="Galeta"></label>
                    <label class="block"><span class="{{ $etiqueta }}">Ubicación *</span>
                        <input name="ubicacion" value="{{ $valor('ubicacion') }}" required maxlength="255" class="{{ $input }}" placeholder="El Marqués, Querétaro"></label>
                    <label class="block"><span class="{{ $etiqueta }}">Zona</span>
                        <input name="zona" value="{{ $valor('zona') }}" maxlength="120" class="{{ $input }}" placeholder="Zibatá"></label>
                    <label class="block"><span class="{{ $etiqueta }}">Renta mensual MXN</span>
                        <input name="renta" type="number" min="0" step="any" value="{{ $valor('renta') }}" class="{{ $input }}"></label>
                    <label class="block"><span class="{{ $etiqueta }}">Venta MXN</span>
                        <input name="venta" type="number" min="0" step="any" value="{{ $valor('venta') }}" class="{{ $input }}"></label>
                    <label class="block md:col-span-3"><span class="{{ $etiqueta }}">Nota bajo el precio (opcional)</span>
                        <input name="nota_precio" value="{{ $valor('nota_precio') }}" maxlength="120" class="{{ $input }}" placeholder="Incluye mantenimiento"></label>
                </div>
                <p class="mt-2 text-[11px] text-stone-500">Si capturas renta y venta, la página muestra la renta como precio principal y la venta debajo. Sin precio, se muestra “Consultar”.</p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm">
                <h3 class="text-sm font-bold uppercase text-[#1C2020] border-b-2 border-[#CCB203] pb-2 mb-4">02 · Descripción, características y amenidades</h3>
                <label class="block"><span class="{{ $etiqueta }}">Descripción * (separa los párrafos con una línea en blanco)</span>
                    <textarea name="descripcion" rows="6" required maxlength="5000" class="{{ $input }}">{{ $valor('descripcion') }}</textarea></label>

                <div class="mt-5">
                    <span class="{{ $etiqueta }}">Características (tarjetas con ícono · máx. 12)</span>
                    <datalist id="etiquetas-caracteristicas">
                        @foreach(['Terreno', 'Construcción', 'Habitaciones', 'Baños', 'Estacionamientos', 'Plantas', 'Espacio interior', 'Exterior', 'Amueblado', 'Mascotas'] as $op)<option value="{{ $op }}">@endforeach
                    </datalist>
                    <div class="lista mt-1 grid grid-cols-1 md:grid-cols-2 gap-2" data-lista="caracteristicas">
                        @foreach($caracteristicas as [$v, $k])
                            <div class="fila-lista flex gap-2">
                                <input name="car_valor[]" value="{{ $v }}" maxlength="40" placeholder="Valor: 3 · 105 m²" class="{{ $input }} mt-0 w-2/5">
                                <input name="car_etiqueta[]" value="{{ $k }}" list="etiquetas-caracteristicas" maxlength="40" placeholder="Etiqueta: Habitaciones" class="{{ $input }} mt-0 flex-1">
                                <button type="button" data-quitar-fila class="px-3 rounded-lg border border-stone-300 text-red-700 hover:bg-red-50" title="Quitar">✕</button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" data-agregar="caracteristicas" class="mt-2 text-xs font-bold text-[#1C2020] underline">+ Agregar característica</button>
                </div>

                <div class="mt-5">
                    <span class="{{ $etiqueta }}">Amenidades</span>
                    <datalist id="opciones-amenidades">
                        @foreach(config('rma.opciones_amenidades', []) as $op)<option value="{{ $op }}">@endforeach
                    </datalist>
                    <div class="lista mt-1 grid grid-cols-1 md:grid-cols-2 gap-2" data-lista="amenidades">
                        @foreach($amenidades as $a)
                            <div class="fila-lista flex gap-2">
                                <input name="amenidades_lista[]" value="{{ $a }}" list="opciones-amenidades" maxlength="120" placeholder="Elige de la lista o escribe…" class="{{ $input }} mt-0 flex-1">
                                <button type="button" data-quitar-fila class="px-3 rounded-lg border border-stone-300 text-red-700 hover:bg-red-50" title="Quitar">✕</button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" data-agregar="amenidades" class="mt-2 text-xs font-bold text-[#1C2020] underline">+ Agregar amenidad</button>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm">
                <h3 class="text-sm font-bold uppercase text-[#1C2020] border-b-2 border-[#CCB203] pb-2 mb-1">03 · Fotografías</h3>
                @include('marketing._fotos_editor', [
                    'fotos' => array_map(fn ($r) => ['ruta' => $r, 'url' => $landing->urlArchivo($r)], $landing->fotosOrdenadas()),
                    'usos' => App\Models\Landing::USO_FOTOS,
                    'respaldo' => 'Galería',
                    'ayuda' => 'La foto #1 abre el carrusel; todas aparecen en la galería en este orden. Arrastra las fotos o usa ← → o “Portada” para cambiar el orden.',
                ])
            </div>

            <div class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm">
                <h3 class="text-sm font-bold uppercase text-[#1C2020] border-b-2 border-[#CCB203] pb-2 mb-1">04 · Documentos para descargar</h3>
                <p class="text-xs text-stone-500 mb-4">Sube la Ficha Técnica y la Ficha Global en PDF. Puedes descargarlas con el botón <strong>Guardar</strong> de la ficha propia{{ $landing->ficha ? '' : '' }}.@if($landing->ficha) <a class="underline" target="_blank" href="{{ route('marketing.propias.imprimir', [$landing->ficha, 'tecnica']) }}">Abrir Ficha Técnica</a> · <a class="underline" target="_blank" href="{{ route('marketing.propias.imprimir', [$landing->ficha, 'global']) }}">Abrir Ficha Global</a>@endif</p>
                <div class="grid md:grid-cols-2 gap-4">
                    @foreach(['pdf_tecnica' => '📐 Ficha Técnica (PDF)', 'pdf_global' => '📣 Ficha Global (PDF)'] as $campo => $texto)
                        <div class="rounded-lg border border-stone-300 p-3">
                            <span class="{{ $etiqueta }}">{{ $texto }}</span>
                            @if($landing->{$campo})
                                <div class="mt-2 flex items-center gap-3 text-xs">
                                    <a href="{{ $landing->urlArchivo($landing->{$campo}) }}" target="_blank" class="underline font-bold">Ver PDF cargado</a>
                                    <label class="flex items-center gap-1 text-red-700"><input type="checkbox" name="quitar_{{ $campo }}" value="1"> Quitar</label>
                                </div>
                            @endif
                            <input type="file" name="{{ $campo }}" accept="application/pdf" class="mt-2 text-xs">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm">
                <h3 class="text-sm font-bold uppercase text-[#1C2020] border-b-2 border-[#CCB203] pb-2 mb-4">05 · Contacto, video y medición</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="block"><span class="{{ $etiqueta }}">WhatsApp con código de país *</span>
                        <input name="whatsapp" value="{{ $valor('whatsapp') }}" required inputmode="numeric" class="{{ $input }}" placeholder="524421234567"></label>
                    <label class="block"><span class="{{ $etiqueta }}">Video de YouTube (enlace o ID)</span>
                        <input name="video" value="{{ old('video', $landing->video ? 'https://youtu.be/' . $landing->video : '') }}" class="{{ $input }}" placeholder="https://youtube.com/shorts/…"></label>
                    <label class="block"><span class="{{ $etiqueta }}">Google Maps (enlace https)</span>
                        <input name="mapa_url" type="url" value="{{ $valor('mapa_url') }}" class="{{ $input }}" placeholder="https://maps.app.goo.gl/…"></label>
                    <label class="block"><span class="{{ $etiqueta }}">ID del píxel de Meta (opcional)</span>
                        <input name="pixel" value="{{ $valor('pixel') }}" inputmode="numeric" class="{{ $input }}" placeholder="1483566217293052"></label>
                </div>
                <p class="mt-2 text-[11px] text-stone-500">El píxel solo se activa si el visitante acepta las cookies de medición. Verifica el aviso de privacidad antes de usarlo en anuncios.</p>
            </div>

            <div class="flex flex-wrap justify-between items-center gap-3">
                <span class="text-xs text-stone-500">* Campos obligatorios · para publicar se necesita al menos una foto</span>
                <div class="flex flex-wrap gap-2">
                    <button type="submit" name="accion" value="borrador" class="bg-white border border-stone-300 hover:bg-stone-100 text-[#1C2020] font-bold text-xs px-5 py-3 rounded-lg shadow">Guardar borrador</button>
                    <button type="submit" name="accion" value="publicar" data-principal class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] font-bold text-xs px-6 py-3 rounded-lg shadow">{{ $landing->publicada ? 'Actualizar publicación ✓' : 'Publicar ✓' }}</button>
                </div>
            </div>
        </form>

        @unless($esNueva)
            <form method="POST" action="{{ route('marketing.landings.destroy', $landing) }}" class="mt-8 text-right"
                  onsubmit="return confirm('¿Eliminar esta landing y sus archivos? Su URL dejará de funcionar. Los prospectos se conservan.')">
                @csrf
                @method('DELETE')
                <button class="text-xs font-bold text-red-700 underline">Eliminar landing</button>
            </form>
        @endunless
    </div>

    <script>
        // Listas con filas (características y amenidades): agregar / quitar
        document.addEventListener('click', (e) => {
            const agregar = e.target.closest('[data-agregar]');
            if (agregar) {
                const lista = document.querySelector('[data-lista="' + agregar.dataset.agregar + '"]');
                if (agregar.dataset.agregar === 'caracteristicas' && lista.children.length >= 12) return;
                const fila = lista.querySelector('.fila-lista').cloneNode(true);
                fila.querySelectorAll('input').forEach(i => i.value = '');
                lista.append(fila);
                fila.querySelector('input').focus();
                return;
            }
            const quitar = e.target.closest('[data-quitar-fila]');
            if (quitar) {
                const fila = quitar.closest('.fila-lista');
                if (fila.parentNode.querySelectorAll('.fila-lista').length > 1) fila.remove();
                else fila.querySelectorAll('input').forEach(i => i.value = '');
            }
        });
        // Sugerir la URL a partir del nombre mientras la URL esté vacía
        const nombre = document.querySelector('input[name=nombre]'), slug = document.querySelector('input[name=slug]');
        nombre?.addEventListener('input', () => {
            if (slug.dataset.tocado) return;
            slug.value = nombre.value.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase()
                .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 80);
        });
        slug?.addEventListener('input', () => slug.dataset.tocado = '1');
        if (slug?.value) slug.dataset.tocado = '1';
    </script>
@endsection

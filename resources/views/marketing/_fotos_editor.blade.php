{{--
    Editor de fotografías compartido (fichas propias y landings).
    Parámetros:
      $fotos     array de ['ruta' => ..., 'url' => ...] en orden (la primera es la portada)
      $usos      array índice => texto de dónde se usa la foto (p. ej. [0 => 'Portada'])
      $respaldo  texto para las fotos sin uso específico
      $ayuda     texto de ayuda opcional
--}}
<p class="text-xs text-stone-500 mb-4">{{ $ayuda ?? 'Arrastra las fotos o usa ← → o “Portada” para cambiar el orden; las etiquetas se actualizan al momento.' }} Las fotos muy pesadas se reducen automáticamente (máx. 2400 px) y las HEIC de iPhone se convierten a JPG antes de subirlas.</p>

<div id="fotos" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3 mb-5"
     data-usos='@json((object) $usos)' data-respaldo="{{ $respaldo }}"
     data-limite-envio="{{ (int) \App\Support\LimitesSubida::porEnvio() }}">
    @foreach($fotos as $i => $foto)
        <div class="foto rounded-lg border-2 p-1.5 text-center border-stone-200" data-existente="1">
            <div class="etiqueta mb-1 rounded px-1 py-0.5 text-[10px] font-bold leading-tight"></div>
            <input type="hidden" name="orden[]" value="{{ $foto['ruta'] }}">
            <img src="{{ $foto['url'] }}" alt="Foto {{ $i + 1 }}" class="w-full h-28 object-cover rounded">
            <label class="mt-1 flex items-center justify-center gap-1 text-[11px] font-bold">
                <input type="radio" name="portada" value="{{ $foto['ruta'] }}" @checked($i === 0)> Portada
            </label>
            <div class="mt-1 flex justify-center gap-1">
                <button type="button" data-mover="-1" class="px-2 py-0.5 text-xs rounded bg-stone-100 hover:bg-stone-200" title="Mover antes">←</button>
                <button type="button" data-mover="1" class="px-2 py-0.5 text-xs rounded bg-stone-100 hover:bg-stone-200" title="Mover después">→</button>
            </div>
            <label class="mt-1 flex items-center justify-center gap-1 text-[11px] text-red-700">
                <input type="checkbox" name="quitar[]" value="{{ $foto['ruta'] }}"> Quitar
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

@once
    @push('scripts')
        @include('marketing._rma_imagenes_script')
        <script src="{{ asset('js/fotos-editor.js') }}"></script>
    @endpush
@endonce

@extends('layouts.app')

@section('title', 'Landing Pages — Marketing RMA')
@section('header_title', 'Landing Pages de propiedades')

@section('content')
    <div class="grid lg:grid-cols-3 gap-5 mb-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-stone-300 shadow-sm p-5">
            <h3 class="text-sm font-bold uppercase text-[#1C2020] border-b-2 border-[#CCB203] pb-2 mb-3">Crear landing desde una ficha propia</h3>
            <p class="text-xs text-stone-500 mb-3">Copia nombre, precio, descripción, características, amenidades, video, mapa, WhatsApp y las fotos de la ficha. Queda en borrador para que la revises.</p>
            @if($fichas->isEmpty())
                <p class="text-xs text-stone-500">Aún no hay fichas propias. <a class="underline font-bold" href="{{ route('marketing.propias.create') }}">Crea una ficha</a> o empieza una landing en blanco.</p>
            @else
                <form method="POST" id="form-desde-ficha" class="flex flex-wrap gap-2 items-center"
                      onsubmit="this.action = this.dataset.base.replace('__ID__', this.ficha.value)"
                      data-base="{{ route('marketing.landings.desde_ficha', '__ID__') }}">
                    @csrf
                    <select name="ficha" required class="rounded-lg border border-stone-300 px-3 py-2 text-sm min-w-[260px]">
                        @foreach($fichas as $f)
                            <option value="{{ $f->id }}">FM-{{ $f->id }} · {{ $f->nombre }}{{ $f->zona ? ' · ' . $f->zona : '' }}</option>
                        @endforeach
                    </select>
                    <button class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] text-xs font-bold px-4 py-2.5 rounded-lg">🏷️ Crear desde ficha</button>
                </form>
            @endif
        </div>
        <div class="bg-[#1C2020] text-white rounded-xl border-b-4 border-[#CCB203] shadow-sm p-5 flex flex-col gap-2 justify-center">
            <a href="{{ route('marketing.landings.create') }}" class="bg-white hover:bg-amber-50 text-[#1C2020] text-xs font-bold px-4 py-2.5 rounded-lg text-center">➕ Nueva landing en blanco</a>
            <a href="{{ route('marketing.landings.prospectos') }}" class="bg-[#3D3839] hover:bg-[#4a4546] text-white text-xs font-bold px-4 py-2.5 rounded-lg text-center">📇 Ver prospectos</a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-stone-300 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-[#1C2020] text-white border-b-4 border-[#CCB203] flex flex-wrap gap-3 justify-between items-center">
            <div>
                <h3 class="font-bold text-base">Landings</h3>
                <p class="text-xs text-[#B8AD62]">Se publican en {{ url('/p') }}/<em>identificador</em></p>
            </div>
            <form method="GET" action="{{ route('marketing.landings.index') }}">
                <input type="search" name="q" value="{{ $buscar }}" placeholder="Buscar nombre, URL o zona…" class="rounded-lg px-3 py-2 text-xs text-[#1C2020] w-64">
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#DEE0E1]/60 text-[#1C2020] text-xs uppercase border-b border-stone-300">
                    <tr>
                        <th class="px-6 py-3">Propiedad</th>
                        <th class="px-6 py-3">Estado</th>
                        <th class="px-6 py-3">Prospectos</th>
                        <th class="px-6 py-3">Actualizada</th>
                        <th class="px-6 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse($landings as $l)
                        <tr class="hover:bg-stone-50">
                            <td class="px-6 py-4">
                                <p class="font-bold text-[#1C2020]">{{ $l->nombre }}</p>
                                <p class="text-xs text-[#3D3839]">/p/{{ $l->slug }} · {{ $l->titulo }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if($l->publicada)
                                    <span class="px-2 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">Publicada</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-[11px] font-bold bg-stone-200 text-stone-700">Borrador</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <a class="underline font-bold" href="{{ route('marketing.landings.prospectos', ['landing' => $l->id]) }}">{{ $l->prospectos_count }}</a>
                            </td>
                            <td class="px-6 py-4 text-xs text-stone-500">{{ $l->updated_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex flex-wrap justify-end gap-1.5">
                                    <a href="{{ route('marketing.landings.edit', $l) }}" class="bg-[#3D3839] hover:bg-[#1C2020] text-white text-xs font-bold px-3 py-1.5 rounded-lg">✏️ Editar</a>
                                    <a href="{{ $l->publicada ? $l->urlPublica() : route('marketing.landings.vista_previa', $l) }}" target="_blank" class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] text-xs font-bold px-3 py-1.5 rounded-lg">{{ $l->publicada ? '🌐 Ver' : '👁️ Vista previa' }}</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-10 text-center text-stone-500">
                            {{ $buscar !== '' ? 'No hay landings que coincidan con “' . $buscar . '”.' : 'Aún no hay landings. Crea la primera desde una ficha propia o en blanco.' }}
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($landings->hasPages())
            <div class="px-6 py-4 border-t border-stone-200">{{ $landings->links() }}</div>
        @endif
    </div>
@endsection

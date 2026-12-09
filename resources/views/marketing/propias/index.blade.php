@extends('layouts.app')

@section('title', 'Fichas Propias — Marketing RMA')
@section('header_title', 'Fichas Propias de Marketing')

@section('content')
    <div class="bg-white rounded-xl border border-stone-300 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-[#1C2020] text-white border-b-4 border-[#CCB203] flex flex-wrap gap-3 justify-between items-center">
            <div>
                <h3 class="font-bold text-base">Propiedades capturadas por Marketing</h3>
                <p class="text-xs text-[#B8AD62]">Se guardan aparte de los expedientes de Asesores y Administración.</p>
            </div>
            <div class="flex flex-wrap gap-2 items-center">
                <form method="GET" action="{{ route('marketing.propias.index') }}">
                    <input type="search" name="q" value="{{ $buscar }}" placeholder="Buscar nombre, zona o domicilio…"
                           class="rounded-lg px-3 py-2 text-xs text-[#1C2020] w-64">
                </form>
                <a href="{{ route('marketing.propias.create', ['molde' => 1]) }}" class="bg-white hover:bg-amber-50 text-[#1C2020] text-xs font-bold px-4 py-2 rounded-lg transition">📋 Nueva con molde</a>
                <a href="{{ route('marketing.propias.create') }}" class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] text-xs font-bold px-4 py-2 rounded-lg transition">
                    ➕ Nueva ficha
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#DEE0E1]/60 text-[#1C2020] text-xs uppercase border-b border-stone-300">
                    <tr>
                        <th class="px-6 py-3">Folio</th>
                        <th class="px-6 py-3">Propiedad</th>
                        <th class="px-6 py-3">Precio</th>
                        <th class="px-6 py-3">Fotos</th>
                        <th class="px-6 py-3">Capturó / Actualizado</th>
                        <th class="px-6 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse($fichas as $ficha)
                        <tr class="hover:bg-stone-50">
                            <td class="px-6 py-4 font-bold text-[#1C2020] whitespace-nowrap">FM-{{ $ficha->id }}</td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-[#1C2020]">{{ $ficha->nombre }}</p>
                                <p class="text-xs text-[#3D3839]">{{ $ficha->tipo_inmueble }} en {{ mb_strtolower($ficha->operacion) }} · {{ $ficha->zona ?: 'Zona por confirmar' }}</p>
                            </td>
                            <td class="px-6 py-4 font-bold text-[#1C2020] whitespace-nowrap">${{ $ficha->precioFormateado() }}</td>
                            <td class="px-6 py-4 text-xs">{{ count($ficha->fotos ?? []) }}</td>
                            <td class="px-6 py-4 text-xs">
                                {{ $ficha->autor->name ?? 'N/A' }}<br>
                                <span class="text-stone-500">{{ $ficha->updated_at?->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex flex-wrap justify-end gap-1.5">
                                    <a href="{{ route('marketing.propias.edit', $ficha) }}" class="bg-[#3D3839] hover:bg-[#1C2020] text-white text-xs font-bold px-3 py-1.5 rounded-lg transition">✏️ Editar</a>
                                    <a href="{{ route('marketing.propias.imprimir', [$ficha, 'global']) }}" target="_blank" class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] text-xs font-bold px-3 py-1.5 rounded-lg transition">📣 Ficha Global</a>
                                    <a href="{{ route('marketing.propias.imprimir', [$ficha, 'tecnica']) }}" target="_blank" class="bg-[#1C2020] hover:bg-[#3D3839] text-[#CCB203] text-xs font-bold px-3 py-1.5 rounded-lg transition">📐 Ficha Técnica</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-stone-500">
                                @if($buscar !== '')
                                    No hay fichas que coincidan con “{{ $buscar }}”.
                                @else
                                    Aún no hay fichas propias. Crea la primera con <a href="{{ route('marketing.propias.create') }}" class="underline font-bold">Nueva ficha</a>.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($fichas->hasPages())
            <div class="px-6 py-4 border-t border-stone-200">{{ $fichas->links() }}</div>
        @endif
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Prospectos de landings — RMA Landing Studio')
@section('header_title', 'Prospectos de landing pages')

@section('content')
    <div class="bg-white rounded-xl border border-stone-300 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-[#1C2020] text-white border-b-4 border-[#CCB203] flex flex-wrap gap-3 justify-between items-center">
            <div>
                <h3 class="font-bold text-base">Prospectos</h3>
                <p class="text-xs text-[#B8AD62]">Histórico del formulario anterior (desactivado). Los nuevos interesados llegan por WhatsApp y se registran en IncrementaCRM.</p>
            </div>
            <div class="flex flex-wrap gap-2 items-center">
                <form method="GET" action="{{ route('marketing.landings.prospectos') }}">
                    <select name="landing" onchange="this.form.submit()" class="rounded-lg px-3 py-2 text-xs text-[#1C2020]">
                        <option value="">Todas las landings</option>
                        @foreach($landings as $l)
                            <option value="{{ $l->id }}" @selected((string) $filtro === (string) $l->id)>{{ $l->nombre }} (/p/{{ $l->slug }})</option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('marketing.landings.prospectos_csv', array_filter(['landing' => $filtro])) }}" class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] text-xs font-bold px-4 py-2 rounded-lg">⬇️ Descargar CSV</a>
                <a href="{{ route('marketing.landings.index') }}" class="bg-[#3D3839] hover:bg-[#4a4546] text-white text-xs font-bold px-4 py-2 rounded-lg">← Landings</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#DEE0E1]/60 text-[#1C2020] text-xs uppercase border-b border-stone-300">
                    <tr>
                        <th class="px-6 py-3">Fecha</th>
                        <th class="px-6 py-3">Landing</th>
                        <th class="px-6 py-3">Nombre</th>
                        <th class="px-6 py-3">WhatsApp</th>
                        <th class="px-6 py-3">Correo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse($prospectos as $p)
                        <tr class="hover:bg-stone-50">
                            <td class="px-6 py-3 text-xs whitespace-nowrap">{{ $p->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-3 text-xs">{{ $p->landing?->nombre ?? $p->landing_slug }}</td>
                            <td class="px-6 py-3 font-bold text-[#1C2020]">{{ $p->nombre }} {{ $p->apellidos }}</td>
                            <td class="px-6 py-3 text-xs"><a class="underline" target="_blank" href="https://wa.me/{{ strlen($p->telefono) === 10 ? '52' . $p->telefono : $p->telefono }}">{{ $p->telefono }}</a></td>
                            <td class="px-6 py-3 text-xs"><a class="underline" href="mailto:{{ $p->email }}">{{ $p->email }}</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-10 text-center text-stone-500">Aún no hay prospectos{{ $filtro ? ' para esta landing' : '' }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($prospectos->hasPages())
            <div class="px-6 py-4 border-t border-stone-200">{{ $prospectos->links() }}</div>
        @endif
    </div>
@endsection

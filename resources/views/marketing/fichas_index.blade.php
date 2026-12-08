@extends('layouts.app')

@section('title', 'Fichas Comerciales — Marketing RMA')
@section('header_title', 'Generador de Fichas Globales y Técnicas (Marketing)')

@section('content')
    <div class="bg-white rounded-xl border border-stone-300 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-[#1C2020] text-white border-b-4 border-[#CCB203] flex justify-between items-center">
            <div>
                <h3 class="font-bold text-base">Propiedades Captadas por Asesores</h3>
                <p class="text-xs text-[#B8AD62]">Completa los enlaces multimedia, fotos y cercanías para generar la Ficha Global y la Ficha Técnica.</p>
            </div>
            <a href="{{ route('marketing.propias.create') }}" class="shrink-0 bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] text-xs font-bold px-4 py-2 rounded-lg transition">
                ➕ Nueva ficha sin expediente
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#DEE0E1]/60 text-[#1C2020] text-xs uppercase border-b border-stone-300">
                    <tr>
                        <th class="px-6 py-3">Folio / CRM</th>
                        <th class="px-6 py-3">Inmueble / Operación</th>
                        <th class="px-6 py-3">Precio</th>
                        <th class="px-6 py-3">Asesor</th>
                        <th class="px-6 py-3 text-right">Acciones de Marketing</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse($expedientes as $exp)
                        <tr class="hover:bg-stone-50">
                            <td class="px-6 py-4 font-bold text-[#1C2020]">{{ $exp->folio_crm ?? 'EXP-' . $exp->id }}</td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-[#1C2020]">{{ $exp->inmueble_titulo }}</p>
                                <p class="text-xs text-[#3D3839]">{{ $exp->inmueble_direccion }}</p>
                            </td>
                            <td class="px-6 py-4 font-bold text-[#1C2020]">${{ number_format($exp->precio_inmueble, 2) }}</td>
                            <td class="px-6 py-4 text-xs">{{ $exp->asesor->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('marketing.fichas.edit', $exp->id) }}" class="inline-block bg-[#3D3839] hover:bg-[#1C2020] text-white text-xs font-bold px-3 py-1.5 rounded-lg transition">
                                    ✏️ Editar Datos MKT
                                </a>
                                <a href="{{ route('marketing.fichas.pdf_global', $exp->id) }}" class="inline-block bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] text-xs font-bold px-3 py-1.5 rounded-lg transition">
                                    📣 Ficha Global
                                </a>
                                <a href="{{ route('marketing.fichas.pdf_tecnica', $exp->id) }}" class="inline-block bg-[#1C2020] hover:bg-[#3D3839] text-[#CCB203] text-xs font-bold px-3 py-1.5 rounded-lg transition">
                                    📐 Ficha Técnica
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-stone-500">
                                Aún no hay propiedades captadas en el sistema.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
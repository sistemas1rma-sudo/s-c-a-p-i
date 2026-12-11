@extends('layouts.app')

@section('title', 'Expedientes — RMA360°')
@section('header_title', 'Gestión de Expedientes Inmobiliarios')

@section('content')
    <div class="bg-white rounded-xl border border-stone-300 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-[#3D3839] text-white flex justify-between items-center">
            <div>
                <h3 class="font-bold text-base">Listado General de Expedientes</h3>
                <p class="text-xs text-[#DEE0E1]">Control centralizado de documentación por cliente y operación</p>
            </div>
            <a href="{{ route('expedientes.create') }}" class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] text-xs font-bold px-4 py-2.5 rounded-lg transition shadow">
                + Nuevo Expediente
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#DEE0E1]/60 text-[#1C2020] text-xs uppercase border-b border-stone-300">
                    <tr>
                        <th class="px-6 py-3">Folio / CRM</th>
                        <th class="px-6 py-3">Operación</th>
                        <th class="px-6 py-3">Cliente / Inmueble</th>
                        <th class="px-6 py-3">Asesor</th>
                        <th class="px-6 py-3">Precio</th>
                        <th class="px-6 py-3">Estatus</th>
                        <th class="px-6 py-3 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse($expedientes as $exp)
                        <tr class="hover:bg-stone-50">
                            <td class="px-6 py-4 font-bold text-[#1C2020]">{{ $exp->folio_crm ?? 'EXP-' . $exp->id }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-bold rounded bg-[#1C2020] text-[#CCB203] uppercase">
                                    {{ str_replace('_', ' ', $exp->tipo_operacion) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-[#1C2020]">{{ $exp->cliente_nombre }}</p>
                                <p class="text-xs text-[#3D3839]">{{ $exp->inmueble_titulo }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs">{{ $exp->asesor->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-xs font-bold text-[#1C2020]">${{ number_format($exp->precio_inmueble, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-[#DEE0E1] text-[#1C2020] uppercase">
                                    {{ str_replace('_', ' ', $exp->estatus) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('expedientes.show', $exp->id) }}" class="inline-block bg-[#3D3839] hover:bg-[#1C2020] text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                    Abrir Checklist →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-stone-500">
                                No hay expedientes registrados todavía.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
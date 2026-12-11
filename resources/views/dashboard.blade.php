@extends('layouts.app')

@section('title', 'Tablero Principal — RMA360°')
@section('header_title', 'Resumen Operativo — ' . ucfirst($user->rol))

@section('content')
    <!-- Tarjetas KPI -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
        @if($user->puedeOperarExpedientes())
            <div class="bg-white p-5 rounded-xl border border-stone-300 shadow-sm border-t-4 border-t-[#1C2020]">
                <p class="text-xs font-bold text-[#3D3839] uppercase">Expedientes Totales</p>
                <p class="text-3xl font-extrabold text-[#1C2020] mt-1">{{ $stats['total_expedientes'] }}</p>
                <p class="text-xs text-[#3D3839] mt-1">{{ $stats['en_integracion'] }} en integración</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-stone-300 shadow-sm border-t-4 border-t-[#CCB203]">
                <p class="text-xs font-bold text-[#3D3839] uppercase">En Revisión Admin</p>
                <p class="text-3xl font-extrabold text-[#CCB203] mt-1">{{ $stats['en_revision'] }}</p>
                <p class="text-xs text-red-600 font-semibold mt-1">{{ $stats['con_observaciones'] }} con observaciones</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-stone-300 shadow-sm border-t-4 border-t-emerald-600">
                <p class="text-xs font-bold text-[#3D3839] uppercase">Listos / Con Contrato</p>
                <p class="text-3xl font-extrabold text-emerald-700 mt-1">{{ $stats['listos_contrato'] }}</p>
                <p class="text-xs text-[#3D3839] mt-1">Validados por Titulación</p>
            </div>
        @endif

        @if($user->puedeOperarMarketing())
            <div class="bg-white p-5 rounded-xl border border-stone-300 shadow-sm border-t-4 border-t-[#B8AD62]">
                <p class="text-xs font-bold text-[#3D3839] uppercase">Cartera Activa / Leads</p>
                <p class="text-3xl font-extrabold text-[#1C2020] mt-1">{{ $stats['inmuebles_activos'] }} <span class="text-base font-normal text-[#3D3839]">prop.</span></p>
                <p class="text-xs text-emerald-700 font-semibold mt-1">{{ $stats['zonas_activas'] }} zonas · {{ $stats['leads_totales'] }} leads</p>
            </div>
        @endif
    </div>

    <!-- Tabla de Expedientes Recientes -->
    @if($user->puedeOperarExpedientes())
        <div class="bg-white rounded-xl border border-stone-300 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-[#3D3839] text-white flex justify-between items-center">
                <h3 class="font-bold text-base">Expedientes Recientes</h3>
                <a href="{{ route('expedientes.create') }}" class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] text-xs font-bold px-4 py-2 rounded-lg shadow transition">
                    + Abrir Nuevo Expediente
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#DEE0E1]/60 text-[#1C2020] text-xs uppercase border-b border-stone-300">
                        <tr>
                            <th class="px-6 py-3">Folio</th>
                            <th class="px-6 py-3">Trámite</th>
                            <th class="px-6 py-3">Asesor</th>
                            <th class="px-6 py-3">Avance</th>
                            <th class="px-6 py-3">Estatus</th>
                            <th class="px-6 py-3 text-right">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse($ultimosExpedientes as $exp)
                            <tr class="hover:bg-stone-50">
                                <td class="px-6 py-3.5 font-bold text-[#1C2020]">{{ $exp->folio_crm ?? $exp->folio ?? 'EXP-' . $exp->id }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="px-2.5 py-0.5 text-xs font-bold rounded bg-[#1C2020] text-[#CCB203]">
                                        {{ $exp->tramite_nombre ?? str_replace('_', ' ', ucfirst($exp->tipo_operacion ?? '—')) }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-[#3D3839]">{{ $exp->asesor_nombre ?? 'N/A' }}</td>
                                <td class="px-6 py-3.5 w-36">
                                    <div class="w-full bg-[#DEE0E1] rounded-full h-2">
                                        <div class="bg-[#CCB203] h-2 rounded-full" style="width: {{ $exp->porcentaje_avance }}%"></div>
                                    </div>
                                    <span class="text-[11px] font-bold text-[#3D3839]">{{ $exp->porcentaje_avance }}%</span>
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-[#DEE0E1] text-[#1C2020]">
                                        {{ str_replace('_', ' ', $exp->estatus) }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    <a href="{{ route('expedientes.show', $exp->id) }}" class="inline-block bg-[#3D3839] hover:bg-[#1C2020] text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                        Ver Checklist →
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-stone-500">
                                    Aún no hay expedientes registrados. Haz clic en "+ Abrir Nuevo Expediente" para iniciar el primero.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
@extends('layouts.app')

@section('title', ($expediente->folio_crm ?? 'EXP-' . $expediente->id) . ' — Checklist Documental')
@section('header_title', 'Expediente ' . ($expediente->folio_crm ?? 'EXP-' . $expediente->id))

@section('content')
    @if ($errors->any())
        <div class="mb-5 bg-red-50 border-l-4 border-red-600 text-red-800 p-4 rounded-r-lg text-sm font-semibold">
            {{ $errors->first() }}
        </div>
    @endif

    @php
        $totalDocs = $expediente->documentos->count();
        $subidosDocs = $expediente->documentos->whereNotNull('ruta_archivo')->count();
        $porcentaje = $totalDocs > 0 ? round(($subidosDocs / $totalDocs) * 100) : 0;
    @endphp

    <!-- Cabecera Resumen del Expediente -->
    <div class="bg-[#1C2020] text-white rounded-xl p-6 mb-6 shadow border-b-4 border-[#CCB203] grid grid-cols-1 md:grid-cols-4 gap-6">
        <div>
            <span class="text-[11px] uppercase tracking-wider text-[#B8AD62] font-bold">Propietario / Cliente</span>
            <p class="font-bold text-base mt-0.5">{{ $expediente->cliente_nombre }}</p>
            <p class="text-xs text-stone-300">{{ $expediente->cliente_telefono }} · {{ $expediente->tipo_identificacion }} {{ $expediente->numero_identificacion }}</p>
        </div>
        <div>
            <span class="text-[11px] uppercase tracking-wider text-[#B8AD62] font-bold">Inmueble</span>
            <p class="font-bold text-sm mt-0.5">{{ $expediente->inmueble_titulo }}</p>
            <p class="text-xs text-stone-300 truncate" title="{{ $expediente->inmueble_direccion }}">{{ $expediente->inmueble_direccion }}</p>
        </div>
        <div>
            <span class="text-[11px] uppercase tracking-wider text-[#B8AD62] font-bold">Precio / Asesor</span>
            <p class="font-bold text-base text-[#CCB203] mt-0.5">${{ number_format($expediente->precio_inmueble, 2) }} MXN</p>
            <p class="text-xs text-stone-300">{{ $expediente->asesor->name ?? 'Asesor RMA' }} ({{ $expediente->porcentaje_comision }}% com.)</p>
        </div>
        <div class="flex flex-col justify-between">
            <div>
                <div class="flex justify-between text-xs font-bold mb-1">
                    <span class="text-[#B8AD62]">Integración Documental</span>
                    <span class="text-[#CCB203]">{{ $porcentaje }}% ({{ $subidosDocs }}/{{ $totalDocs }})</span>
                </div>
                <div class="w-full bg-[#3D3839] rounded-full h-2.5">
                    <div class="bg-[#CCB203] h-2.5 rounded-full transition-all" style="width: {{ $porcentaje }}%"></div>
                </div>
            </div>
            <div class="mt-3">
                <span class="px-2.5 py-1 text-[11px] font-bold uppercase rounded bg-[#3D3839] text-white">
                    Estatus: {{ str_replace('_', ' ', $expediente->estatus) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Panel de Contratos Legales (Exclusivo Administración: Titulación, Recepción y Gerencia) -->
    @if($user->puedeAuditarExpedientes())
        <div class="bg-white rounded-xl border-2 border-[#CCB203] shadow-sm p-6 mb-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#3D3839]">Área Jurídica y Administrativa</span>
                    <h3 class="font-bold text-base text-[#1C2020]">Generación de Contratos Oficiales RMA Inmobiliaria</h3>
                    <p class="text-xs text-[#3D3839]">Emisión de instrumentos legales con los datos validados del expediente.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.contrato_pdf', [$expediente->id, 'doc' => 'carta']) }}" class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] font-bold text-xs px-4 py-2.5 rounded-lg shadow transition">
                        📜 Descargar Carta de Autorización (PDF)
                    </a>
                    <a href="{{ route('admin.contrato_word', $expediente->id) }}" class="bg-[#1C2020] hover:bg-[#3D3839] text-[#CCB203] font-bold text-xs px-4 py-2.5 rounded-lg shadow transition">
                        📝 Descargar Contrato Editable (.docx)
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Checklist de Documentos -->
    <div class="bg-white rounded-xl border border-stone-300 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-[#3D3839] text-white flex justify-between items-center">
            <div>
                <h3 class="font-bold text-sm uppercase tracking-wide">Checklist de Documentación del Expediente</h3>
                <p class="text-xs text-[#DEE0E1]">Carga comercial y revisión jurídica por documento</p>
            </div>

            @if($subidosDocs > 0 && in_array($expediente->estatus, ['EN_INTEGRACION', 'CON_OBSERVACIONES']))
                <form method="POST" action="{{ route('expedientes.enviar_revision', $expediente->id) }}">
                    @csrf
                    <button type="submit" class="bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] font-bold text-xs px-4 py-2.5 rounded-lg shadow transition">
                        Turnar a Titulación / Recepción ✓
                    </button>
                </form>
            @endif
        </div>

        <div class="divide-y divide-stone-200">
            @foreach($expediente->documentos as $index => $doc)
                <div class="p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4 {{ $doc->estatus === 'rechazado' ? 'bg-red-50/60' : '' }}">
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-sm text-[#1C2020]">{{ $index + 1 }}. {{ $doc->nombre_documento }}</span>
                            <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded bg-[#1C2020] text-[#CCB203]">Requerido</span>
                        </div>

                        <p class="text-xs text-[#3D3839] mt-1">
                            Formatos permitidos: <strong class="uppercase">PDF, JPG, JPEG, PNG</strong> · Peso máximo: <strong>15 MB</strong>
                        </p>

                        @if($doc->ruta_archivo)
                            <div class="mt-2 flex flex-wrap items-center gap-3 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-bold
                                    {{ $doc->estatus === 'aprobado' ? 'bg-emerald-100 text-emerald-800' : ($doc->estatus === 'rechazado' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                    Estado: {{ ucfirst($doc->estatus) }}
                                </span>
                                <span class="text-stone-600">{{ $doc->nombre_original }}</span>
                                <a href="{{ route('expedientes.ver_doc', $doc->id) }}" target="_blank" class="text-[#1C2020] font-bold underline hover:text-[#CCB203]">
                                    Ver archivo ↗
                                </a>
                            </div>

                            @if($doc->estatus === 'rechazado' && $doc->observacion_admin)
                                <div class="mt-2 p-2.5 bg-red-100 border-l-4 border-red-600 text-red-900 text-xs rounded">
                                    <strong>Motivo de rechazo (Administración):</strong> {{ $doc->observacion_admin }}
                                </div>
                            @endif
                        @else
                            <p class="mt-1.5 text-xs text-stone-400 italic">Pendiente de carga por el asesor</p>
                        @endif
                    </div>

                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 shrink-0">
                        <!-- Controles de Auditoría (Solo Titulación, Recepción y Gerencia) -->
                        @if($doc->ruta_archivo && $user->puedeAuditarExpedientes())
                            <div class="flex items-center gap-2 bg-[#DEE0E1]/50 p-2 rounded-lg border border-stone-300">
                                <form method="POST" action="{{ route('admin.dictaminar_doc', $doc->id) }}">
                                    @csrf
                                    <input type="hidden" name="decision" value="aprobado">
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded transition">
                                        ✓ Aprobar
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.dictaminar_doc', $doc->id) }}" class="flex items-center gap-1">
                                    @csrf
                                    <input type="hidden" name="decision" value="rechazado">
                                    <input type="text" name="observacion_admin" required placeholder="Motivo..." class="px-2 py-1 text-xs border border-stone-300 rounded w-36 bg-white">
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold px-2.5 py-1.5 rounded transition">
                                        ✕ Rechazar
                                    </button>
                                </form>
                            </div>
                        @endif

                        <!-- Formulario de Carga / Reemplazo -->
                        @if($doc->estatus !== 'aprobado')
                            <form method="POST" action="{{ route('expedientes.subir_doc', [$expediente->id, $doc->id]) }}" enctype="multipart/form-data" class="flex items-center gap-2">
                                @csrf
                                <input type="file" name="archivo" required accept=".pdf,.jpg,.jpeg,.png"
                                    class="text-xs text-stone-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#DEE0E1] file:text-[#1C2020] hover:file:bg-[#B8AD62] cursor-pointer">
                                <button type="submit" class="bg-[#3D3839] hover:bg-[#1C2020] text-white text-xs font-bold px-3.5 py-2 rounded-lg transition">
                                    {{ $doc->ruta_archivo ? 'Reemplazar' : 'Subir' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
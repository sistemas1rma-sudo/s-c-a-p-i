@extends('layouts.app')

@section('title', 'Nueva Ficha Interna — RMA360°')
@section('header_title', 'Nueva Ficha Interna y Expediente')

@section('content')
    <div class="max-w-6xl mx-auto">
        @if ($errors->any())
            <div class="mb-5 bg-red-50 border-l-4 border-red-600 text-red-800 p-4 rounded-r-lg text-sm">
                <p class="font-bold">Revisa los siguientes campos:</p>
                <ul class="list-disc list-inside mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-5 flex items-center justify-between">
            <p class="text-xs text-[#3D3839]">Levantamiento completo para generación automática de Ficha Interna y Contrato de Autorización RMA.</p>
            <a href="{{ route('expedientes.index') }}" class="text-xs font-bold text-[#1C2020] hover:text-[#CCB203] underline">← Volver a Expedientes</a>
        </div>

        <form action="{{ route('expedientes.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- SECCIÓN 1: CONTROL CRM Y OPERACIÓN -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-300">
                <h2 class="text-sm font-bold text-[#1C2020] uppercase tracking-wider border-b-2 border-[#CCB203] pb-2 mb-4">1. Control Operativo y Tipo de Contrato</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Tipo de Operación *</label>
                        <select name="tipo_operacion" required class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                            <option value="exclusiva_venta">Exclusiva de Venta (Ficha + Contrato Exclusiva)</option>
                            <option value="no_exclusiva_venta">Carta de Autorización Venta (No Exclusiva)</option>
                            <option value="renta">Promoción de Renta</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">ID CRM / Folio</label>
                        <input type="text" name="folio_crm" placeholder="Ej. ID-5742" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Comisión Pactada (%)</label>
                        <input type="number" step="0.5" name="porcentaje_comision" value="4.0" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 2: DATOS DEL VENDEDOR -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-300">
                <h2 class="text-sm font-bold text-[#1C2020] uppercase tracking-wider border-b-2 border-[#CCB203] pb-2 mb-4">2. Datos del Vendedor / Propietario</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Nombre Completo o Razón Social *</label>
                        <input type="text" name="cliente_nombre" required class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Tipo y No. de Identificación</label>
                        <div class="flex gap-2 mt-1">
                            <select name="tipo_identificacion" class="w-1/3 rounded-lg border border-stone-300 px-2 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                                <option value="INE">INE</option>
                                <option value="Pasaporte">Pasaporte</option>
                                <option value="FM2/FM3">FM2/FM3</option>
                            </select>
                            <input type="text" name="numero_identificacion" placeholder="Clave / No. ID" class="w-2/3 rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Celular Principal *</label>
                        <input type="text" name="cliente_telefono" required class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Teléfono Adicional / Casa</label>
                        <input type="text" name="telefono_fijo" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Correo Electrónico</label>
                        <input type="email" name="cliente_email" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Estado Civil / Régimen</label>
                        <select name="estado_civil" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                            <option value="Soltero(a)">Soltero(a)</option>
                            <option value="Casado(a) - Sociedad Conyugal">Casado(a) - Sociedad Conyugal</option>
                            <option value="Casado(a) - Separación de Bienes">Casado(a) - Separación de Bienes</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Nombre del Cónyuge (si aplica)</label>
                        <input type="text" name="nombre_conyuge" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Domicilio para Oír y Recibir Notificaciones</label>
                        <input type="text" name="domicilio_notificaciones" placeholder="Dejar en blanco si es el mismo del inmueble" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 3: DATOS DEL INMUEBLE Y PRECIOS -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-300">
                <h2 class="text-sm font-bold text-[#1C2020] uppercase tracking-wider border-b-2 border-[#CCB203] pb-2 mb-4">3. Datos del Inmueble y Condiciones Comerciales</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Título / Identificador del Inmueble *</label>
                        <input type="text" name="inmueble_titulo" required placeholder="Ej. Casa en Condominio Colinas del Mirador" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Tipo de Inmueble</label>
                        <select name="tipo_inmueble" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                            <option value="Casa habitación">Casa habitación</option>
                            <option value="Departamento">Departamento</option>
                            <option value="Terreno / Lote">Terreno / Lote</option>
                            <option value="Local / Oficina">Local / Oficina</option>
                            <option value="Bodega / Nave">Bodega / Nave</option>
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Ubicación Exacta del Inmueble (Calle, No., Int., Condominio, Fracc., Municipio) *</label>
                        <input type="text" name="inmueble_direccion" required placeholder="Ej. Av. Constituyentes #7 Int. 52, Cond. Colinas del Mirador, El Marqués, Qro." class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Precio Propuesto / Máximo (MXN) *</label>
                        <input type="number" step="0.01" name="precio_inmueble" required class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Precio Mínimo Aceptado (MXN)</label>
                        <input type="number" step="0.01" name="precio_minimo" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Monto de Apartado (MXN)</label>
                        <input type="number" step="0.01" name="monto_apartado" value="20000" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Antigüedad</label>
                        <input type="text" name="antiguedad" placeholder="Ej. 5 años / Nueva" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Constructora / Prototipo</label>
                        <div class="flex gap-2 mt-1">
                            <input type="text" name="constructora" placeholder="Constructora" class="w-1/2 rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                            <input type="text" name="prototipo" placeholder="Prototipo" class="w-1/2 rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Mantenimiento Mensual (MXN)</label>
                        <input type="number" step="0.01" name="costo_mantenimiento" placeholder="Ej. 1200" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 4: DATOS DE ESCRITURA, CATASTRO Y GRAVAMEN -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-300">
                <h2 class="text-sm font-bold text-[#1C2020] uppercase tracking-wider border-b-2 border-[#CCB203] pb-2 mb-4">4. Datos Jurídicos, Escritura y Catastro (Para Contratos)</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">No. de Escritura Pública</label>
                        <input type="text" name="numero_escritura" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Fecha de Escritura</label>
                        <input type="date" name="fecha_escritura" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Partida / Folio RPP</label>
                        <input type="text" name="partida_rpp" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Nombre del Notario Público</label>
                        <input type="text" name="notario_nombre" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">No. Notaría y Ciudad</label>
                        <div class="flex gap-2 mt-1">
                            <input type="text" name="numero_notaria" placeholder="No. Notaría" class="w-1/2 rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                            <input type="text" name="ciudad_notaria" value="Querétaro" class="w-1/2 rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Clave Catastral</label>
                        <input type="text" name="clave_catastral" placeholder="Ej. 110238301150250" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Superficie Terreno (m²)</label>
                        <input type="number" step="0.0001" name="superficie_terreno" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Superficie Construcción (m²)</label>
                        <input type="number" step="0.0001" name="superficie_construccion" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div class="flex items-center gap-4 pt-5">
                        <label class="inline-flex items-center text-sm text-[#1C2020]">
                            <input type="checkbox" name="regimen_condominal" value="1" checked class="rounded border-stone-300">
                            <span class="ml-2">Régimen Condominal</span>
                        </label>
                        <label class="inline-flex items-center text-sm text-[#1C2020]">
                            <input type="checkbox" name="tiene_gravamen" value="1" class="rounded border-stone-300">
                            <span class="ml-2">Tiene Gravamen</span>
                        </label>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Monto Gravamen (si aplica)</label>
                        <input type="number" step="0.01" name="monto_gravamen" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Institución Acreedora (Infonavit, Banco, etc.)</label>
                        <input type="text" name="institucion_gravamen" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 5: SERVICIOS, ACCESOS Y DATOS BANCARIOS -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-300">
                <h2 class="text-sm font-bold text-[#1C2020] uppercase tracking-wider border-b-2 border-[#CCB203] pb-2 mb-4">5. Servicios, Llaves y Datos Bancarios</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Proveedores Internet en Zona</label>
                        <input type="text" name="proveedor_internet" placeholder="Ej. Telmex, Megacable" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Servicio de Agua</label>
                        <input type="text" name="servicio_agua" placeholder="Ej. CEA / Condominio" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Servicio de Gas</label>
                        <input type="text" name="servicio_gas" placeholder="Ej. Natural / Estacionario" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Llaves / Tag / Control Entregados</label>
                        <input type="text" name="llaves_entregadas" placeholder="Ej. Solo llave principal / Con cita previa" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div class="flex items-center pt-5">
                        <label class="inline-flex items-center text-sm text-[#1C2020]">
                            <input type="checkbox" name="con_muebles" value="1" class="rounded border-stone-300">
                            <span class="ml-2">Se vende amueblada</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4 border-t border-stone-200">
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Titular de Cuenta Bancaria</label>
                        <input type="text" name="banco_titular" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Institución Bancaria</label>
                        <input type="text" name="banco_institucion" placeholder="Ej. BBVA, Santander, Banorte" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">CLABE Interbancaria (18 dígitos)</label>
                        <input type="text" name="banco_clabe" maxlength="18" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold text-[#3D3839] uppercase">Cláusulas o Acuerdos Específicos / Amenidades</label>
                        <textarea name="clausulas_especificas" rows="2" placeholder="Ej. Privada de 73 casas, palapa con alberca, áreas verdes..." class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#CCB203] focus:outline-none"></textarea>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('expedientes.index') }}" class="px-5 py-2.5 rounded-lg border border-stone-300 bg-white text-xs font-bold text-[#3D3839] hover:bg-stone-50">Cancelar</a>
                <button type="submit" class="px-6 py-2.5 rounded-lg bg-[#CCB203] hover:bg-[#B8AD62] text-[#1C2020] text-xs font-bold shadow transition">
                    Guardar Ficha y Crear Expediente →
                </button>   
            </div>
        </form>
    </div>
@endsection
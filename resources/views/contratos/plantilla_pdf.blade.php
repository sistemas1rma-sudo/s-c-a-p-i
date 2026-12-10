<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Documentos RMA Inmobiliaria</title>
    <style>
        @include('layouts._tipografia_pdf')
        h1, h3, table.ficha th, .label { font-family: 'Poppins', 'Open Sans', sans-serif; }
        body { font-family: 'Open Sans', Arial, Helvetica, sans-serif; font-size: 9.5pt; color: #1f2937; line-height: 1.35; margin: 0; padding: 0; }
        .header { background-color: #6F1D1B; color: #ffffff; padding: 12px 16px; margin-bottom: 12px; }
        .header h1 { margin: 0; font-size: 13pt; letter-spacing: 0.5px; }
        .header p { margin: 2px 0 0; font-size: 8pt; color: #f3e8e8; }
        table.ficha { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.ficha th { background-color: #e5e7eb; color: #111827; font-size: 8.5pt; text-align: left; padding: 5px 8px; border: 1px solid #9ca3af; text-transform: uppercase; }
        table.ficha td { padding: 5px 8px; border: 1px solid #9ca3af; font-size: 8.5pt; vertical-align: top; }
        .label { font-weight: bold; color: #374151; font-size: 8pt; display: block; }
        .page-break { page-break-after: always; }
        .legal p { text-align: justify; margin-bottom: 8px; font-size: 9pt; }
        .legal h3 { color: #6F1D1B; font-size: 10pt; border-bottom: 1px solid #6F1D1B; padding-bottom: 2px; margin-top: 12px; }
        .firma-box { width: 100%; margin-top: 35px; border-collapse: collapse; }
        .firma-box td { width: 45%; text-align: center; vertical-align: bottom; padding: 10px; }
        .huella-box { border: 1px solid #9ca3af; width: 70px; height: 85px; margin: 0 auto; font-size: 7pt; color: #6b7280; padding-top: 68px; }
    </style>
</head>
<body>

@if($tipoDocumento === 'ficha' || $tipoDocumento === 'completo')
    <div class="header">
        <h1>FICHA INTERNA EXCLUSIVA VENTA — RMA INMOBILIARIA</h1>
        <p>ID CRM: {{ $exp->folio_crm ?? 'EXP-'.$exp->id }} | Fecha: {{ $exp->created_at->format('d/m/Y') }} | Asesor: {{ $exp->asesor->name ?? 'N/A' }}</p>
    </div>

    <table class="ficha">
        <tr><th colspan="3">1. Datos del Vendedor / Propietario</th></tr>
        <tr>
            <td colspan="2"><span class="label">Nombre completo o Razón social:</span> {{ $exp->cliente_nombre }}</td>
            <td><span class="label">Identificación ({{ $exp->tipo_identificacion }}):</span> {{ $exp->numero_identificacion ?? 'Pendiente' }}</td>
        </tr>
        <tr>
            <td><span class="label">Celular:</span> {{ $exp->cliente_telefono }}</td>
            <td><span class="label">Tel. Adicional:</span> {{ $exp->telefono_fijo ?? 'N/A' }}</td>
            <td><span class="label">Correo:</span> {{ $exp->cliente_email ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td><span class="label">Estado Civil / Régimen:</span> {{ $exp->estado_civil ?? 'N/A' }}</td>
            <td colspan="2"><span class="label">Nombre del Cónyuge:</span> {{ $exp->nombre_conyuge ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td colspan="3"><span class="label">Domicilio para oír y recibir notificaciones:</span> {{ $exp->domicilio_notificaciones ?? $exp->inmueble_direccion }}</td>
        </tr>
    </table>

    <table class="ficha">
        <tr><th colspan="3">2. Datos del Inmueble y Condiciones</th></tr>
        <tr>
            <td colspan="3"><span class="label">Domicilio del inmueble a vender:</span> {{ $exp->inmueble_direccion }}</td>
        </tr>
        <tr>
            <td><span class="label">Precio Máximo Venta:</span> ${{ number_format($exp->precio_inmueble, 2) }}</td>
            <td><span class="label">Precio Mínimo:</span> ${{ number_format($exp->precio_minimo ?? $exp->precio_inmueble, 2) }}</td>
            <td><span class="label">Monto Apartado:</span> ${{ number_format($exp->monto_apartado ?? 20000, 2) }}</td>
        </tr>
        <tr>
            <td><span class="label">Tipo / Antigüedad:</span> {{ $exp->tipo_inmueble }} ({{ $exp->antiguedad ?? 'N/A' }})</td>
            <td><span class="label">Constructora / Prototipo:</span> {{ $exp->constructora ?? 'N/A' }} / {{ $exp->prototipo ?? 'N/A' }}</td>
            <td><span class="label">Mantenimiento:</span> ${{ number_format($exp->costo_mantenimiento ?? 0, 2) }}</td>
        </tr>
        <tr>
            <td><span class="label">Régimen Condominal:</span> {{ $exp->regimen_condominal ? 'SÍ' : 'NO' }}</td>
            <td colspan="2"><span class="label">Gravamen:</span> {{ $exp->tiene_gravamen ? 'SÍ ($'.number_format((float) $exp->monto_gravamen, 2).' - '.$exp->institucion_gravamen.')' : 'SIN GRAVAMEN' }}</td>
        </tr>
        <tr>
            <td><span class="label">Internet en zona:</span> {{ $exp->proveedor_internet ?? 'N/A' }}</td>
            <td><span class="label">Agua / Gas:</span> {{ $exp->servicio_agua ?? 'N/A' }} / {{ $exp->servicio_gas ?? 'N/A' }}</td>
            <td><span class="label">Amueblada / Llaves:</span> {{ $exp->con_muebles ? 'Sí' : 'No' }} / {{ $exp->llaves_entregadas ?? 'Cita previa' }}</td>
        </tr>
    </table>

    <table class="ficha">
        <tr><th colspan="3">3. Datos Bancarios y Acuerdos Específicos</th></tr>
        <tr>
            <td><span class="label">Cuentahabiente:</span> {{ $exp->banco_titular ?? $exp->cliente_nombre }}</td>
            <td><span class="label">Banco:</span> {{ $exp->banco_institucion ?? 'Pendiente' }}</td>
            <td><span class="label">CLABE:</span> {{ $exp->banco_clabe ?? 'Pendiente' }}</td>
        </tr>
        <tr>
            <td colspan="3"><span class="label">Cláusulas / Observaciones:</span> {{ $exp->clausulas_especificas ?? 'Sin observaciones adicionales.' }}</td>
        </tr>
        <tr>
            <td><span class="label">Vo.Bo. Titulación:</span><br><br>______________________</td>
            <td><span class="label">Vo.Bo. Coordinación:</span><br><br>______________________</td>
            <td><span class="label">Fecha Recibido Titulación:</span><br><br>____ / ____ / 202__</td>
        </tr>
    </table>
@endif

@if($tipoDocumento === 'completo')
    <div class="page-break"></div>
@endif

@if($tipoDocumento === 'carta' || $tipoDocumento === 'completo')
    <div class="header">
        <h1>CARTA DE AUTORIZACIÓN PARA VENTA</h1>
        <p>RMA INMOBILIARIA | Representante: Miguel Alejandro Rebollo Sánchez | Licencia AI-01059</p>
    </div>

    <div class="legal">
        <p style="text-align: right;">Santiago de Querétaro, Qro., a {{ now()->format('d/m/Y') }}.</p>
        <p>
            Por medio de la presente, el(la) C. <strong>{{ $exp->cliente_nombre }}</strong> (en adelante <strong>"EL CLIENTE"</strong>),
            identificado(a) con {{ $exp->tipo_identificacion }} número <strong>{{ $exp->numero_identificacion ?? '__________' }}</strong>,
            autoriza a <strong>RMA INMOBILIARIA</strong>, representada por <strong>Miguel Alejandro Rebollo Sánchez</strong> con Licencia Inmobiliaria <strong>AI-01059</strong>
            (en adelante <strong>"EL PROFESIONAL INMOBILIARIO"</strong>), para promover y gestionar la venta del inmueble ubicado en:
            <strong>{{ $exp->inmueble_direccion }}</strong>.
        </p>

        <h3>DECLARACIONES</h3>
        <p>
            <strong>I.</strong> Acredita la propiedad del inmueble mediante Escritura Pública número <strong>{{ $exp->numero_escritura ?? '_______' }}</strong>
            de fecha <strong>{{ $exp->fecha_escritura ? $exp->fecha_escritura->format('d/m/Y') : '___/___/____' }}</strong>, otorgada ante la fe del
            Lic. <strong>{{ $exp->notario_nombre ?? '____________________' }}</strong>, Titular de la Notaría Pública número <strong>{{ $exp->numero_notaria ?? '___' }}</strong>
            de <strong>{{ $exp->ciudad_notaria ?? 'Querétaro' }}</strong>, inscrita en el Registro Público de la Propiedad bajo la Partida/Folio <strong>{{ $exp->partida_rpp ?? '__________' }}</strong>.
        </p>
        <p>
            <strong>II.</strong> Manifiesta que el inmueble {{ $exp->tiene_gravamen ? 'reporta un gravamen por $'.number_format((float) $exp->monto_gravamen, 2).' MXN a favor de '.$exp->institucion_gravamen : 'se encuentra libre de todo gravamen' }},
            con Clave Catastral <strong>{{ $exp->clave_catastral ?? '__________' }}</strong>, superficie de terreno de <strong>{{ $exp->superficie_terreno ?? '___' }} m²</strong> y construcción de <strong>{{ $exp->superficie_construccion ?? '___' }} m²</strong>.
        </p>

        <h3>CLÁUSULAS</h3>
        <p><strong>PRIMERA (PRECIO):</strong> El precio de venta propuesto es de <strong>${{ number_format($exp->precio_inmueble, 2) }} MXN</strong>, y el precio mínimo aceptado por EL CLIENTE es de <strong>${{ number_format($exp->precio_minimo ?? $exp->precio_inmueble, 2) }} MXN</strong>.</p>
        <p><strong>SEGUNDA (APARTADO):</strong> EL PROFESIONAL INMOBILIARIO podrá recibir ofertas acompañadas de un apartado de hasta <strong>${{ number_format($exp->monto_apartado ?? 20000, 2) }} MXN</strong> en calidad de depositario.</p>
        <p><strong>TERCERA (HONORARIOS):</strong> EL CLIENTE pagará a RMA INMOBILIARIA por concepto de honorarios el <strong>{{ $exp->porcentaje_comision }}% más IVA</strong> sobre el precio final de venta, liquidables al momento de la firma de escritura pública o contrato privado.</p>
        <p><strong>CUARTA (VIGENCIA Y PROSPECTOS):</strong> Si EL CLIENTE concretara la venta directamente con algún prospecto presentado por RMA INMOBILIARIA dentro de los 12 meses posteriores a la vigencia de esta carta, subsistirá la obligación de pago de honorarios.</p>
        <p><strong>QUINTA (AVISO DE PRIVACIDAD Y JURISDICCIÓN):</strong> De conformidad con los artículos 15 y 16 de la LFPDPPP, los datos recabados serán tratados conforme al aviso de privacidad de RMA Inmobiliaria. Para la interpretación de este instrumento las partes se someten a los tribunales de Santiago de Querétaro, Qro.</p>
    </div>

    <table class="firma-box">
        <tr>
            <td>
                _______________________________<br>
                <strong>{{ $exp->cliente_nombre }}</strong><br>
                EL CLIENTE / PROPIETARIO
            </td>
            <td style="width: 15%;">
                <div class="huella-box">HUELLA</div>
            </td>
            <td>
                _______________________________<br>
                <strong>Miguel Alejandro Rebollo Sánchez</strong><br>
                RMA INMOBILIARIA (Lic. AI-01059)
            </td>
        </tr>
    </table>
@endif

</body>
</html>
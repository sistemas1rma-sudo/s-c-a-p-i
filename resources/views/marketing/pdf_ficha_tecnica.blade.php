<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        @include('layouts._tipografia_pdf')
        h1, h2, .precio-banner, table.specs th, table.distancias th { font-family: 'Poppins', 'Open Sans', sans-serif; }
        body { font-family: 'Open Sans', DejaVu Sans, sans-serif; color: #1C2020; font-size: 9.5px; line-height: 1.4; margin: 24px; }
        .top-bar { background-color: #1C2020; color: #FFFFFF; padding: 14px 18px; border-bottom: 4px solid #CCB203; }
        .top-bar h1 { margin: 0; font-size: 15px; color: #CCB203; }
        .top-bar p { margin: 3px 0 0; font-size: 8.5px; color: #DEE0E1; }
        .precio-banner { background-color: #3D3839; color: #FFFFFF; padding: 10px 16px; margin-top: 10px; font-weight: bold; font-size: 12px; }
        .precio-banner span { color: #CCB203; font-size: 14px; }
        .nota { font-size: 8px; color: #3D3839; font-style: italic; margin: 4px 0 12px; }
        h2 { background-color: #1C2020; color: #CCB203; font-size: 10.5px; padding: 6px 10px; margin: 14px 0 6px; text-transform: uppercase; letter-spacing: 0.5px; }
        table.specs { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.specs th { background-color: #DEE0E1; color: #1C2020; text-align: left; padding: 6px 10px; border: 1px solid #B8AD62; width: 45%; font-size: 9px; }
        table.specs td { padding: 6px 10px; border: 1px solid #B8AD62; font-weight: bold; font-size: 9.5px; }
        .mapa-box { border: 1px solid #3D3839; padding: 8px; text-align: center; background-color: #F9F9F7; }
        .mapa-box img { max-width: 100%; max-height: 170px; }
        .desc { text-align: justify; background-color: #F9F9F7; border-left: 4px solid #CCB203; padding: 10px 14px; font-size: 9.5px; }
        table.distancias { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.distancias th { background-color: #3D3839; color: #FFFFFF; padding: 5px 8px; font-size: 8.5px; text-align: left; border: 1px solid #1C2020; }
        table.distancias td { padding: 5px 8px; border: 1px solid #DEE0E1; font-size: 8.5px; }
        .footer { margin-top: 18px; border-top: 2px solid #CCB203; padding-top: 8px; font-size: 8.5px; color: #3D3839; text-align: center; }
    </style>
</head>
<body>
    <div class="top-bar">
        <h1><span class="rma-logo">RMA INMOBILIARIA</span> — FICHA TÉCNICA</h1>
        <p>Prol. Constituyentes Ote. 101, Fracc. Zen, Mirador, 76246 Santiago de Querétaro, Qro. | WhatsApp: {{ config('rma.telefono_whatsapp') }} · Tel: {{ config('rma.telefono_oficina') }}</p>
    </div>

    <div class="precio-banner">
        {{ mb_strtoupper($exp->inmueble_titulo) }} — <span>${{ number_format($exp->precio_inmueble, 2) }} MXN</span>
    </div>
    <div class="nota">*PRECIO SUJETO A CAMBIO SIN PREVIO AVISO.</div>

    <h2>Datos Generales y Características del Inmueble</h2>
    <table class="specs">
        <tr><th>CONSTRUCCIÓN:</th><td>{{ $exp->superficie_construccion ? $exp->superficie_construccion . ' m²' : 'Por confirmar' }}</td></tr>
        <tr><th>TERRENO:</th><td>{{ $exp->superficie_terreno ? $exp->superficie_terreno . ' m²' : 'Por confirmar' }}</td></tr>
        <tr><th>HABITACIONES:</th><td>{{ $exp->habitaciones ?? 3 }}</td></tr>
        <tr><th>BAÑOS:</th><td>{{ $exp->banos ?? '1.5' }}</td></tr>
        <tr><th>ESTACIONAMIENTOS:</th><td>{{ $exp->estacionamientos ?? 2 }}</td></tr>
        <tr><th>LA CASA ESTÁ AMUEBLADA:</th><td>{{ $exp->con_muebles ? 'SÍ' : 'NO' }}</td></tr>
    </table>

    <h2>Ubicación</h2>
    <div class="mapa-box">
        <p style="margin: 0 0 6px; font-weight: bold;">{{ $exp->inmueble_direccion }}</p>
        @if($exp->foto_mapa && file_exists(storage_path('app/public/' . $exp->foto_mapa)))
            <img src="{{ storage_path('app/public/' . $exp->foto_mapa) }}" alt="Mapa">
        @endif
        @if($exp->url_google_maps)
            <p style="margin: 6px 0 0;"><a href="{{ $exp->url_google_maps }}" style="color: #1C2020; font-weight: bold;">📍 Ver ubicación exacta en Google Maps: {{ $exp->url_google_maps }}</a></p>
        @endif
    </div>

    <h2>Descripción</h2>
    <div class="desc">
        {!! nl2br(e($exp->descripcion_comercial ?: $exp->clausulas_especificas ?: 'Propiedad disponible en excelente ubicación con espacios funcionales y amenidades.')) !!}
    </div>

    <h2>Datos del Contrato y Servicios del Inmueble</h2>
    <table class="specs">
        <tr><th>ACEPTA MASCOTAS:</th><td>{{ mb_strtoupper($exp->acepta_mascotas ?? 'POR CONSULTAR') }}</td></tr>
        <tr><th>ACEPTA NIÑOS:</th><td>{{ mb_strtoupper($exp->acepta_ninos ?? 'SÍ') }}</td></tr>
        <tr><th>COSTO DE MANTENIMIENTO:</th><td>${{ number_format($exp->costo_mantenimiento ?? 0, 2) }} MXN</td></tr>
        <tr><th>SERVICIO DE AGUA:</th><td>{{ mb_strtoupper($exp->servicio_agua ?? 'CEA / ORGANISMO') }}</td></tr>
        <tr><th>SERVICIO DE GAS:</th><td>{{ mb_strtoupper($exp->servicio_gas ?? 'ESTACIONARIO / NATURAL') }}</td></tr>
    </table>

    @if($beneficios->isNotEmpty())
        <h2>Beneficios de la Ubicación</h2>
        @foreach($beneficios as $categoria => $items)
            <table class="distancias">
                <thead>
                    <tr>
                        <th style="width: 60%;">{{ $categoria }}</th>
                        <th style="width: 20%;">DISTANCIA</th>
                        <th style="width: 20%;">TIEMPO</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $it)
                        <tr>
                            <td>{{ mb_strtoupper($it['lugar']) }}</td>
                            <td>{{ mb_strtoupper($it['km']) }}</td>
                            <td>{{ mb_strtoupper($it['tiempo']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
    @endif

    <div class="footer">
        Para más información puedes comunicarte a: WhatsApp <strong>{{ config('rma.telefono_whatsapp') }}</strong> · Tel. <strong>{{ config('rma.telefono_oficina') }}</strong> · rma.inmobiliariaqro@gmail.com<br>
        CONSULTA NUESTROS TÉRMINOS Y CONDICIONES EN WWW.RMAINMOBILIARIA.COM.MX/TERMS-AND-CONDITIONS/
    </div>
</body>
</html>
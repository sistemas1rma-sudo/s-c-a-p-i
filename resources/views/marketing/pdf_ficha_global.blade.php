<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        @include('layouts._tipografia_pdf')
        .precio, .operacion, .ubicacion-bar, .section-title, .car-val, .media-btn, .cta-info { font-family: 'Poppins', 'Open Sans', sans-serif; }
        @page { margin: 0; }
        body { font-family: 'Open Sans', DejaVu Sans, sans-serif; background-color: #1C2020; color: #FFFFFF; margin: 0; padding: 0; }
        .hero { position: relative; width: 100%; height: 390px; background-color: #3D3839; border-bottom: 6px solid #CCB203; overflow: hidden; }
        .hero img { width: 100%; height: 390px; object-fit: cover; }
        .badge-precio { background-color: #CCB203; color: #1C2020; padding: 14px 24px; text-align: center; }
        .precio { font-size: 24px; font-weight: bold; margin: 0; }
        .operacion { font-size: 11px; font-weight: bold; letter-spacing: 2px; text-transform: uppercase; margin: 2px 0 0; }
        .ubicacion-bar { background-color: #FFFFFF; color: #1C2020; padding: 10px 24px; font-size: 12px; font-weight: bold; text-align: center; text-transform: uppercase; }
        .section-title { text-align: center; color: #CCB203; font-size: 13px; font-weight: bold; letter-spacing: 1.5px; margin: 18px 0 12px; text-transform: uppercase; }
        table.grid-car { width: 90%; margin: 0 auto; border-collapse: collapse; }
        table.grid-car td { width: 33.3%; text-align: center; padding: 10px 6px; border: 1px solid #3D3839; font-size: 10px; font-weight: bold; }
        .car-val { font-size: 15px; color: #CCB203; display: block; margin-bottom: 3px; }
        table.media-grid { width: 92%; margin: 16px auto; border-collapse: separate; border-spacing: 8px; }
        table.media-grid td { width: 33.3%; background-color: #3D3839; border: 2px solid #CCB203; text-align: center; padding: 8px; vertical-align: middle; }
        .media-thumb { width: 100%; height: 95px; object-fit: cover; margin-bottom: 6px; }
        .media-btn { display: block; background-color: #FFFFFF; color: #1C2020; font-size: 9.5px; font-weight: bold; padding: 6px 4px; text-decoration: none; text-transform: uppercase; }
        .footer { background-color: #141717; border-top: 3px solid #CCB203; padding: 14px 24px; margin-top: 14px; }
        .footer-table { width: 100%; }
        .footer-table td { vertical-align: middle; font-size: 9.5px; }
        .cta-info { background-color: #CCB203; color: #1C2020; padding: 8px 12px; font-weight: bold; text-decoration: none; display: inline-block; font-size: 9.5px; }
    </style>
</head>
<body>
    <div class="hero">
        @if($exp->foto_portada && file_exists(storage_path('app/public/' . $exp->foto_portada)))
            <img src="{{ storage_path('app/public/' . $exp->foto_portada) }}" alt="Fachada">
        @else
            <div style="padding-top: 170px; text-align: center; color: #B8AD62; font-size: 14px;">
                RMA INMOBILIARIA — {{ strtoupper($exp->inmueble_titulo) }}
            </div>
        @endif
    </div>

    <div class="ubicacion-bar">
        📍 UBICACIÓN: {{ $exp->inmueble_titulo }}
    </div>

    <div class="badge-precio">
        <p class="precio">${{ number_format($exp->precio_inmueble, 2) }} MXN</p>
        <p class="operacion">{{ str_replace('_', ' ', $exp->tipo_operacion) }}</p>
    </div>

    <div class="section-title">CARACTERÍSTICAS</div>
    <table class="grid-car">
        <tr>
            <td><span class="car-val">{{ $exp->habitaciones ?? 3 }}</span>HABITACIONES</td>
            <td><span class="car-val">★</span>{{ mb_strtoupper($exp->destacado_1 ?? 'EXCELENTE UBICACIÓN') }}</td>
            <td><span class="car-val">{{ $exp->banos ?? '1.5' }}</span>BAÑOS</td>
        </tr>
        <tr>
            <td><span class="car-val">✓</span>{{ mb_strtoupper($exp->destacado_2 ?? 'COCINA EQUIPADA') }}</td>
            <td><span class="car-val">{{ $exp->estacionamientos ?? 2 }}</span>ESTACIONAMIENTOS</td>
            <td><span class="car-val">✓</span>{{ mb_strtoupper($exp->destacado_3 ?? 'PATIO TRASERO') }}</td>
        </tr>
    </table>

    <div class="section-title">¡PULSA LOS ÍCONOS INTERACTIVOS!</div>
    <table class="media-grid">
        <tr>
            <td>
                @if($exp->foto_interior_1 && file_exists(storage_path('app/public/' . $exp->foto_interior_1)))
                    <img src="{{ storage_path('app/public/' . $exp->foto_interior_1) }}" class="media-thumb">
                @endif
                <a href="{{ $exp->url_fotos_drive ?: '#' }}" class="media-btn">📁 GALERÍA DE FOTOS</a>
            </td>
            <td>
                @if($exp->foto_interior_2 && file_exists(storage_path('app/public/' . $exp->foto_interior_2)))
                    <img src="{{ storage_path('app/public/' . $exp->foto_interior_2) }}" class="media-thumb">
                @endif
                <a href="{{ $exp->url_recorrido_360 ?: '#' }}" class="media-btn">🌐 RECORRIDO VIRTUAL 360°</a>
            </td>
            <td>
                @if($exp->foto_interior_3 && file_exists(storage_path('app/public/' . $exp->foto_interior_3)))
                    <img src="{{ storage_path('app/public/' . $exp->foto_interior_3) }}" class="media-thumb">
                @endif
                <a href="{{ $exp->url_youtube ?: '#' }}" class="media-btn">▶ VIDEO YOUTUBE</a>
            </td>
        </tr>
    </table>

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td style="width: 55%;">
                    <strong class="rma-logo" style="color: #CCB203; font-size: 13px;">RMA INMOBILIARIA</strong><br>
                    📲 WhatsApp: <strong>{{ config('rma.telefono_whatsapp') }}</strong> · ☎ {{ config('rma.telefono_oficina') }}<br>
                    🌐 www.rmainmobiliaria.com.mx
                </td>
                <td style="width: 45%; text-align: right;">
                    <a href="{{ $exp->url_ficha_tecnica ?: route('marketing.fichas.pdf_tecnica', $exp->id) }}" class="cta-info">
                        ⓘ VER FICHA TÉCNICA DETALLADA
                    </a>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
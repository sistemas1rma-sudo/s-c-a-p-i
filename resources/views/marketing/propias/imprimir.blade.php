@php
    /** @var \App\Models\FichaMarketing $ficha */
    $f = $ficha;
    $precio = $f->precioFormateado();
    $operacion = mb_strtoupper($f->operacion);
    $val = fn ($v) => ($v === null || $v === '') ? 'Por confirmar' : $v;
    $esUrl = fn ($u) => is_string($u) && preg_match('#^https?://#i', $u);
    $wa = $f->enlaceWhatsapp();
    $facebook = 'https://www.facebook.com/inmobiliariaRMA';
    $foto = fn ($i) => $fotos[$i] ?? null;
    $tieneSala = $f->tieneCaracteristica('sala') && $f->tieneCaracteristica('comedor');
    $num = fn ($n) => $n === null ? null : rtrim(rtrim(number_format((float) $n, 2, '.', ','), '0'), '.');

    $iconos = [
        'bed' => '<path d="M3 19V8m18 11V8M3 15h18M5 15V7h14v8M8 10h3m2 0h3"/>',
        'bath' => '<path d="M4 13h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4zM6 13V5a3 3 0 0 1 6 0v1M3 13h18M7 20v2m10-2v2"/>',
        'kitchen' => '<path d="M3 3h18v18H3zM3 10h18M10 10v11M6 6h2m5 0h5M6 14v4m8-4v4"/>',
        'car' => '<path d="M3 16V9l9-6 9 6v13M3 22v-6m3 2v-5l2-4h8l2 4v5M6 13h12M6 18h12M8 18v3m8-3v3"/>',
        'patio' => '<path d="M3 21V4h18v17M3 4l9 8 9-8M7 4l5 8 5-8M3 17h18"/>',
        'living' => '<path d="M4 20v-7h16v7M4 16h16M7 13V6h10v7M2 13h2m16 0h2"/>',
        'area' => '<path d="M3 3h18v18H3zM3 3l18 18M3 8V3h5m8 18h5v-5"/>',
    ];

    // [icono, texto principal, subtítulo]
    $tiles = array_values(array_filter([
        $f->recamaras !== null ? ['bed', $f->recamaras . ' HABITACIONES', $f->tieneCaracteristica('clóset') ? 'PRINCIPAL CON CLÓSET' : null] : null,
        $f->banos !== null && $f->banos !== '' ? ['bath', $num($f->banos) . ' BAÑO(S)', null] : null,
        $f->tieneCaracteristica('cocina integral') ? ['kitchen', 'COCINA INTEGRAL', null] : null,
        $f->estacionamientos !== null ? ['car', 'ESPACIO ' . $f->estacionamientos . ' AUTO(S)', null] : null,
        $f->tieneCaracteristica('patio trasero') ? ['patio', 'PATIO TRASERO', null] : null,
        $tieneSala ? ['living', 'ESPACIO SALA - COMEDOR', null] : null,
        $f->construccion_m2 !== null ? ['area', $num($f->construccion_m2) . ' m² CONSTRUCCIÓN', null] : null,
        $f->terreno_m2 !== null ? ['area', $num($f->terreno_m2) . ' m² TERRENO', null] : null,
    ]));
@endphp
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $tipo === 'global' ? 'Ficha Global' : 'Ficha Técnica' }} · {{ $f->nombre }} · RMA</title>
    <style>
        *{box-sizing:border-box}body{margin:0;font:15px system-ui,sans-serif;background:#f5f4f0;color:#171717}p{color:#666}
        button,.btn{font:inherit;font-weight:650;border:0;border-radius:9px;padding:12px 18px;cursor:pointer;background:#191919;color:white;text-decoration:none;display:inline-block}
        .btn.light{background:#eeece6;color:#222}
        .toolbar{display:flex;flex-wrap:wrap;gap:10px;margin:18px 0;justify-content:center}
        .sheet{background:white;color:#171717;width:190mm;max-width:100%;margin:15px auto}
        .sheet img{object-fit:cover}.sheet a{color:#765c17;overflow-wrap:anywhere}
        .logotext{display:grid;place-items:center;font:bold 26px Georgia,serif;letter-spacing:3px;color:#c2a500}
        @page{size:A4;margin:10mm}
        @media print{body{background:white}#previewbar{display:none!important}*{-webkit-print-color-adjust:exact;print-color-adjust:exact}}

        .sheet.global,.sheet.technical{padding:0;width:190mm;font-family:Arial,sans-serif;max-width:none}
        .globalpage{background:linear-gradient(110deg,#b69726,#f6df86,#ab8919,#f8e49b);padding:4mm;display:grid;gap:4mm;color:white;min-height:250mm}
        .gtop{display:grid;grid-template-columns:46% 1fr;gap:3mm}
        .gcover{position:relative;background:#111;min-height:132mm;overflow:hidden}
        .gcover>img,.gcover>.empty{width:100%;height:132mm;object-fit:cover;display:block}
        .ribbon{position:absolute;bottom:0;left:0;background:white;color:black;font-weight:900;padding:4mm 2mm;width:100%;font-size:15px;clip-path:polygon(0 0,90% 0,100% 100%,0 100%)}
        .ginfo{background:#000;text-align:center;padding:4mm 2mm}
        .gbrand{font-family:Georgia,serif;font-size:47px;letter-spacing:8px;line-height:1}
        .gbrand small{display:block;font-size:12px;letter-spacing:0;margin-top:5px}
        .gprice{font-size:39px;line-height:1.1;font-weight:900;border-bottom:2px solid white;margin-top:8mm;white-space:nowrap}
        .gprice span,.gop{color:#d9b900}.gop{text-align:right;font-size:19px;margin:2mm 0}
        .gname{font-size:12px;text-transform:uppercase}.ginfo h3{font-size:19px;margin:5mm 0}
        .gtiles{display:grid;grid-template-columns:repeat(3,1fr);gap:4mm 1mm}
        .gtiles svg{width:38px;height:38px;display:block;margin:0 auto 4px}
        .gtiles strong{font-size:10px;display:block;line-height:1.2}.gtiles small{display:block;font-size:9px}
        .gmedia{background:#000;display:grid;grid-template-columns:1fr 1fr;gap:5mm;padding:6mm 9mm 3mm;text-align:center}
        .gmedia img,.gmedia .empty{width:100%;height:35mm;object-fit:cover}
        .gbutton{background:white;color:black;transform:skew(-10deg);font-weight:900;margin:-4mm auto 0;position:relative;width:85%;padding:2mm;font-size:14px}
        .gbutton a{color:black}.gmedia small{grid-column:1/-1;text-align:left;font-weight:bold}
        .gfoot{background:black;display:grid;grid-template-columns:1.1fr 1fr;gap:4mm;padding:5mm;align-items:center;text-align:center;font-weight:bold;font-size:12px}
        .gfoot b{display:block;color:black;background:white;padding:2mm;font-size:19px}
        .gcontacts{margin-top:3mm;display:flex;justify-content:center;gap:3mm;flex-wrap:wrap}.gfoot a{color:white}
        .empty{display:grid;place-items:center;background:#eee;color:#555;min-height:25mm;font-size:13px}

        .techpage{padding:5mm 3mm;min-height:267mm;display:flex;flex-direction:column;gap:5mm}
        .techpage+.techpage{break-before:page}
        .techhead{border:2px solid #c2a500;display:grid;grid-template-columns:24mm 1fr 40mm;align-items:center;gap:2mm;padding:1mm;font-size:11px}
        .techhead img,.techhead .logotext{width:100%;height:25mm;object-fit:contain}
        .techhead strong{font:bold 23px Georgia,serif;white-space:nowrap}
        .techhead small{display:block;font-size:10px;line-height:1.4;margin-top:2mm}
        .techhead>div:last-child{border-left:1px solid #c2a500;padding-left:2mm;line-height:1.8}
        .techname{display:flex;background:black;color:white;align-items:center;justify-content:space-between;font-size:19px;gap:2mm}
        .techname b{padding:3mm;font-style:italic;overflow-wrap:anywhere}
        .techname span{background:#c9ae00;color:black;font-weight:900;padding:2mm 4mm;text-align:center;font-size:15px;min-width:65mm}
        .techhint{text-align:center;font-weight:bold;font-size:11px;margin-top:-4mm}
        .goldtitle{background:#c9ae00;color:black;padding:3mm;text-align:center;font-size:21px;font-weight:900;border-block:2px solid black}
        .band{display:flex;background:black;color:white;align-items:center;font-size:20px;text-align:center;font-weight:900;min-height:12mm}
        .band span{background:#c9ae00;color:black;padding:3mm 10mm;clip-path:polygon(0 0,100% 0,87% 100%,0 100%);width:31%}
        .band b{flex:1;padding:2mm;font-size:19px}
        .rmatable{width:85%!important;margin:0 auto;border-collapse:collapse;font-size:12px!important;table-layout:fixed}
        .rmatable th{background:#000;color:white;padding:1.5mm;font-weight:900;font-size:13px}
        .rmatable td{border:1px solid #777;padding:1.3mm 2mm!important;text-align:center;overflow-wrap:anywhere}
        .rmatable td:first-child{font-weight:bold;text-transform:uppercase;width:57%}
        .rmatable tbody td:nth-child(2){width:43%}
        .maparea{text-align:center}
        .maparea img,.maparea .empty{width:65%;height:63mm;object-fit:contain;margin:auto;border:1px solid #333}
        .maparea p{margin:1mm;color:black;font-size:12px}
        .desccols{border:2px solid #c9ae00;display:grid;grid-template-columns:1fr 1fr;gap:5mm;padding:3mm;min-height:63mm;font-size:13px}
        .desccols ul{padding-left:5mm;margin:2mm 0}.desccols li{margin-bottom:1mm}
        .endband{height:12mm;background:linear-gradient(115deg,#000 0 74%,#c9ae00 74%);margin-top:auto}
        .near{width:94%!important}.near th:first-child{width:60%}
        .near td:first-child{text-align:left;font-weight:normal;text-transform:none}
        .techlinks{text-align:center;display:flex;justify-content:center;gap:4mm;font-size:12px}
        .techgallery{display:grid;grid-template-columns:repeat(3,1fr);gap:3mm}
        .techgallery img{width:100%;height:47mm;object-fit:cover}
        .contactfoot{display:grid;grid-template-columns:28mm 1fr;gap:4mm;align-items:center;border-block:2px solid black;padding:3mm 0;margin-top:auto}
        .contactfoot img,.contactfoot .logotext{width:100%;height:28mm;object-fit:contain}
        .contactfoot .logotext{background:#000;color:#c9ae00!important;padding:0}
        .contactfoot>div{background:#c9ae00;padding:4mm;font-size:14px}
        .contactfoot p{color:black;margin:2mm 0;font-weight:bold}.contactfoot a{color:black}
        @media screen and (max-width:760px){#sheet-wrap{overflow-x:auto}}
        @media print{.sheet.global,.sheet.technical{width:190mm;margin:0;padding:0}.globalpage{break-inside:avoid}.techpage{min-height:267mm;padding:3mm 2mm;gap:4mm}.techpage+.techpage{break-before:page}.rmatable tr{break-inside:avoid}.band{break-after:avoid}}
    </style>
</head>
<body>
<div id="previewbar" class="toolbar">
    <button onclick="window.print()">Imprimir / Guardar PDF</button>
    <a class="btn light" href="{{ route('marketing.propias.imprimir', [$f, $tipo === 'global' ? 'tecnica' : 'global']) }}">Ver {{ $tipo === 'global' ? 'Ficha Técnica' : 'Ficha Global' }}</a>
    <a class="btn light" href="{{ route('marketing.propias.edit', $f) }}">Volver a editar</a>
</div>

@php
    $logoHtml = $logo ? '<img src="' . e($logo) . '" alt="RMA">' : '<div class="logotext">RMA</div>';
    $enlace = fn ($url, $texto) => $esUrl($url) ? '<a href="' . e($url) . '">' . e($texto) . '</a>' : '';
    $img = fn ($src, $alt = 'Fotografía del inmueble') => $src ? '<img src="' . e($src) . '" alt="' . e($alt) . '">' : '<div class="empty">Fotografía pendiente</div>';
@endphp

<div id="sheet-wrap">
@if($tipo === 'global')
    <div class="sheet global">
        <article class="globalpage">
            <div class="gtop">
                <div class="gcover">
                    {!! $img($foto(0)) !!}
                    <div class="ribbon">{{ $f->incluye_mantenimiento === 'Sí' ? 'INCLUYE MANTENIMIENTO' : mb_strtoupper($f->zona ?: $f->tipo_inmueble) }}</div>
                </div>
                <div class="ginfo">
                    <div class="gbrand">RMA<small>INMOBILIARIA</small></div>
                    <div class="gprice"><span>$</span> {{ $precio }}</div>
                    <div class="gop">EN {{ $operacion }}</div>
                    <div class="gname">{{ $f->nombre }}</div>
                    <h3>CARACTERÍSTICAS</h3>
                    <div class="gtiles">
                        @forelse($tiles as [$icono, $texto, $sub])
                            <div>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">{!! $iconos[$icono] !!}</svg>
                                <strong>{{ $texto }}@if($sub)<small>{{ $sub }}</small>@endif</strong>
                            </div>
                        @empty
                            <p>Características por confirmar</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="gmedia">
                <div>
                    {!! $img($foto(1)) !!}
                    <div class="gbutton">{!! $enlace($f->url_fotos, '▧ FOTOS') ?: 'FOTOS' !!}</div>
                </div>
                <div>
                    {!! $img($foto(2)) !!}
                    <div class="gbutton">{!! $enlace($f->url_video, '▶ VIDEO YOUTUBE') ?: 'VIDEO PENDIENTE' !!}</div>
                </div>
                <small>¡PULSA LOS ÍCONOS!</small>
            </div>
            <div class="gfoot">
                <div>
                    <b>¡CONTÁCTANOS!</b>
                    <div class="gcontacts">{!! $enlace($facebook, 'Facebook') !!} {!! $enlace($wa, 'WhatsApp') !!} {!! $enlace($f->url_google_maps, 'Ubicación') !!}</div>
                </div>
                <div>{!! $enlace($f->url_descripcion, 'ⓘ DESCRIPCIÓN DETALLADA') ?: 'DESCRIPCIÓN DETALLADA: CONSULTA LA FICHA TÉCNICA' !!}</div>
            </div>
        </article>
    </div>
@else
    @php
        $tabla = function (string $titulo, array $filas) use ($val) {
            $html = '<table class="rmatable"><thead><tr><th colspan="2">' . e($titulo) . '</th></tr></thead><tbody>';
            foreach ($filas as [$k, $v]) {
                $html .= '<tr><td>' . e($k) . '</td><td>' . e($val($v)) . '</td></tr>';
            }
            return $html . '</tbody></table>';
        };
        $banda = fn ($t) => '<div class="band"><span>RMA</span><b>' . e($t) . '</b></div>';
    @endphp
    <div class="sheet technical">
        <article class="techpage">
            <div class="techhead">
                {!! $logoHtml !!}
                <div>
                    <strong>RMA INMOBILIARIA</strong>
                    <small>Prol. Constituyentes Ote. 101<br>Fraccionamiento Zen, Mirador<br>76246 Santiago de Querétaro, Qro.</small>
                </div>
                <div>{!! $enlace($wa, 'WhatsApp') !!}<br>{!! $enlace($facebook, 'Facebook') !!}<br>442-598-3528</div>
            </div>
            <div class="techname">
                <b>{{ mb_strtoupper($f->nombre) }}</b>
                <span>PRECIO {{ $operacion }}<br>${{ $precio }} MXN</span>
            </div>
            <div class="techhint">PULSA LOS ENLACES PARA VER INFORMACIÓN ADICIONAL.</div>
            <div class="goldtitle">DATOS GENERALES</div>
            {!! $tabla('TIPO DE INMUEBLE', [['Tipo', $f->tipo_inmueble]]) !!}
            {!! $tabla('CARACTERÍSTICAS', [
                ['Plantas', $f->plantas],
                ['Habitaciones', $f->recamaras],
                ['Baños', $num($f->banos === '' ? null : $f->banos)],
                ['Estacionamientos', $f->estacionamientos],
                ['Terreno m²', $num($f->terreno_m2)],
                ['Construcción m²', $num($f->construccion_m2)],
                ['¿Está en condominio?', $f->condominio],
                ['¿Acepta mascotas?', $f->acepta_mascotas],
                ['¿Está amueblado?', $f->amueblado],
                ['Cupo máximo de personas', $f->cupo_maximo],
            ]) !!}
            {!! $banda('UBICACIÓN') !!}
            <div class="maparea">
                @if($mapa)
                    <img src="{{ $mapa }}" alt="Mapa de ubicación">
                @else
                    <div class="empty">Imagen de ubicación pendiente</div>
                @endif
                <p>{{ $f->zona }} {{ $f->domicilio }}</p>
                {!! $enlace($f->url_google_maps, 'Ver ubicación en Google Maps') !!}
            </div>
        </article>

        <article class="techpage">
            {!! $banda('DESCRIPCIÓN') !!}
            <div class="desccols">
                <div><b>DESCRIPCIÓN:</b><ul>@foreach($f->lineas('caracteristicas') as $l)<li>{{ $l }}</li>@endforeach</ul></div>
                <div><b>AMENIDADES</b><ul>@foreach($f->lineas('amenidades') as $l)<li>{{ $l }}</li>@endforeach</ul></div>
            </div>
            {!! $banda('DATOS DEL CONTRATO') !!}
            {!! $tabla('DATOS DEL CONTRATO', [
                ['Descripción del uso del inmueble', $f->uso_inmueble],
                ['Vigencia mínima del contrato', $f->vigencia_minima],
                ['¿Acepta contrato con aval (sin póliza)?', $f->aval_sin_poliza],
                ['Penalización por terminación anticipada', $f->penalizacion_anticipada],
                ['¿Pago a cuenta o efectivo?', $f->forma_pago],
                ['Plazo de gracia', $f->plazo_gracia],
                ['Póliza jurídica', $f->poliza_juridica],
                ['¿Puede facturar?', $f->facturacion],
            ]) !!}
            {!! $tabla('SERVICIOS DEL INMUEBLE', [
                ['Internet dentro de la zona', $f->internet],
                ['Servicio de agua', $f->agua],
                ['Servicio de gas', $f->gas],
                ['¿Incluye mantenimiento?', $f->incluye_mantenimiento],
            ]) !!}
            <div class="endband"></div>
        </article>

        <article class="techpage">
            {!! $banda('BENEFICIOS DE LA UBICACIÓN') !!}
            <table class="rmatable near">
                <thead><tr><th>LUGAR / VIALIDAD</th><th>KM</th><th>TIEMPO</th></tr></thead>
                <tbody>
                    @forelse($f->beneficios_ubicacion ?? [] as $b)
                        <tr><td>{{ $b['lugar'] }}</td><td>{{ $b['km'] }}</td><td>{{ $b['tiempo'] }}</td></tr>
                    @empty
                        <tr><td colspan="3">Información pendiente de verificar</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="techlinks">
                {!! $enlace($f->url_google_maps, 'Google Maps') !!}
                {!! $enlace($f->url_video, 'Video') !!}
                {!! $enlace($f->url_fotos, 'Fotografías') !!}
                {!! $enlace($f->url_descripcion, 'Descripción') !!}
            </div>
            @if(count($fotos))
                <div class="techgallery">
                    @foreach(array_slice($fotos, 0, 3) as $src)
                        <img src="{{ $src }}" alt="Fotografía del inmueble">
                    @endforeach
                </div>
            @endif
            <div class="contactfoot">
                {!! $logoHtml !!}
                <div>
                    <b>Para más información puedes comunicarte a:</b>
                    <p>{!! $enlace($wa, 'WhatsApp') !!} {{ $f->telefono_contacto }} · 442-598-3528</p>
                    <p>rma.inmobiliariaqro@gmail.com</p>
                </div>
            </div>
        </article>
    </div>
@endif
</div>
</body>
</html>

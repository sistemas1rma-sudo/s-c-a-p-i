@php
    /** @var \App\Models\FichaMarketing $ficha */
    $f = $ficha;
    $rma = config('rma');
    $esUrl = fn ($u) => is_string($u) && preg_match('#^https?://#i', $u);
    $val = fn ($v) => ($v === null || trim((string) $v) === '') ? 'Por confirmar' : $v;
    $num = fn ($n) => ($n === null || $n === '') ? null : rtrim(rtrim(number_format((float) $n, 2, '.', ','), '0'), '.');
    $digitos = fn ($t) => preg_replace('/\D/', '', (string) $t);

    $telAsesor = $f->telefono_contacto ?: $rma['telefono_contacto'];
    $waAsesor = 'https://wa.me/52' . $digitos($telAsesor);
    $mapsUrl = $esUrl($f->url_google_maps) ? $f->url_google_maps : null;

    $datosGenerales = array_values(array_filter([
        ['exp', 'T2:', $num($f->terreno_m2)],
        ['m2', 'M2:', $num($f->construccion_m2)],
        ['house', 'Prototipo:', $f->prototipo],
        ['bed', 'Habitaciones:', $f->recamaras],
        ['bath', 'Baños:', $num($f->banos)],
        ['car', 'Cocheras:', $f->estacionamientos],
        ['layers', 'Materiales:', $f->materiales],
    ], fn ($r) => $r[2] !== null && $r[2] !== ''));

    $parrafos = $f->parrafos('descripcion');
    $amenidades = $f->lineas('amenidades');
    // Columnas según cuántas amenidades haya: 1-4 ocupan todo el ancho en una fila
    $nAmen = count($amenidades);
    $colsAmen = $nAmen <= 4 ? max($nAmen, 1) : (in_array($nAmen, [5, 6, 9]) ? 3 : 4);
    $largoNombre = mb_strlen($f->nombre);
    $precioTexto = '$' . $f->precioFormateado() . ' MXN';

    $mantenimiento = $f->incluye_mantenimiento;
    if ($mantenimiento === 'Sí' && $f->costo_mantenimiento) {
        $mantenimiento .= ' (' . $f->costo_mantenimiento . ')';
    }

    $contrato = [
        ['home', 'Descripción del uso del inmueble', $f->uso_inmueble],
        ['cal', 'Vigencia mínima del contrato', $f->vigencia_minima],
        ['doc', '¿Acepta contrato con aval (sin póliza)?', $f->aval_sin_poliza],
        ['warn', 'Penalización por terminación anticipada', $f->penalizacion_anticipada],
        ['card', '¿Pago a cuenta o efectivo?', $f->forma_pago],
        ['clock', '¿Se otorga plazo de gracia?', $f->plazo_gracia],
    ];
    if ($f->poliza_juridica) {
        $contrato[] = ['shield', 'Póliza jurídica', $f->poliza_juridica];
        $contrato[] = ['doc', '¿Puede facturar?', $f->facturacion];
    } else {
        $contrato[] = ['shield', 'Póliza jurídica ¿puede facturar?', $f->facturacion];
    }

    $grupos = $f->beneficiosAgrupados();
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ficha técnica {{ $f->nombre }} · RMA Inmobiliaria</title>
<link rel="stylesheet" href="{{ asset('fonts/fichas/fonts.css') }}">
<style>
@page{size:8.5in 11in;margin:0}
:root{--y:#cdb303;--yd:#b39d02;--k:#232323;--line:#d6d6d6;--ink:#1d1d1d;--pad:.5in}
*{box-sizing:border-box;margin:0;padding:0}
html,body{-webkit-print-color-adjust:exact;print-color-adjust:exact}
body{font-family:Barlow,Arial,sans-serif;color:var(--ink);background:#f4f4f4;font-size:10.5pt;line-height:1.35}
.page{width:8.5in;height:11in;padding:.4in .55in .36in;display:flex;flex-direction:column;gap:.14in;overflow:hidden;background:#f4f4f4;break-after:page;page-break-after:always}
.page:last-child{break-after:auto;page-break-after:auto}
svg.i{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex:none}
a{color:inherit;text-decoration:none}

/* Página 1 */
.brand{position:relative;flex:none;background:var(--k);color:#fff;border-radius:12px;display:grid;grid-template-columns:1.2in 1fr;gap:.3in;padding:.17in .3in .2in;overflow:hidden;box-shadow:0 3px 6px #0003}
.brand img{width:1.15in;display:block}
.brand .info{border-left:1.5px solid #5a5a5a;padding-left:.3in;display:flex;flex-direction:column;justify-content:center;gap:7px;position:relative;z-index:1}
.brand .row{display:flex;align-items:center;gap:11px;font-size:14pt;font-weight:500}
.brand .row.addr{font-size:10.5pt;font-weight:400;line-height:1.4;align-items:flex-start;max-width:3.4in}
.brand .row svg{color:var(--y);width:22px;height:22px}
.brand .stripe{position:absolute;right:-.3in;bottom:.12in;width:2.4in;height:.24in;background:var(--y);transform:rotate(-20deg)}
.brand .stripe2{position:absolute;right:-.4in;bottom:-.08in;width:1.9in;height:.15in;background:var(--y);transform:rotate(-20deg)}

.title{flex:none;background:var(--k);display:grid;grid-template-columns:1fr 2.75in;border-radius:10px;overflow:hidden;box-shadow:0 3px 6px #0003}
.title h1{background:var(--k);color:#fff;white-space:nowrap;font:800 23pt/1 Montserrat,Arial,sans-serif;display:flex;align-items:center;padding:0 .28in;letter-spacing:-.3px}
.price{background:var(--y);text-align:center;padding:7px 8px 7px 26px;clip-path:polygon(9% 0,100% 0,100% 100%,0 100%)}
.price b{display:block;font:700 13pt Montserrat,Arial,sans-serif}
.price strong{display:block;font:800 19pt/1.15 Montserrat,Arial,sans-serif;white-space:nowrap}
.price small{display:block;font-size:6.6pt;font-weight:600;white-space:nowrap;margin-top:2px}
.note{flex:none;background:#e9e9e9;border:1px solid var(--line);border-radius:8px;font:600 9.5pt "Barlow Semi Condensed",Arial,sans-serif;display:flex;align-items:center;gap:9px;padding:8px 14px;text-transform:uppercase}

.h2line{flex:none;display:flex;align-items:center;gap:16px;font:700 17pt Montserrat,Arial,sans-serif;letter-spacing:3px;justify-content:center;white-space:nowrap}
.h2line:before,.h2line:after{content:"";height:2.5px;width:1.1in;background:var(--y)}
.gen{flex:none;display:grid;grid-template-columns:1fr 2.65in;gap:.18in}
.kv{background:#e9e9e9;border:1px solid var(--line);border-radius:10px;padding:6px 14px}
.kv div{display:grid;grid-template-columns:28px 1fr 1.1in;align-items:center;gap:10px;border-bottom:1px solid #d0d0d0;padding:4.6px 0;font:600 11.5pt "Barlow Semi Condensed",Arial,sans-serif;text-transform:uppercase}
.kv div:last-child{border:0}
.kv div span:last-child{text-align:center;font-size:12.5pt}
.kv svg{color:var(--yd);width:22px;height:22px}
.map{display:flex;flex-direction:column;gap:10px}
.map .m{display:block;flex:1 1 0;min-height:0;border-radius:10px;border:1px solid var(--line);overflow:hidden;background:#f7f7f7}
.map .m svg{width:100%;height:100%;display:block}
.btn{background:var(--k);color:#fff;border-radius:8px;display:flex;align-items:center;justify-content:center;gap:8px;padding:9px;white-space:nowrap;font:500 12pt Barlow,Arial,sans-serif}
.btn svg{color:var(--y);width:20px;height:20px}

.bandh{flex:none;position:relative;background:var(--k);color:#fff;border-radius:10px;text-align:center;font:700 17pt Montserrat,Arial,sans-serif;letter-spacing:3px;padding:8px;overflow:hidden;box-shadow:0 3px 6px #0003}
.bandh:before,.bandh:after{content:"";position:absolute;top:0;bottom:0;background:var(--y)}
.bandh:before{right:.62in;width:.55in;clip-path:polygon(.22in 0,100% 0,calc(100% - .22in) 100%,0 100%)}
.bandh:after{right:0;width:.62in;clip-path:polygon(.3in 0,100% 0,100% 100%,.08in 100%)}
.bandh span{position:relative;z-index:1}
.desc{flex:none;background:#e9e9e9;border:1px solid var(--line);border-radius:10px;padding:12px 18px;text-align:justify;font-size:11pt;line-height:1.45;display:flex;flex-direction:column;gap:8px}
.foot{margin-top:auto;flex:none;height:.3in;border-radius:8px;background:var(--k);position:relative;overflow:hidden;box-shadow:0 3px 6px #0003}
.foot:after{content:"";position:absolute;top:0;right:0;bottom:0;width:29%;background:var(--y);clip-path:polygon(.22in 0,100% 0,100% 100%,0 100%)}

/* Encabezados RMA | título */
.rmah{position:relative;flex:none;height:.56in;background:var(--k);color:#fff;border-radius:10px;overflow:hidden;display:flex;align-items:center;box-shadow:0 3px 6px #0003}
.rmah .y{position:absolute;inset:0 auto 0 0;width:28%;background:var(--y);clip-path:polygon(0 0,100% 0,80% 100%,0 100%);display:flex;align-items:center;padding-left:.32in;font:800 24pt Montserrat,Arial,sans-serif;color:#111;letter-spacing:1.5px}
.rmah .t{margin-left:26%;flex:1;text-align:center;white-space:nowrap;font:700 19pt Montserrat,Arial,sans-serif;letter-spacing:3px;padding-right:.1in}
.rmah .t.s{font-size:17pt;letter-spacing:1.5px}

/* Página 2 */
.box{flex:none;border:1px solid var(--line);border-radius:10px;overflow:hidden;background:#fafafa;box-shadow:0 2px 5px #0002}
.box>h3{background:var(--k);color:#fff;text-align:center;font:700 12.5pt Montserrat,Arial,sans-serif;letter-spacing:2px;padding:6.5px}
.box>h3.yl{background:var(--y);color:#111}
.amen{display:grid;grid-template-columns:repeat(4,1fr);padding:9px 6px}
.amen div{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:9px;text-align:center;font:600 11pt "Barlow Semi Condensed",Arial,sans-serif;text-transform:uppercase;border-right:1px solid var(--line);padding:4px 6px;min-height:.88in}
.amen div:last-child{border:0}
.amen svg{width:40px;height:40px;stroke-width:1.5}
table{width:100%;border-collapse:collapse}
td,th{border-bottom:1px solid var(--line);vertical-align:middle}
tr:last-child td{border-bottom:0}
.t2 td{font:600 10.5pt "Barlow Semi Condensed",Arial,sans-serif;text-transform:uppercase;padding:5px 12px}
.p2 .t2 td{padding:5.5px 12px}
.p1{gap:.18in}.p2{gap:.15in}
.p1 .kv div{padding:6px 0}
.t2 td:first-child{width:44px;padding-right:0}
.t2 td:last-child{text-align:center;border-left:1px solid var(--line);width:38%}
.t2.c td:last-child{width:24%}
.t2 svg{width:20px;height:20px;display:block}
.t2 th{background:var(--k);color:#fff;font:600 10.5pt "Barlow Semi Condensed",Arial,sans-serif;text-transform:uppercase;text-align:center;padding:6px 12px}
.t2 th+th{border-left:1px solid #555}

/* Página 3 */
.dist th{background:var(--k);color:#fff;font:700 10.5pt "Barlow Semi Condensed",Arial,sans-serif;text-transform:uppercase;padding:6px 12px;text-align:left;white-space:nowrap}
.dist.yl th{background:var(--y);color:#111}
.dist td{font-size:10.5pt;padding:4px 12px;white-space:nowrap}
.dist td+td,.dist th+th{border-left:1px solid var(--line);text-align:center;width:1.05in}
.dist th+th{border-left-color:#0003}

.contact{flex:none;border-top:2.5px solid var(--y);border-bottom:2.5px solid var(--y);display:grid;grid-template-columns:1.05in 1fr;gap:.35in;padding:.12in .1in;margin-top:auto;align-items:center}
.contact img{width:1.02in;display:block}
.contact p{font-size:11.5pt;margin-bottom:4px}
.contact .row{display:flex;align-items:center;gap:12px;font-size:14pt;font-weight:500;margin-top:5px}
.contact .row svg{width:22px;height:22px;color:var(--yd)}
.contact .row.mail{font-size:13pt}
.terms{flex:none;text-align:center;font:600 9pt "Barlow Semi Condensed",Arial,sans-serif;text-transform:uppercase;letter-spacing:.3px}
.terms a{display:block;font-size:10pt;margin-top:2px}

.dl{display:none}
@media screen{
body{background:#e6e6e6}
.doc{padding:24px 12px 40px;display:flex;flex-direction:column;align-items:center;gap:24px}
.page{width:100%;max-width:8.5in;height:auto;overflow:visible;border-radius:6px;box-shadow:0 4px 18px #0002;padding:clamp(16px,5vw,.45in)}
.foot,.contact{margin-top:6px}
.dl{display:flex;justify-content:center;width:100%;max-width:8.5in}
.dl a{display:inline-flex;align-items:center;gap:10px;background:var(--k);color:#fff;font:600 12pt Montserrat,Arial,sans-serif;padding:12px 22px;border-radius:10px;box-shadow:0 3px 8px #0003}
.dl a:hover{background:#000}
.dl a svg{color:var(--y);width:20px;height:20px}
a:focus-visible{outline:3px solid var(--y);outline-offset:3px}
}
@media screen and (max-width:680px){
.brand{grid-template-columns:1fr;justify-items:center;gap:14px;padding:18px}
.brand .info{border-left:0;padding-left:0;border-top:1.5px solid #5a5a5a;padding-top:14px;width:100%}
.brand .row{font-size:12.5pt}
.brand .row.addr{font-size:10pt;max-width:none}
.title{grid-template-columns:1fr}
.title h1{white-space:normal;font-size:20pt;padding:14px 18px}
.price{clip-path:none;padding:10px}
.price small{white-space:normal}
.note{font-size:8.5pt}
.h2line{font-size:14pt;letter-spacing:2px;gap:10px}
.h2line:before,.h2line:after{width:28px}
.gen{grid-template-columns:1fr}
.kv div{grid-template-columns:24px 1fr auto;font-size:10.5pt}
.map .m{flex:none;height:190px}
.bandh{font-size:14pt}
.desc{font-size:10.5pt;padding:12px 14px;text-align:left}
.rmah{height:50px}
.rmah .y{width:30%;font-size:15pt;padding-left:12px}
.rmah .t{margin-left:27%;font-size:11.5pt;letter-spacing:1px}
.rmah .t.s{font-size:9.5pt;letter-spacing:.3px}
.box>h3{font-size:11pt;letter-spacing:1px}
.amen{grid-template-columns:repeat(2,minmax(0,1fr))}
.amen div{border-bottom:1px solid var(--line);font-size:9.5pt;min-height:90px}
.amen div:nth-child(2n){border-right:0}
.amen div:nth-child(n+3){border-bottom:0}
.amen svg{width:34px;height:34px}
.t2 td,.p2 .t2 td{font-size:9.5pt;padding:7px 8px}
.t2 td:first-child{width:30px}
.t2 td:last-child{width:36%}
.t2 th{font-size:9pt;padding:6px 8px}
.dist th,.dist td{font-size:9.5pt;padding:6px 8px;white-space:normal}
.dist td+td,.dist th+th{width:62px;white-space:nowrap}
.contact{grid-template-columns:1fr;justify-items:center;gap:12px}
.contact>div{display:flex;flex-direction:column;align-items:center;text-align:center}
.contact .row{font-size:12.5pt}
.contact .row.mail{font-size:11pt}
.terms a{overflow-wrap:break-word}
.dl a{font-size:10.5pt}
}
/* Ajustes SCAPI */
.map .m img{width:100%;height:100%;object-fit:cover;display:block}
/* Textos largos: bajan de renglón en lugar de encimarse con el campo de al lado */
.title{align-items:stretch}
.title h1{white-space:normal;overflow-wrap:break-word;line-height:1.1;padding:.12in .28in}
.title h1.largo{font-size:19pt}
.title h1.muy-largo{font-size:15pt}
.price{display:flex;flex-direction:column;justify-content:center}
.price strong{white-space:normal;overflow-wrap:break-word}
.price strong.largo{font-size:15pt}
.kv div{grid-template-columns:28px minmax(0,1fr) minmax(1.1in,46%)}
.kv div span{min-width:0;overflow-wrap:break-word;line-height:1.15}
.t2 td,.amen div,.desc,.dist td,.dist th{overflow-wrap:break-word}
.dist th,.dist td{white-space:normal}
.btn{white-space:normal;text-align:center}
.brand .row{overflow-wrap:break-word}
.desc ul{padding-left:18px;display:flex;flex-direction:column;gap:4px}
.amen{grid-template-columns:repeat(var(--cols,4),minmax(0,1fr));row-gap:10px}
.amen div{border-right:1px solid var(--line)}
.amen.cols-1 div,.amen.cols-2 div:nth-child(2n),.amen.cols-3 div:nth-child(3n),.amen.cols-4 div:nth-child(4n),.amen div:last-child{border-right:0}
.empty-box{padding:14px;text-align:center;font:600 10.5pt "Barlow Semi Condensed",Arial,sans-serif;text-transform:uppercase;color:#555}
.dl{gap:10px;flex-wrap:wrap}
.dl button{font:inherit;border:0;cursor:pointer}
.dl .light{background:#fff;color:var(--k)}
.dl .light svg{color:var(--yd)}

/* Auto-ajuste: si una hoja no cabe, se compacta por niveles (c1 → c3) antes de imprimir */
.medir .page{width:8.5in!important;max-width:none!important;height:auto!important;min-height:0!important;padding:.4in .55in .36in!important;overflow:visible!important}
.medir .foot,.medir .contact{margin-top:0!important}
.page.c1{gap:.1in}
.page.c1 .kv div{padding:3px 0}
.page.c1 .t2 td,.page.c1.p2 .t2 td{padding:3.5px 12px}
.page.c1 .dist td{padding:2.5px 12px}
.page.c1 .desc{font-size:10pt;line-height:1.35;padding:9px 16px}
.page.c1 .amen div{min-height:.7in;gap:6px}
.page.c1 .amen svg{width:32px;height:32px}
.page.c1 .brand{padding:.12in .3in .14in}
.page.c2 .kv div{font-size:10pt}
.page.c2 .t2 td,.page.c2 .t2 th{font-size:9.5pt;padding:2.5px 10px}
.page.c2 .dist td,.page.c2 .dist th{font-size:9.5pt;padding:2px 10px}
.page.c2 .desc{font-size:9.5pt}
.page.c2 .rmah{height:.46in}
.page.c2 .box>h3{padding:4px;font-size:11pt}
.page.c2 .contact{padding:.06in .1in}
.page.c3{gap:.06in;padding-top:.3in;padding-bottom:.28in}
.page.c3 .kv div,.page.c3 .t2 td,.page.c3 .dist td,.page.c3 .desc{font-size:8.8pt}
.page.c3 .title h1{font-size:15pt}
.page.c3 .h2line,.page.c3 .bandh{font-size:14pt}
/* Exportar a PDF: cada hoja con la geometría exacta de impresión */
.exportando .page{width:8.5in!important;max-width:none!important;height:auto!important;min-height:11in!important;border-radius:0!important;box-shadow:none!important;overflow:visible!important}
.exportando .page:not(.c3){padding:.4in .55in .36in!important}
.exportando .foot,.exportando .contact{margin-top:auto!important}
@media print{.dl{display:none!important}.page{height:auto;min-height:10.98in;overflow:visible}}
</style>
</head>
<body>
@include('marketing.propias._simbolos_svg')

<div class="doc">
<div class="dl">
  <a href="#" id="guardar-pdf"><svg class="i"><use href="#doc"/></svg>Guardar</a>
  <a class="light" href="{{ route('marketing.propias.imprimir', [$f, 'global']) }}"><svg class="i"><use href="#ext"/></svg>Ver Ficha Global</a>
  <a class="light" href="{{ route('marketing.propias.edit', $f) }}"><svg class="i"><use href="#gear"/></svg>Volver a editar</a>
</div>

<!-- Página 1 -->
<section class="page p1">
  <div class="brand">
    <img src="{{ asset('img/logo-rma-blanco.png') }}" alt="RMA Inmobiliaria">
    <div class="info">
      <div class="row addr"><svg class="i"><use href="#pin"/></svg><span>{{ $rma['direccion'] }}</span></div>
      <a class="row" href="{{ $waAsesor }}"><svg class="i"><use href="#wa"/></svg>{{ $telAsesor }}</a>
      <a class="row" href="{{ $rma['facebook_url'] }}"><svg class="i"><use href="#fb"/></svg>{{ $rma['facebook_nombre'] }}</a>
      <a class="row" href="tel:+52{{ $digitos($rma['telefono_oficina']) }}"><svg class="i"><use href="#ph"/></svg>{{ $rma['telefono_oficina'] }}</a>
    </div>
    <i class="stripe"></i><i class="stripe2"></i>
  </div>

  <div class="title">
    <h1 class="{{ $largoNombre > 34 ? 'muy-largo' : ($largoNombre > 22 ? 'largo' : '') }}">{{ mb_strtoupper($f->nombre) }}</h1>
    <div class="price"><b>PRECIO {{ mb_strtoupper($f->operacion) === 'VENTA' ? 'VENTA' : 'RENTA' }}</b><strong class="{{ mb_strlen($precioTexto) > 16 ? 'largo' : '' }}">{{ $precioTexto }}</strong></div>
  </div>
  <div class="note"><svg class="i"><use href="#hand"/></svg>Nota: haz clic en los iconos para ver información adicional.</div>

  <h2 class="h2line">DATOS GENERALES</h2>
  <div class="gen">
    <div class="kv">
      @forelse($datosGenerales as [$icono, $etiqueta, $valor])
        <div><svg class="i"><use href="#{{ $icono }}"/></svg><span>{{ $etiqueta }}</span><span>{{ $valor }}</span></div>
      @empty
        <div><svg class="i"><use href="#house"/></svg><span>Tipo:</span><span>{{ $f->tipo_inmueble }}</span></div>
      @endforelse
    </div>
    <div class="map">
      @if($mapa)
        <a class="m" @if($mapsUrl) href="{{ $mapsUrl }}" @endif><img src="{{ $mapa }}" alt="Mapa de ubicación"></a>
      @else
        <a class="m" @if($mapsUrl) href="{{ $mapsUrl }}" @endif><svg viewBox="0 0 120 130" preserveAspectRatio="xMidYMid slice">
          <rect width="120" height="130" fill="#f4f4f4"/>
          <g stroke="#dcdcdc" stroke-width="5" fill="none"><path d="M-5 30L125 18M-5 70L125 62M-5 108L125 104M28 -5L22 135M70 -5L76 135M104 -5L100 135"/></g>
          <g stroke="#e6e6e6" stroke-width="2.5" fill="none"><path d="M-5 50L125 41M-5 90L125 84M48 -5L48 135M88 -5L92 135M10 -5L4 135"/></g>
          <path d="M60 78s-13-11-13-21a13 13 0 0 1 26 0c0 10-13 21-13 21z" fill="#cdb303"/><circle cx="60" cy="57" r="5" fill="#fff"/>
        </svg></a>
      @endif
      @if($mapsUrl)
        <a class="btn" href="{{ $mapsUrl }}"><svg class="i"><use href="#pin"/></svg>Ver ubicación<svg class="i" style="color:#fff"><use href="#ext"/></svg></a>
      @else
        <div class="btn"><svg class="i"><use href="#pin"/></svg>{{ $f->zona ?: 'Ubicación por confirmar' }}</div>
      @endif
    </div>
  </div>

  <div class="bandh"><span>DESCRIPCIÓN</span></div>
  <div class="desc">
    @if(count($parrafos))
      @foreach($parrafos as $p)<p>{{ $p }}</p>@endforeach
    @elseif(count($f->lineas('caracteristicas')))
      <ul>@foreach($f->lineas('caracteristicas') as $l)<li>{{ $l }}</li>@endforeach</ul>
    @else
      <p>Descripción por confirmar.</p>
    @endif
  </div>
  <div class="foot"></div>
</section>

<!-- Página 2 -->
<section class="page p2">
  <div class="rmah"><div class="y">RMA</div><div class="t">FICHA TÉCNICA</div></div>
  @if(count($amenidades))
  <div class="box">
    <h3>AMENIDADES</h3>
    <div class="amen cols-{{ $colsAmen }}" style="--cols:{{ $colsAmen }}">
      @foreach($amenidades as $a)
        <div><svg class="i"><use href="#{{ \App\Models\FichaMarketing::iconoAmenidad($a) }}"/></svg>{{ $a }}</div>
      @endforeach
    </div>
  </div>
  @endif
  <div class="box">
    <h3>PERFIL DEL ARRENDATARIO</h3>
    <table class="t2">
      <tr><td><svg class="i"><use href="#paw"/></svg></td><td>¿Acepta mascotas?</td><td>{{ $val($f->acepta_mascotas) }}</td></tr>
      <tr><td><svg class="i"><use href="#kids"/></svg></td><td>¿Acepta niños?</td><td>{{ $val($f->acepta_ninos) }}</td></tr>
      <tr><td><svg class="i"><use href="#brief"/></svg></td><td>Perfil profesional</td><td>{{ $val($f->perfil_profesional) }}</td></tr>
      <tr><td><svg class="i"><use href="#users"/></svg></td><td>Ocupación máxima</td><td>{{ $f->cupo_maximo ? $f->cupo_maximo . ' ' . ($f->cupo_maximo == 1 ? 'PERSONA' : 'PERSONAS') : 'Por confirmar' }}</td></tr>
    </table>
  </div>

  <div class="rmah"><div class="y">RMA</div><div class="t">DATOS DEL CONTRATO</div></div>
  <div class="box">
    <h3>DATOS DEL CONTRATO</h3>
    <table class="t2 c">
      @foreach($contrato as [$icono, $etiqueta, $valor])
        <tr><td><svg class="i"><use href="#{{ $icono }}"/></svg></td><td>{{ $etiqueta }}</td><td>{{ $val($valor) }}</td></tr>
      @endforeach
    </table>
  </div>

  <div class="box">
    <h3 class="yl">SERVICIOS DEL INMUEBLE</h3>
    <table class="t2">
      <tr><th colspan="2">Servicio</th><th>Compañía/Descripción</th></tr>
      <tr><td><svg class="i"><use href="#wifi"/></svg></td><td>Internet dentro de la zona</td><td>{{ $val($f->internet) }}</td></tr>
      <tr><td><svg class="i"><use href="#drop"/></svg></td><td>Servicio de agua</td><td>{{ $val($f->agua) }}</td></tr>
      <tr><td><svg class="i"><use href="#flame"/></svg></td><td>Servicio de gas</td><td>{{ $val($f->gas) }}</td></tr>
      <tr><td><svg class="i"><use href="#gear"/></svg></td><td>¿Incluye mantenimiento?</td><td>{{ $val($mantenimiento) }}</td></tr>
    </table>
  </div>
  <div class="foot"></div>
</section>

<!-- Página 3 -->
<section class="page">
  <div class="rmah"><div class="y">RMA</div><div class="t s">BENEFICIOS DE LA UBICACIÓN</div></div>
  @forelse($grupos as $categoria => $filas)
    <div class="box"><table class="dist {{ $loop->odd ? '' : 'yl' }}">
      <tr><th>{{ $categoria }}</th><th>KM</th><th>Tiempo</th></tr>
      @foreach($filas as $b)
        <tr><td>{{ $b['lugar'] }}</td><td>{{ $b['km'] }}</td><td>{{ $b['tiempo'] }}</td></tr>
      @endforeach
    </table></div>
  @empty
    <div class="box"><p class="empty-box">Información de la ubicación pendiente de verificar</p></div>
  @endforelse

  <div class="contact">
    <img src="{{ asset('img/logo-rma-negro.png') }}" alt="RMA Inmobiliaria">
    <div>
      <p>Para más información puedes comunicarte a:</p>
      <a class="row" href="https://wa.me/52{{ $digitos($rma['telefono_contacto']) }}"><svg class="i"><use href="#wa"/></svg>{{ $rma['telefono_contacto'] }}</a>
      <a class="row" href="tel:+52{{ $digitos($rma['telefono_contacto']) }}"><svg class="i"><use href="#ph"/></svg>{{ $rma['telefono_contacto'] }}</a>
      <a class="row mail" href="mailto:{{ $rma['email'] }}"><svg class="i"><use href="#mail"/></svg>{{ $rma['email'] }}</a>
    </div>
  </div>
  <p class="terms">Consulta nuestros términos y condiciones en<a href="{{ $rma['terminos_url'] }}">{{ preg_replace('#^https?://#', '', $rma['terminos_url']) }}</a></p>
</section>
</div>
<script>
// Si el contenido de una hoja no cabe en tamaño carta, se compacta por niveles para no partirla en dos.
(async () => {
  try { if (document.fonts) await document.fonts.ready; } catch (e) {}
  const alto = 11 * 96;
  document.body.classList.add('medir');
  document.querySelectorAll('.page').forEach(p => {
    for (const nivel of ['c1', 'c2', 'c3']) {
      if (p.scrollHeight <= alto) break;
      p.classList.add(nivel);
    }
  });
  document.body.classList.remove('medir');
})();
</script>
<script src="{{ asset('vendor/fichas-pdf/html-to-image-1.11.13.js') }}"></script>
<script src="{{ asset('vendor/fichas-pdf/jspdf-2.5.2.umd.min.js') }}"></script>
<script src="{{ asset('js/descargar-ficha.js') }}"></script>
<script>
document.getElementById('guardar-pdf').addEventListener('click', (e) => {
  e.preventDefault();
  descargarFicha({ selector: '.page', ancho: 8.5, alto: 11, nombre: @json('Ficha-Tecnica-' . (\Illuminate\Support\Str::slug($f->nombre) ?: 'RMA') . '.pdf'), boton: e.currentTarget });
});
</script>
</body>
</html>

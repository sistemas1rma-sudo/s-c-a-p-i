@php
    /** @var \App\Models\FichaMarketing $ficha */
    $f = $ficha;
    $rma = config('rma');
    $esUrl = fn ($u) => is_string($u) && preg_match('#^https?://#i', $u);
    $num = fn ($n) => ($n === null || $n === '') ? null : rtrim(rtrim(number_format((float) $n, 2, '.', ','), '0'), '.');
    $digitos = fn ($t) => preg_replace('/\D/', '', (string) $t);
    $foto = fn ($i) => $fotos[$i] ?? null;

    $esVenta = mb_strtolower($f->operacion) === 'venta';
    $entero = number_format(floor((float) $f->precio));
    $centavos = substr(number_format((float) $f->precio, 2, '.', ''), -2);
    $lenPrecio = mb_strlen($entero);
    $clasePrecio = $lenPrecio <= 5 ? '' : ($lenPrecio <= 7 ? 'p-m' : ($lenPrecio <= 9 ? 'p-l' : 'p-xl'));

    $telWa = $f->telefono_contacto ?: $rma['telefono_contacto'];
    $whatsapp = 'https://wa.me/52' . $digitos($telWa);
    $maps = $esUrl($f->url_google_maps) ? $f->url_google_maps : null;

    // Insignia sobre la portada
    $incluyeMant = $f->incluye_mantenimiento === 'Sí';
    $insignia = $incluyeMant ? 'Incluye mantenimiento' : ($f->zona ?: $f->tipo_inmueble);

    // Íconos de características: [ícono, número (opcional), texto]
    $tiene = fn ($t) => $f->tieneCaracteristica($t);
    $plural = fn ($n, $uno, $varios) => ((float) $n === 1.0) ? $uno : $varios;
    $candidatos = [
        $f->recamaras ? ['bed', $f->recamaras, $plural($f->recamaras, 'Habitación', 'Habitaciones') . ($tiene('clóset') || $tiene('closet') ? ' con clóset' : '')] : null,
        $tiene('comedor') ? ['dining', null, 'Espacio comedor'] : null,
        ($f->banos !== null && $f->banos !== '') ? ['toilet', $num($f->banos), $plural($f->banos, 'Baño', 'Baños')] : null,
        $f->estacionamientos ? ['car', $f->estacionamientos, $plural($f->estacionamientos, 'Auto', 'Autos')] : null,
        $tiene('cocina integral') ? ['kitchen', null, 'Cocina integral'] : null,
        $tiene('sala') ? ['sofa', null, 'Espacio sala'] : null,
        $tiene('patio trasero') ? ['tree', null, 'Patio trasero'] : null,
        $tiene('jardín') || $tiene('jardin') ? ['tree', null, 'Jardín'] : null,
        $tiene('terraza') || $tiene('roof') ? ['sun', null, $tiene('roof') ? 'Roof garden' : 'Terraza'] : null,
        $tiene('estudio') ? ['desk', null, 'Estudio'] : null,
        $f->construccion_m2 ? ['area', $num($f->construccion_m2), 'm² construcción'] : null,
        $f->terreno_m2 ? ['area', $num($f->terreno_m2), 'm² terreno'] : null,
    ];
    $tiles = array_slice(array_values(array_filter($candidatos)), 0, 6);
    $filasTiles = array_chunk($tiles, 3);

    $iconos = [
        'bed' => '<path d="M3 19v-7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v7M3 15h18M5 10V6.5A1.5 1.5 0 0 1 6.5 5h11A1.5 1.5 0 0 1 19 6.5V10M7 10V8.5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1V10M13 10V8.5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1V10"/>',
        'dining' => '<path d="M7 9h10M12 9v11M9 20h6M4 20v-8h3M4 12V6M20 20v-8h-3M20 12V6M11 6c0-1.2 1.5-1.4 1.5-2.6M13.5 6.5c0-.9.8-1.2.8-2"/>',
        'toilet' => '<path d="M7 3h8v5H7zM5 8h14v2.5a6 6 0 0 1-6 6h-2a6 6 0 0 1-6-6zM9 16.3L8 21h8l-1-4.7"/>',
        'car' => '<path d="M3 16v-3.5L5.2 7.5A2 2 0 0 1 7 6.3h10a2 2 0 0 1 1.8 1.2L21 12.5V16zM3 16v2.5h3V16M18 16v2.5h3V16M3 12.5h18"/><circle cx="7" cy="14.2" r="1"/><circle cx="17" cy="14.2" r="1"/>',
        'kitchen' => '<path d="M2 12h20v9H2zM2 15.5h20M8.5 12v9M15.5 12v9M8 8.5h8l2.5 3.5h-13zM10.5 4h3v4.5h-3zM4.5 14h2M11 14h2M17.5 14h2"/>',
        'sofa' => '<path d="M2 14v-2.5a2 2 0 0 1 4 0V13h9v-1.5a2 2 0 0 1 4 0V14M2 14v4h17v-4M4 18v2M17 18v2M6 11.5V9a2 2 0 0 1 2-2h5a2 2 0 0 1 2 2v2.5M22.5 20V9M20.5 4h4l-2 5z"/>',
        'tree' => '<path d="M12 3l6 8h-3l4 6H5l4-6H6zM12 17v4"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M5 19l2-2M17 7l2-2"/>',
        'desk' => '<path d="M3 10h18M5 10v10M19 10v10M13 10v6h6M8 6h4v4H8z"/>',
        'area' => '<path d="M3 3h18v18H3zM3 3l18 18M3 8V3h5M16 21h5v-5"/>',
    ];
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ficha global {{ $f->nombre }} · RMA Inmobiliaria</title>
<link rel="stylesheet" href="{{ asset('fonts/fichas/fonts.css') }}">
<style>
@page{size:8.5in 11.333in;margin:0}
:root{--y:#f2cf1d;--y2:#d8ab08;--k:#0b0b0b;--gold:linear-gradient(180deg,#fbe14a 0%,#f0c40f 55%,#d9a906 100%)}
*{box-sizing:border-box;margin:0;padding:0}
html,body{-webkit-print-color-adjust:exact;print-color-adjust:exact}
body{background:#2b2b2b;font-family:Montserrat,Arial,sans-serif;color:#fff}
a{color:inherit;text-decoration:none}
svg.i{fill:none;stroke:currentColor;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round}

.doc{padding:24px 12px 40px;display:flex;flex-direction:column;align-items:center;gap:18px;overflow-x:auto}
.toolbar{display:flex;gap:10px;flex-wrap:wrap;justify-content:center}
.toolbar a{display:inline-flex;align-items:center;gap:8px;background:#111;color:#fff;font:600 12pt Montserrat,Arial,sans-serif;padding:11px 20px;border-radius:10px;border:1px solid #444}
.toolbar a.prim{background:var(--y);color:#111;border-color:var(--y)}

.ficha{position:relative;flex:none;width:8.5in;height:11.333in;overflow:hidden;background:radial-gradient(120% 80% at 70% 35%,#1d1d1d 0%,#0b0b0b 60%,#050505 100%);box-shadow:0 6px 24px #0008}
.tri{position:absolute;background:var(--gold)}
.tri.a{left:0;top:0;width:1.6in;height:1.75in;clip-path:polygon(0 0,100% 0,0 100%)}
.tri.b{right:0;bottom:0;width:1.25in;height:1.65in;clip-path:polygon(100% 0,100% 100%,0 100%)}

/* Logo */
.logo{position:absolute;left:0;right:0;top:.12in;text-align:center;line-height:1}
.logo b{display:block;font:700 54pt/1 Cinzel,Georgia,serif;letter-spacing:.06em;position:relative}
.logo b sup{font:600 13pt Montserrat,Arial,sans-serif;position:absolute;margin-left:2px;top:4px}
.logo small{display:block;margin-top:5px;font:500 13pt Montserrat,Arial,sans-serif;letter-spacing:.32em;padding-left:.32em}
.logo svg{display:block;margin:6px auto 0;width:2.25in;height:.14in}

/* Portada */
.cover{position:absolute;left:0;top:1.38in;width:4.31in;height:5.22in;border:4px solid var(--y);border-left:0;border-radius:0 .3in .3in 0;overflow:hidden;background:#222}
.cover img,.ph img{width:100%;height:100%;object-fit:cover;display:block}
.vacio{width:100%;height:100%;display:grid;place-items:center;color:#888;font:600 11pt Montserrat,Arial,sans-serif;background:#1f1f1f;text-align:center;padding:10px}
.insignia{position:absolute;left:.3in;bottom:.16in;max-width:3.15in;display:flex;align-items:center;gap:10px;background:var(--gold);color:#111;border-radius:.35in;padding:.08in .26in .08in .12in;font:italic 900 14.5pt/1.05 Montserrat,Arial,sans-serif;text-transform:uppercase;box-shadow:0 3px 10px #0007}
.insignia svg{flex:none;width:.48in;height:.48in;stroke-width:2}
.insignia span{overflow-wrap:break-word}

/* Columna derecha */
.der{position:absolute;left:4.62in;right:.3in;top:1.42in;display:flex;flex-direction:column;align-items:center}
.op{width:100%;display:flex;align-items:center;justify-content:center;gap:14px;background:var(--gold);color:#111;border-radius:.24in;height:.76in;box-shadow:0 3px 10px #0007}
.op svg{width:.5in;height:.5in;stroke-width:1.9}
.op span{font:italic 800 26pt Montserrat,Arial,sans-serif}
.op strong{font:italic 900 32pt Montserrat,Arial,sans-serif;letter-spacing:.01em}
.precio{margin-top:.1in;font:800 56pt/1.05 Montserrat,Arial,sans-serif;letter-spacing:-.02em;white-space:nowrap;text-shadow:0 3px 8px #0009}
.precio small{font-size:.62em;letter-spacing:0}
.precio.p-m{font-size:48pt}.precio.p-l{font-size:40pt}.precio.p-xl{font-size:32pt}
.subraya{width:92%;height:7px;border-radius:50%;background:var(--gold);margin-top:.06in}
.carac{width:100%;margin-top:.2in;display:flex;align-items:center;gap:12px;font:700 12.5pt Montserrat,Arial,sans-serif;letter-spacing:.28em;white-space:nowrap}
.carac:before,.carac:after{content:"";flex:1;height:2px;background:var(--y)}
.tiles{width:100%;margin-top:.12in}
.fila{display:flex;justify-content:center}
.fila+.fila{border-top:2px solid var(--y);margin-top:.1in;padding-top:.1in}
.tile{flex:1 1 0;min-width:0;display:flex;flex-direction:column;align-items:center;justify-content:flex-start;text-align:center;padding:.05in .06in;min-height:1.05in}
.tile+.tile{border-left:2px solid var(--y)}
.tile svg{width:.74in;height:.6in;margin-bottom:6px}
.tile b{font:800 17pt/1 Montserrat,Arial,sans-serif}
.tile span{font:600 12pt/1.15 Montserrat,Arial,sans-serif;overflow-wrap:break-word}

/* Fotos inferiores */
.ph{position:absolute;top:6.79in;width:3.98in;height:2.23in;border:4px solid var(--y);border-radius:.22in;overflow:hidden;background:#222}
.ph.uno{left:.2in}.ph.dos{right:.2in}
.boton{position:absolute;top:9.2in;width:2.62in;height:.56in;display:flex;align-items:center;justify-content:center;gap:16px;border:3px solid var(--y);border-radius:.3in;background:#0b0b0b;font:italic 800 15pt/1 Montserrat,Arial,sans-serif;text-transform:uppercase;text-align:center}
.boton.uno{left:1.16in}.boton.dos{left:4.73in}
.boton svg{width:.4in;height:.4in;flex:none;stroke-width:1.7}
.boton.inactivo{opacity:.55}

/* Contacto */
.contacto{position:absolute;left:50%;transform:translateX(-50%);top:10.12in;height:.6in;display:flex;align-items:center;gap:14px;background:var(--gold);color:#111;border-radius:.3in;padding:0 .3in;box-shadow:0 3px 10px #0007}
.contacto .cta{font:italic 900 17pt Montserrat,Arial,sans-serif;white-space:nowrap}
.contacto .sep{width:2px;height:.36in;background:#111}
.contacto .redes{display:flex;gap:12px}
.contacto .redes a{display:block;width:.36in;height:.36in}
.contacto .redes svg{width:100%;height:100%}

.exportando .ficha{box-shadow:none}
@media print{
  body{background:none}
  .doc{padding:0;display:block}
  .toolbar{display:none!important}
  .ficha{box-shadow:none}
}
</style>
</head>
<body>
<div class="doc">
  <div class="toolbar">
    <a class="prim" href="#" id="guardar-pdf">Guardar</a>
    <a href="{{ route('marketing.propias.imprimir', [$f, 'tecnica']) }}">Ver Ficha Técnica</a>
    <a href="{{ route('marketing.propias.edit', $f) }}">Volver a editar</a>
  </div>

  <main class="ficha" aria-label="Ficha global {{ $f->nombre }}">
    <div class="tri a"></div><div class="tri b"></div>

    <div class="logo">
      <b>RMA<sup>®</sup></b>
      <small>INMOBILIARIA</small>
      <svg viewBox="0 0 200 12" preserveAspectRatio="none"><path d="M2 10 Q100 -4 198 10 Q100 3 2 10z" fill="#f2cf1d"/></svg>
    </div>

    <div class="cover">
      @if($foto(0))
        <img src="{{ $foto(0) }}" alt="Fotografía principal de {{ $f->nombre }}">
      @else
        <div class="vacio">Fotografía #1 (portada) pendiente</div>
      @endif
      <div class="insignia">
        @if($incluyeMant)
          <svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5"/><path d="M7.5 12.3l3 3 6-6.3"/></svg>
        @else
          <svg class="i" viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
        @endif
        <span>{{ $insignia }}</span>
      </div>
    </div>

    <div class="der">
      <div class="op">
        <svg class="i" viewBox="0 0 24 24"><path d="M3 11.5L12 4l9 7.5M5.5 9.5V20h13V9.5M10 20v-5.5h4V20"/></svg>
        <span>EN</span><strong>{{ $esVenta ? 'VENTA' : 'RENTA' }}</strong>
      </div>
      <div class="precio {{ $clasePrecio }}">${{ $entero }}<small>.{{ $centavos }}</small></div>
      <div class="subraya"></div>
      <div class="carac">CARACTERÍSTICAS</div>
      <div class="tiles">
        @forelse($filasTiles as $fila)
          <div class="fila">
            @foreach($fila as [$icono, $numero, $texto])
              <div class="tile">
                <svg class="i" viewBox="0 0 {{ $icono === 'sofa' ? 26 : 24 }} 24">{!! $iconos[$icono] !!}</svg>
                @if($numero !== null)<b>{{ $numero }}</b>@endif
                <span>{{ $texto }}</span>
              </div>
            @endforeach
          </div>
        @empty
          <div class="fila"><div class="tile"><span>Características por confirmar</span></div></div>
        @endforelse
      </div>
    </div>

    <div class="ph uno">
      @if($foto(1))<img src="{{ $foto(1) }}" alt="Fotografía 2">@else<div class="vacio">Fotografía #2 pendiente</div>@endif
    </div>
    <div class="ph dos">
      @if($foto(2))<img src="{{ $foto(2) }}" alt="Fotografía 3">@else<div class="vacio">Fotografía #3 pendiente</div>@endif
    </div>

    <a class="boton uno {{ $esUrl($f->url_fotos) ? '' : 'inactivo' }}" @if($esUrl($f->url_fotos)) href="{{ $f->url_fotos }}" target="_blank" rel="noopener" @endif>
      <svg class="i" viewBox="0 0 24 24"><rect x="3" y="4.5" width="18" height="15" rx="1.5"/><path d="M3 16l5-5 4 4 3-3 6 6"/><circle cx="15.5" cy="9" r="1.5"/></svg>
      <span>Fotos</span>
    </a>
    <a class="boton dos {{ $esUrl($f->url_video) ? '' : 'inactivo' }}" @if($esUrl($f->url_video)) href="{{ $f->url_video }}" target="_blank" rel="noopener" @endif>
      <svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5"/><path d="M10 8.3v7.4l6-3.7z" fill="currentColor"/></svg>
      <span>{!! $esUrl($f->url_video) ? 'Video<br>YouTube' : 'Video<br>próximamente' !!}</span>
    </a>

    <div class="contacto">
      <a class="cta" href="{{ $whatsapp }}" target="_blank" rel="noopener">¡CONTÁCTANOS!</a>
      <span class="sep"></span>
      <div class="redes">
        <a href="{{ $rma['facebook_url'] }}" target="_blank" rel="noopener" title="Facebook"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="11" fill="#111"/><path d="M13.2 19v-6h2l.3-2.4h-2.3V9.2c0-.7.2-1.1 1.2-1.1h1.2V6a16 16 0 0 0-1.8-.1c-1.8 0-3 1.1-3 3.1v1.6H8.8V13h2V19z" fill="#f2cf1d"/></svg></a>
        <a href="{{ $rma['instagram_url'] }}" target="_blank" rel="noopener" title="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="2.2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r=".9" fill="#111" stroke="none"/></svg></a>
        <a href="{{ $whatsapp }}" target="_blank" rel="noopener" title="WhatsApp"><svg viewBox="0 0 24 24"><path d="M12 2.5a9.5 9.5 0 0 0-8.2 14.3L2.5 21.5l4.8-1.3A9.5 9.5 0 1 0 12 2.5z" fill="none" stroke="#111" stroke-width="2"/><path d="M8.6 7.6c.3-.6.6-.6.9-.6h.6c.2 0 .4 0 .6.5l.8 1.9c.1.2.1.4 0 .6l-.5.7c-.1.2-.2.3 0 .6.4.7 1 1.4 1.6 1.9.7.6 1.4.9 1.7 1 .2.1.4.1.5-.1l.8-.9c.2-.2.3-.2.6-.1l1.8.9c.3.1.4.2.4.4 0 .3-.1 1.2-.8 1.7-.6.5-1.4.6-2.2.4a9 9 0 0 1-5.8-5c-.6-1.4-.1-2.5 0-2.7z" fill="#111"/></svg></a>
        @if($maps)
          <a href="{{ $maps }}" target="_blank" rel="noopener" title="Ubicación"><svg viewBox="0 0 24 24"><path d="M12 22s-7.5-6.6-7.5-12.3a7.5 7.5 0 0 1 15 0C19.5 15.4 12 22 12 22z" fill="#111"/><circle cx="12" cy="9.7" r="2.8" fill="#f2cf1d"/></svg></a>
        @endif
      </div>
    </div>
  </main>
</div>
<script src="{{ asset('vendor/fichas-pdf/html-to-image-1.11.13.js') }}"></script>
<script src="{{ asset('vendor/fichas-pdf/jspdf-2.5.2.umd.min.js') }}"></script>
<script src="{{ asset('js/descargar-ficha.js') }}"></script>
<script>
document.getElementById('guardar-pdf').addEventListener('click', (e) => {
  e.preventDefault();
  descargarFicha({ selector: '.ficha', ancho: 8.5, alto: 11.333, nombre: @json('Ficha-Global-' . (\Illuminate\Support\Str::slug($f->nombre) ?: 'RMA') . '.pdf'), boton: e.currentTarget });
});
</script>
</body>
</html>

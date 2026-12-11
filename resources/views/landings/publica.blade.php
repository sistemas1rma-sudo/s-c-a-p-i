@php
    /** @var \App\Models\Landing $landing */
    $l = $landing;
    $rma = config('rma');
    $esVistaPrevia = $modo === 'vista_previa';
    $precio = $l->precioPrincipal();
    $dinero = fn ($n) => '$' . number_format((float) $n, 0) . ' MXN';
    $direccionMapa = urlencode($rma['direccion'] . ', México');

    // WhatsApp + IncrementaCRM (reemplaza al formulario de prospectos)
    $operacion = $l->esRenta() ? 'Renta' : 'Venta';
    $precioTexto = $precio ? $dinero($precio) : 'Precio a consultar';
    $waNumero = preg_replace('/\D/', '', (string) $l->whatsapp);
    $waEnlace = fn (string $mensaje) => 'https://wa.me/' . $waNumero . '?text=' . rawurlencode($mensaje);
    $acciones = [
        'propiedad' => [
            'mensaje' => "Hola, me interesa esta propiedad: {$l->nombre}. {$operacion}: {$precioTexto}.",
            'interes' => "{$l->nombre} | {$operacion} | {$precioTexto}",
            'etiqueta' => $l->nombre,
            'origen' => 'clic WhatsApp',
        ],
        'catalogo' => [
            'mensaje' => $rma['mensajes_whatsapp']['catalogo'],
            'interes' => 'Catálogo de propiedades',
            'etiqueta' => 'Catálogo',
            'origen' => 'clic Catálogo',
            'destino' => $rma['catalogo_url'],
            'nombre' => 'catálogo',
        ],
        'simulador' => [
            'mensaje' => $rma['mensajes_whatsapp']['simulador'],
            'interes' => 'Simulador de crédito hipotecario',
            'etiqueta' => 'Simulador',
            'origen' => 'clic Simulador',
            'destino' => $rma['simulador_url'],
            'nombre' => 'simulador',
        ],
    ];
    foreach ($acciones as $clave => $accion) {
        $acciones[$clave]['wa'] = $waEnlace($accion['mensaje']);
    }
    $crmUrl = $rma['incrementa_form_url'] ?? null;
    $propiedad = [
        'slug' => $l->slug,
        'name' => $l->nombre,
        'location' => $l->ubicacion,
        'photos' => array_values($fotos),
        'features' => array_values($l->caracteristicas ?? []),
        'amenities' => array_values($l->amenidades ?? []),
    ];
@endphp
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#111110">
@if($esVistaPrevia)<meta name="robots" content="noindex,nofollow">@endif
<title>RMA | {{ $l->nombre }}</title>
<meta name="description" content="{{ \Illuminate\Support\Str::limit($l->titulo . ' en ' . $l->ubicacion . '. ' . $l->descripcion, 155) }}">
<meta property="og:title" content="{{ $l->nombre }} · {{ $l->titulo }}">
<meta property="og:description" content="{{ \Illuminate\Support\Str::limit($l->descripcion, 155) }}">
@if(count($fotos) && $modo === 'publica')<meta property="og:image" content="{{ $fotos[0] }}">@endif
<link rel="stylesheet" href="{{ $fuentes }}">
<style>

*{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:#f7f6f2;color:#171716;font-family:var(--rma-font-secundaria)}button,input,a{-webkit-tap-highlight-color:transparent}button,a{cursor:pointer}a{color:inherit;text-decoration:none}header{background:white;text-align:center;padding:14px 20px;border-bottom:1px solid #e8e5df}header img{height:76px;display:block;margin:auto}header span{display:block;font-size:9px;letter-spacing:4px;margin-top:3px}main{max-width:1160px;margin:auto;padding:24px 28px 80px}.hero{position:relative;height:clamp(390px,62vw,610px);overflow:hidden;border-radius:18px;background:#242424}.slide{position:absolute;inset:0;opacity:0;transition:opacity 1s ease;overflow:hidden}.slide.active{opacity:1}.slide img{width:100%;height:100%;object-fit:cover;object-position:center 49%;transform:scale(1.04);transition:transform 7s ease}.slide.active img{transform:scale(1.15)}.hero:after{content:'';position:absolute;inset:0;background:linear-gradient(0deg,#000b,transparent 65%);pointer-events:none}.hero-copy{position:absolute;bottom:35px;left:35px;z-index:2;color:white}.eyebrow{font-size:11px;font-weight:700;letter-spacing:2.4px;text-transform:uppercase;color:#a08038}.hero-copy .eyebrow{color:#f5df9d}h1{font-size:clamp(36px,6vw,70px);letter-spacing:-.055em;line-height:1;margin:12px 0}h2{font-size:clamp(27px,4vw,39px);letter-spacing:-.045em;margin:10px 0 18px}p{line-height:1.7;color:#66635c}.hero-copy p{color:#eee;margin:0}.arrow{position:absolute;top:48%;z-index:3;background:#ffffffd9;border:0;border-radius:50%;width:44px;height:44px;font-size:25px}.prev{left:16px}.next{right:16px}.count{position:absolute;right:24px;bottom:28px;z-index:3;color:white;font-size:13px}.thumbs{display:grid;grid-template-columns:repeat(10,1fr);gap:8px;margin:12px 0 40px}.thumbs button{padding:0;border:2px solid transparent;border-radius:9px;overflow:hidden;background:none;aspect-ratio:1}.thumbs button.selected{border-color:#a08038}.thumbs img{width:100%;height:100%;object-fit:cover}.layout{display:grid;grid-template-columns:1.45fr 1fr;gap:44px;align-items:start}.price{font-size:clamp(40px,6vw,62px);font-weight:750;letter-spacing:-.06em;margin:7px 0}.muted{color:#77746e;font-size:13px}.pricebox{border-bottom:1px solid #dcd8ce;padding-bottom:24px;margin-bottom:26px}.features{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin:26px 0}.feature{background:white;border:1px solid #e7e3da;border-radius:12px;padding:20px 12px}.feature strong{display:block;font-size:23px;letter-spacing:-1px}.feature span{font-size:12px;color:#76736b}.chips{display:flex;flex-wrap:wrap;gap:9px;margin:20px 0}.chip{background:#ebe7dc;padding:10px 14px;border-radius:30px;font-size:13px}.formcard{background:#171716;color:white;border-radius:20px;padding:30px;position:sticky;top:20px;box-shadow:0 15px 40px #0001}.formcard p{color:#c5c3bd}.formcard .eyebrow{color:#e2c583}label{display:block;font-size:13px;margin:18px 0 8px}input:not([type=checkbox]){width:100%;padding:15px;border:1px solid #555;background:#292928;color:white;border-radius:8px;font-size:16px}.consent{display:flex;align-items:flex-start;gap:10px;line-height:1.5;color:#ddd}.consent input{accent-color:#d5b66e;width:18px;height:18px;flex-shrink:0}.btn{display:block;text-align:center;border:0;background:linear-gradient(110deg,#b59651,#e4cc90);color:#191711;font-weight:700;font-size:15px;padding:16px 20px;border-radius:8px;width:100%}.btn:hover{filter:brightness(1.08)}.docs{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin:24px 0}.doc{padding:19px;background:white;border:1px solid #e0dcd2;border-radius:12px;font-weight:700}.doc small{display:block;font-weight:400;color:#777;margin-top:8px}.disabled{opacity:.5;cursor:default}.videoarea{margin:55px auto 0;text-align:center;border-top:1px solid #dedad0;padding-top:40px}.videoarea iframe{border:0;width:min(100%,350px);aspect-ratio:9/16;border-radius:20px;background:#222}.videoarea .btn{max-width:350px;margin:20px auto}footer{text-align:center;padding:30px;background:#171716;color:#eee;font-size:12px}footer a{text-decoration:underline}.floating{position:fixed;bottom:20px;right:20px;background:#d8bd7b;color:#181713;padding:14px 20px;border-radius:40px;font-weight:700;z-index:5;box-shadow:0 5px 25px #0003}dialog{border:0;background:#101010;color:white;width:100vw;height:100dvh;max-width:none;max-height:none;margin:0;padding:20px}dialog::backdrop{background:#000}dialog img{width:100%;height:calc(100dvh - 75px);object-fit:contain}dialog button{background:#333;color:white;border:0;padding:12px 18px;border-radius:8px;font-size:18px}.lightcontrols{display:flex;justify-content:space-between;align-items:center} .map{display:inline-block;margin:12px 0;color:#806528;text-decoration:underline} @media(max-width:740px){main{padding:12px 15px 70px}.hero{height:460px;border-radius:13px}.hero-copy{left:20px;bottom:30px}.hero-copy h1{max-width:250px}.thumbs{grid-template-columns:repeat(5,1fr);margin-bottom:30px}.layout{display:flex;flex-direction:column;gap:24px}.layout>div,.formcard{width:100%}.formcard{position:static;padding:24px}.features{gap:7px}.feature{padding:15px 9px}.feature strong{font-size:20px}.docs{grid-template-columns:1fr}.floating{font-size:13px;bottom:12px;right:12px}header img{height:65px}}@media(prefers-reduced-motion:reduce){*{scroll-behavior:auto!important;transition:none!important;animation:none!important}}
footer{padding:45px 20px 85px} .footer-grid{max-width:1100px;margin:auto;display:grid;grid-template-columns:1fr 1fr;gap:28px;text-align:left;align-items:center}.footer-grid h2{font-size:25px;color:white}.footer-grid p{color:#ccc}.socials{display:flex;gap:12px;flex-wrap:wrap;margin:20px 0}.socials a{display:flex;align-items:center;gap:7px;border:1px solid #5e594c;padding:10px 14px;border-radius:8px;text-decoration:none;font-size:13px}.socials a:hover{border-color:#d9bd79;color:#e4cc90}.office-map{width:100%;height:260px;border:0;border-radius:13px}.floating{width:62px;height:62px;display:grid;place-items:center;padding:0;background:#25D366;color:white;right:22px;bottom:22px;border:2px solid white;box-shadow:0 5px 25px #0004}.floating svg{width:35px;height:35px;fill:white}.floating:hover{transform:scale(1.06)}.copyright{border-top:1px solid #444;margin:30px auto 0;padding-top:22px;max-width:1100px;color:#aaa}.hp{display:none}#form-status{font-size:13px;min-height:1em} @media(max-width:740px){.footer-grid{grid-template-columns:1fr}.floating{bottom:16px;right:16px;width:56px;height:56px}.office-map{height:230px}} 
:root{color-scheme:dark;--bg:#080808;--panel:#141414;--line:#292929;--muted:#aaa}body{background:var(--bg);color:#fafafa;font-family:var(--rma-font-secundaria)}header{background:#000;border:0;padding:22px 0 18px}header img{height:145px;width:auto;max-width:85%;object-fit:contain}main{max-width:1180px;padding:12px 28px 64px}.hero{height:auto;aspect-ratio: 2/1;max-height:none;background:#111;border-radius:18px;isolation:isolate}.hero #slides{position:absolute;right:0;top:0;height:100%;width:50%;aspect-ratio:1}.slide{opacity:0;transform:translateX(18%) scale(.96);transition:opacity .85s ease,transform 1s cubic-bezier(.2,.8,.2,1);pointer-events:none}.slide.active{opacity:1;transform:translateX(0) scale(1)}.slide img{object-fit:contain;object-position:center;transform:none!important}.hero:after{background:linear-gradient(90deg,#121212 0%,#121212 43%,#12121200 58%);z-index:1}.hero-copy{left:5%;top:50%;bottom:auto;transform:translateY(-50%);max-width:43%}.hero-copy h1{font-size:clamp(36px,5.5vw,75px);letter-spacing:-.055em;line-height:1.02;font-weight:650}.hero-copy .eyebrow,.eyebrow{color:#bdbdbd;letter-spacing:1.6px}.hero-price{font-size:clamp(26px,3.6vw,48px);font-weight:700;letter-spacing:-.045em;margin:18px 0 5px;color:#fff}.hero-cta{display:inline-block;background:#fff;color:#111;padding:14px 20px;border-radius:30px;font-weight:700;margin-top:20px}.arrow{background:#171717bb;color:#fff;border:1px solid #ffffff30;top:50%;transform:translateY(-50%)}.prev{left:auto;right:calc(50% - 50px)}.next{right:12px}.count{background:#0008;padding:7px 12px;border-radius:30px;bottom:12px;right:12px}.gallery-heading{display:flex;justify-content:space-between;align-items:center;margin-top:25px;gap:12px;font-size:15px}.gallery-heading small{color:#aaa;font-size:12px}.thumbs{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:10px;margin:12px 0 38px;padding:2px 0 8px}.thumbs button{flex:0 0 calc((100% - 80px)/9);border:0;border-radius:8px;scroll-snap-align:start}.thumbs button.selected{border:0;outline:1px solid #eee;outline-offset:-2px}.thumbs img{display:block}.layout{gap:36px}.pricebox,.videoarea{border-color:#292929}.price{color:#fff}.muted,p{color:#b0b0b0}h2{font-weight:650;letter-spacing:-.035em}.feature,.doc{background:#151515;border:1px solid #292929;color:#fff}.feature span,.doc small{color:#aaa}.chip{background:#202020;color:#eee}.map{color:#ddd}.formcard{background:#141414;border:1px solid #303030;box-shadow:none}.formcard .eyebrow{color:#bbb}.btn{background:#fff;color:#111;border-radius:30px}.consent input{accent-color:white}.socials a{border-color:#383838}.socials a:hover{border-color:#eee;color:#fff}footer{background:#101010;border-top:1px solid #252525}.floating{border:0;bottom:max(24px,env(safe-area-inset-bottom));right:18px}.feature strong{font-weight:650}.videoarea iframe{border-radius:12px}.formcard input:not([type=checkbox]){background:#0c0c0c;border-color:#444}.hero-cta:hover,.btn:hover{background:#ddd}button:focus-visible,a:focus-visible,input:focus-visible{outline:2px solid #fff;outline-offset:3px}.hp{display:none!important}
@media(max-width:740px){header{padding:14px 0}header img{height:115px}main{padding:8px 14px 65px}.hero{aspect-ratio:auto;display:flex;flex-direction:column;border-radius:12px;overflow:hidden}.hero #slides{position:relative;right:auto;top:auto;width:100%;height:auto;aspect-ratio:1}.hero:after{display:none}.hero-copy{position:relative;left:auto;top:auto;bottom:auto;transform:none;max-width:none;padding:22px 18px 24px}.hero-copy h1{font-size:38px;max-width:none;margin:8px 0}.hero-price{font-size:34px;margin:14px 0 4px}.hero-cta{margin-top:16px;width:100%;text-align:center}.arrow{top:0;transform:none;margin-top:calc((100vw - 28px)/2 - 22px)}.prev{left:10px;right:auto}.next{right:10px}.count{top:12px;bottom:auto}.thumbs button{flex-basis:26%}.gallery-heading{margin-top:20px}.layout{gap:20px}.features{grid-template-columns:repeat(2,1fr)}.feature{padding:18px 12px}.docs{grid-template-columns:1fr 1fr}.doc{padding:14px;font-size:14px}.formcard{padding:22px 18px}.videoarea{margin-top:32px;padding-top:24px}.floating{bottom:max(26px,env(safe-area-inset-bottom));right:14px}.footer-grid{gap:15px}}
@media(prefers-reduced-motion:reduce){.slide{transition:none!important;transform:none!important}}

:root{--accent:#cdb303}body{background:#090909;color:#fafafa;font-family:var(--rma-font-secundaria)}main{max-width:1240px}header img{height:156px}.hero{aspect-ratio:auto;height:auto;min-height:0;display:grid;grid-template-columns:42% 58%;border-radius:24px;background:#171717;overflow:hidden}.hero #slides{position:relative;grid-column:2;grid-row:1;width:100%;height:auto;aspect-ratio:1;overflow:hidden}.hero:after{display:none}.hero-copy{position:relative;grid-column:1;grid-row:1;left:auto;top:auto;bottom:auto;transform:none;max-width:none;align-self:center;padding:clamp(24px,4vw,55px);z-index:2}.hero-copy h1{max-width:none;font-weight:700}.hero-copy .eyebrow,.eyebrow,.formcard .eyebrow{color:var(--accent)}.hero-price{color:white}.hero-cta,.btn{background:var(--accent);color:#111;font-weight:750}.hero-cta:hover,.btn:hover{background:#e4cd22}.slide{transform:translateX(8%) scale(1.04);opacity:0;clip-path:inset(0 0 0 100%);transition:opacity .65s,transform 1.15s cubic-bezier(.22,1,.36,1),clip-path 1.05s cubic-bezier(.22,1,.36,1)}.slide.active{opacity:1;transform:translateX(0) scale(1);clip-path:inset(0);z-index:1}.slide img{object-fit:contain;width:100%;height:100%;transform:none!important}.prev{left:calc(42% + 12px);right:auto}.next{right:12px}.arrow{top:50%}.count{bottom:16px;right:16px}.pause{position:absolute;z-index:4;bottom:16px;right:90px;background:#000a;color:white;border:0;border-radius:50%;width:38px;height:38px;font-size:16px}.thumbs button.selected{outline:2px solid var(--accent);outline-offset:-2px}.thumbs button{flex-basis:calc((100% - 80px)/9)}.pricebox{border-bottom:1px solid #444;padding-bottom:26px}.pricebox .price{color:white}.feature{background:#1b1b1b;border-color:#383838;border-radius:14px;position:relative;padding:21px 15px}.feature:before{content:'';display:block;background:var(--accent);width:24px;height:3px;border-radius:4px;margin-bottom:12px}.feature strong{color:#fff}.feature span{color:#c5c5c5}.chip{background:#26240e;color:#f4df62;border:1px solid #504709}.formcard{background:#191919;border:1px solid #4a4215;border-top:4px solid var(--accent);box-shadow:0 16px 42px #0005;padding:32px}.formcard h2{color:white}.formcard input:not([type=checkbox]){background:#0e0e0e;border:1px solid #555}.consent input{accent-color:var(--accent)}.formcard .btn{margin-top:20px;min-height:54px}.map{color:#e2ce4a}.doc:hover{border-color:var(--accent)}button:focus-visible,a:focus-visible,input:focus-visible{outline:2px solid var(--accent);outline-offset:3px}.socials a:hover{color:var(--accent);border-color:var(--accent)}.gallery-heading small{color:#c8c8c8}.videoarea .btn{background:var(--accent)}@media(max-width:740px){header img{height:116px}main{padding:10px 14px 75px}.hero{display:flex;flex-direction:column;aspect-ratio:auto;height:auto;border-radius:18px}.hero #slides{order:0;width:100%;aspect-ratio:1;height:auto}.hero-copy{order:1;padding:23px;align-self:stretch}.hero-copy h1{font-size:36px;max-width:none}.hero-price{font-size:30px;margin:12px 0 4px}.hero-cta{margin-top:16px}.arrow{top:calc((100vw - 28px)/2)}.prev{left:10px;right:auto}.next{right:10px}.count,.pause{top:calc(100vw - 78px);bottom:auto}.thumbs button{flex-basis:23%}.formcard{padding:24px}.feature{padding:15px 10px}.feature strong{font-size:20px}.feature:before{margin-bottom:8px}.features{grid-template-columns:repeat(2,1fr)}.layout{gap:28px}}@media(prefers-reduced-motion:reduce){.slide{transition:none!important;transform:none!important}.slide.active{clip-path:inset(0)}}
.socials a svg{width:26px;height:26px;flex:none}.socials a{border:0;background:#1a1a1a;padding:11px 14px}.doc:not(.disabled){display:block;background:#cdb303;color:#101010;border:0;box-shadow:none}.doc:not(.disabled) small{color:#252000}.doc span{font-size:23px;vertical-align:middle;margin-right:6px}.related-doc{margin:18px 0 26px}.related-doc>small{display:block;color:#aaa;letter-spacing:1px;margin-bottom:9px}.related-doc .doc{background:#202020;color:white;border:1px solid #555}.related-doc .doc small{color:#bbb}header img{height:auto;width:min(310px,80vw);max-width:85%;object-fit:contain;margin:auto}.feature-icon{display:block;width:25px;height:25px;color:#d4b900;margin-bottom:10px}.feature strong{overflow-wrap:anywhere}input[type=hidden]{display:none!important}
/* V10: tarjetas compactas, iconografía centrada y cabecera proporcional */
header{padding:14px 12px 10px;text-align:center}
header .rma-brand{display:block;width:215px;max-width:70vw;height:auto;margin:0 auto}
.features{gap:8px;margin:18px auto 24px;grid-template-columns:repeat(3,minmax(0,1fr));max-width:100%}
.feature{display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:10px 5px;min-height:0;gap:3px;border-radius:11px}
.feature:before{display:none}
.feature .feature-icon{display:block;width:36px;height:36px;flex:none;margin:0 auto 3px}
.feature strong{font-size:clamp(14px,1.7vw,20px);line-height:1.13;letter-spacing:-.35px}
.feature span{font-size:11px;line-height:1.2}
@media(max-width:740px){header{padding:10px 10px 7px}header .rma-brand{width:185px}.features{grid-template-columns:repeat(2,minmax(0,1fr));gap:7px;margin:15px auto 20px}.feature{padding:9px 5px}.feature .feature-icon{width:33px;height:33px}.feature strong{font-size:17px}}
/* RMA360°: tipografías del Manual de identidad (Poppins principal, Open Sans secundaria) */
h1,h2,.price,.hero-price,.btn,.hero-cta,.eyebrow,.feature strong,.doc,.floating,.gallery-heading span,.count{font-family:var(--rma-font-principal)}
header{padding:26px 12px 22px}
header .rma-brand{display:block;width:auto;height:88px;max-width:78vw;object-fit:contain;margin:0 auto}
@media(max-width:740px){header{padding:18px 10px 14px}header .rma-brand{height:58px}}
/* Botones Catálogo / Simulador (antes del pie) */
.enlaces-rma{display:flex;justify-content:center;gap:14px;flex-wrap:wrap;margin:36px auto 0;padding:26px 0 8px;border-top:1px solid #292929;max-width:760px}
.enlaces-rma a{display:inline-flex;align-items:center;justify-content:center;gap:9px;min-width:210px;min-height:52px;padding:13px 26px;border-radius:30px;font:700 15px var(--rma-font-principal);letter-spacing:.2px;transition:background .2s,color .2s,border-color .2s}
.enlaces-rma a svg{width:20px;height:20px;flex:none}
.enlaces-rma .catalogo{background:transparent;color:#fafafa;border:1.5px solid var(--accent)}
.enlaces-rma .catalogo:hover{background:var(--accent);color:#111}
.enlaces-rma .simulador{background:#fafafa;color:#111;border:1.5px solid #fafafa}
.enlaces-rma .simulador:hover{background:transparent;color:#fafafa}
@media(max-width:740px){.enlaces-rma{flex-direction:column;align-items:stretch;padding:22px 6px 4px}.enlaces-rma a{min-width:0;width:100%}}
/* WhatsApp: botón principal y avisos */
.wa-cta{display:flex;flex-direction:column;align-items:center;gap:10px;margin:6px auto 44px;text-align:center}
.btn-wa{display:inline-flex;align-items:center;justify-content:center;gap:12px;width:min(100%,460px);min-height:64px;padding:16px 28px;border-radius:40px;background:#25D366;color:#fff;font:800 19px var(--rma-font-principal);letter-spacing:.2px;box-shadow:0 10px 30px #25d36659;transition:transform .15s,background .2s;animation:wa-pulso 2.4s ease-in-out infinite}
.btn-wa:hover{background:#1ebe5b;transform:translateY(-2px)}
.btn-wa svg{width:28px;height:28px;flex:none}
.wa-cta small{color:#aaa;font-size:13px}
@keyframes wa-pulso{0%,100%{box-shadow:0 10px 30px #25d36659,0 0 0 0 #25d36655}50%{box-shadow:0 10px 30px #25d36659,0 0 0 12px #25d36600}}
@media(prefers-reduced-motion:reduce){.btn-wa{animation:none}}
@media(max-width:740px){.wa-cta{margin:2px auto 30px}.btn-wa{font-size:17px;min-height:58px;padding:14px 20px}}
.layout{display:block}.layout>div{max-width:920px;margin:0 auto}
.wa-aviso{position:fixed;left:50%;bottom:22px;transform:translate(-50%,20px);opacity:0;z-index:40;max-width:calc(100% - 120px);background:#fff;color:#111;padding:12px 18px;border-radius:10px;font:600 14px var(--rma-font-principal);box-shadow:0 8px 28px #0007;transition:opacity .25s,transform .25s;pointer-events:none;text-align:center}
.wa-aviso.visible{opacity:1;transform:translate(-50%,0)}
.aviso-preview{position:sticky;top:0;z-index:30;background:#cdb303;color:#111;text-align:center;font:600 13px var(--rma-font-principal);padding:8px 12px}
.cookies{position:fixed;bottom:22px;left:15px;max-width:calc(100% - 110px);z-index:20;padding:12px 14px;background:#fff;color:#111;border:0;border-radius:8px;font:600 13px var(--rma-font-principal);box-shadow:0 5px 20px #0006}

</style>
</head>
<body>
@if($esVistaPrevia)
  <div class="aviso-preview">Vista previa {{ $l->publicada ? '' : '· BORRADOR (no visible al público)' }} · los clics de WhatsApp no se registran en IncrementaCRM</div>
@endif
<header><img class="rma-brand" src="{{ $logo }}" alt="RMA Inmobiliaria"></header>
<main>
  <section class="hero" aria-label="Galería principal">
    <div id="slides"></div>
    <button class="arrow prev" aria-label="Anterior">‹</button>
    <button class="arrow next" aria-label="Siguiente">›</button>
    <div class="hero-copy">
      <span class="eyebrow">{{ $l->modelo ?: 'RMA Inmobiliaria' }}</span>
      <h1>{{ $l->titulo }}</h1>
      <p id="location">{{ $l->ubicacion }}</p>
      <div class="hero-price">{{ $precio ? $dinero($precio) : 'Consultar' }}</div>
      @if($l->nota_precio)<p>{{ $l->nota_precio }}</p>@endif
      <a class="hero-cta rma-wa" data-accion="propiedad" href="{{ $acciones['propiedad']['wa'] }}" target="_blank" rel="noopener noreferrer">Agenda tu visita ↗</a>
    </div>
    <span class="count" id="count"></span>
    <button type="button" class="pause" id="pause" aria-label="Pausar carrusel">Ⅱ</button>
  </section>
  <div class="gallery-heading"><span>Explora la propiedad</span><small>Toca una foto para ampliar</small></div>
  <div class="thumbs" id="thumbs" aria-label="Ampliar fotografías"></div>
  <div class="wa-cta">
    <a class="btn-wa rma-wa" data-accion="propiedad" href="{{ $acciones['propiedad']['wa'] }}" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>Me interesa esta propiedad</a>
    <small>Te atiende un asesor de RMA por WhatsApp.</small>
  </div>

  <div class="layout">
    <div>
      <div class="pricebox">
        <h2>{{ $l->nombre }}</h2>
        <span class="eyebrow">{{ $l->esRenta() ? 'Precio de renta mensual' : 'Precio de venta' }}</span>
        <div class="price">{{ $precio ? $dinero($precio) : 'Consultar' }}</div>
        @if($l->nota_precio)<div class="muted">{{ $l->nota_precio }}</div>@endif
        @if($l->renta && $l->venta)<p class="muted">Precio de venta: {{ $dinero($l->venta) }}</p>@endif
      </div>
      <span class="eyebrow">Conoce tu próximo hogar</span>
      <h2>Espacios para disfrutar.</h2>
      @foreach(preg_split('/\R\s*\R/', trim($l->descripcion)) as $parrafo)
        <p>{{ $parrafo }}</p>
      @endforeach
      <div class="features" id="features"></div>
      @if(count($l->amenidades ?? []))
        <h2>Amenidades</h2>
        <div class="chips" id="amenities"></div>
      @endif
      @if($l->mapa_url)
        <a class="map" href="{{ $l->mapa_url }}" target="_blank" rel="noopener">Ver ubicación en Google Maps ↗</a>
      @endif
      @if($pdfTecnica || $pdfGlobal)
        <h2>Documentación</h2>
        <div class="docs">
          @if($pdfTecnica)<a class="doc" href="{{ $pdfTecnica }}" download="Ficha-tecnica-{{ $l->slug }}.pdf"><span aria-hidden="true">⇩</span> Descargar ficha técnica<small>PDF · Descargar archivo</small></a>@endif
          @if($pdfGlobal)<a class="doc" href="{{ $pdfGlobal }}" download="Ficha-global-{{ $l->slug }}.pdf"><span aria-hidden="true">⇩</span> Descargar ficha global<small>PDF · Descargar archivo</small></a>@endif
        </div>
      @endif
    </div>

  </div>

  @if($l->video)
  <section class="videoarea">
    <span class="eyebrow">Recorrido virtual</span>
    <h2>Imagínate viviendo aquí.</h2>
    <p>Descubre cada espacio en video.</p>
    <iframe id="video" loading="lazy" src="https://www.youtube-nocookie.com/embed/{{ $l->video }}" title="Recorrido de la propiedad" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
    <a class="btn rma-wa" data-accion="propiedad" href="{{ $acciones['propiedad']['wa'] }}" target="_blank" rel="noopener noreferrer">Quiero conocer la propiedad</a>
  </section>
  @endif

  <nav class="enlaces-rma" aria-label="Más de RMA Inmobiliaria">
    <a class="catalogo rma-wa" data-accion="catalogo" href="{{ $acciones['catalogo']['wa'] }}" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M10 21v-6h4v6"/></svg>Catálogo</a>
    <a class="simulador rma-wa" data-accion="simulador" href="{{ $acciones['simulador']['wa'] }}" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="2.5" width="14" height="19" rx="2"/><path d="M8 6.5h8"/><path d="M8.5 11h.01M12 11h.01M15.5 11h.01M8.5 14.5h.01M12 14.5h.01M15.5 14.5h.01M8.5 18h.01M12 18h.01M15.5 18h.01"/></svg>Simulador</a>
  </nav>
</main>

<footer>
  <div class="footer-grid">
    <div>
      <span class="eyebrow">RMA INMOBILIARIA</span>
      <h2>Estamos para ayudarte.</h2>
      <p>{{ $rma['direccion'] }}, México</p>
      <p><a href="mailto:{{ $rma['email_marketing'] }}">{{ $rma['email_marketing'] }}</a></p>
      <div class="socials">
        <a href="{{ $rma['facebook_url'] }}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="12" fill="#1877F2"/><path fill="white" d="M13.9 24V14h3.4l.5-3.9h-3.9V7.6c0-1.1.3-1.9 2-1.9H18V2.2c-.4-.1-1.6-.2-3-.2-3 0-5 1.8-5 5.1v3H6.6V14H10v10z"/></svg>Facebook</a>
        <a href="{{ $rma['instagram_url'] }}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><defs><linearGradient id="ig" x2=".8" y2="1"><stop stop-color="#833ab4"/><stop offset=".5" stop-color="#fd1d1d"/><stop offset="1" stop-color="#fcb045"/></linearGradient></defs><rect width="24" height="24" rx="6" fill="url(#ig)"/><rect x="5" y="5" width="14" height="14" rx="4" fill="none" stroke="white" stroke-width="1.8"/><circle cx="12" cy="12" r="3.4" fill="none" stroke="white" stroke-width="1.8"/><circle cx="16.5" cy="7.5" r="1" fill="white"/></svg>Instagram</a>
        <a href="{{ $rma['youtube_url'] }}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><rect y="4" width="24" height="16" rx="5" fill="#FF0000"/><path d="M10 8l7 4-7 4z" fill="white"/></svg>YouTube</a>
      </div>
      <a href="https://www.google.com/maps/search/?api=1&query={{ $direccionMapa }}" target="_blank" rel="noopener">Cómo llegar a nuestras oficinas ↗</a>
    </div>
    <iframe class="office-map" src="https://maps.google.com/maps?q={{ $direccionMapa }}&output=embed" loading="lazy" title="Ubicación de oficinas RMA" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
  <div class="copyright">RMA Inmobiliaria · <a href="{{ $rma['sitio_url'] }}">Sitio oficial</a> · <a href="{{ $rma['terminos_url'] }}">Términos y condiciones</a></div>
</footer>

<a href="{{ $acciones['propiedad']['wa'] }}" class="floating rma-wa" data-accion="propiedad" target="_blank" rel="noopener noreferrer" aria-label="Contactar a RMA por WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.224-.644.075-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.447-.52.149-.174.198-.298.298-.497.099-.198.05-.372-.025-.521-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.372-.01-.57-.01-.198 0-.52.074-.792.372-.273.297-1.04 1.016-1.04 2.479s1.065 2.876 1.213 3.074c.149.199 2.095 3.2 5.076 4.487.709.306 1.262.489 1.694.626.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12.04 21.785h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.252c.002-5.45 4.437-9.884 9.888-9.884a9.82 9.82 0 0 1 6.988 2.9 9.83 9.83 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884M20.452 3.48A11.82 11.82 0 0 0 12.04 0C5.48 0 .14 5.34.137 11.9c0 2.097.548 4.144 1.588 5.948L.037 24l6.297-1.652a11.88 11.88 0 0 0 5.702 1.453h.005c6.56 0 11.898-5.34 11.901-11.9a11.82 11.82 0 0 0-3.49-8.421"/></svg></a>

<dialog id="light"><div class="lightcontrols"><button id="lprev" aria-label="Foto anterior">‹</button><span id="lcount"></span><button id="lnext" aria-label="Foto siguiente">›</button><button id="close" aria-label="Cerrar">✕</button></div><img id="large" alt="Fotografía ampliada del inmueble"></dialog>

<p class="wa-aviso" id="wa-aviso" role="status" aria-live="polite"></p>
@if($crmUrl)
{{-- IncrementaCRM: registro de clics de WhatsApp (formulario oculto, se envía a un iframe) --}}
<iframe name="rmaCrmFrame" title="Envío CRM" hidden></iframe>
<form action="{{ $crmUrl }}" method="post" id="ClientWebFormForm" accept-charset="utf-8" target="rmaCrmFrame" hidden>
<input type="hidden" name="_method" value="POST">
<input type="hidden" name="data[Client][first_name]" id="ClientFirstName" value="">
<input type="hidden" name="data[Client][last_name]" id="ClientLastName" value="">
<input type="hidden" name="data[Client][cellphone]" id="ClientCellphone" value="">
<input type="hidden" name="data[Client][{{ $rma['incrementa_campo'] ?? 'campana_fb' }}]" id="ClientDetalleClic" value="">
</form>
@endif

<script>
(() => {
const P = @json($propiedad);
const ACCIONES = @json($acciones);
const VISTA_PREVIA = @json($esVistaPrevia);
const PIXEL = @json($modo !== 'vista_previa' && $l->pixel ? $l->pixel : null);
const esc = v => String(v).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const $ = id => document.getElementById(id);

// Características con íconos (mismo orden que la plantilla original)
const featureIcons = ['<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h4m-4 6h4M9 3v4m6-4v4"/>', '<path d="M3 21V9l9-6 9 6v12H3zM9 21v-8h6v8"/>', '<path d="M3 18v-7m18 7v-7M3 15h18M5 15V7h14v8M8 11h8"/>', '<path d="M3 12h18v3a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5v-3zM6 12V5a2 2 0 0 1 4 0M7 20v1m10-1v1"/>', '<path d="M3 17v-5l3-6h12l3 6v5H3zM3 17v3m18-3v3M3 12h18M7 15h1m8 0h1"/>', '<path d="M3 20h5v-5h5v-5h5V5h3"/>', '<path d="M3 19h18M6 19v-7m12 7v-7M3 12h18v-3H3zM7 9V5m10 4V5"/>', '<path d="M12 22v-8M7 16h10M12 2 5 12h14L12 2z"/>'];
$('features').innerHTML = P.features.map(([v, k], i) => `<div class="feature"><svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${featureIcons[i] || featureIcons[1]}</svg><strong>${esc(v)}</strong><span>${esc(k)}</span></div>`).join('');
if ($('amenities')) $('amenities').innerHTML = P.amenities.map(a => `<span class="chip">${esc(a)}</span>`).join('');

// Carrusel y galería ampliable
let index = 0, li = 0, timer, paused = false;
const slides = $('slides'), thumbs = $('thumbs'), total = Math.max(P.photos.length, 1);
P.photos.forEach((url, i) => {
  const d = document.createElement('div'); d.className = 'slide';
  const im = new Image(); im.src = url; im.alt = 'Fotografía ' + (i + 1) + ' del inmueble'; d.append(im); slides.append(d);
  const b = document.createElement('button'); b.setAttribute('aria-label', 'Ampliar foto ' + (i + 1));
  b.innerHTML = `<img loading="lazy" src="${esc(url)}" alt="Foto ${i + 1}">`;
  b.onclick = () => { li = i; showLight(); $('light').showModal(); clearInterval(timer); };
  thumbs.append(b);
});
function show(n) {
  index = (n + total) % total;
  [...slides.children].forEach((s, i) => s.classList.toggle('active', i === index));
  [...thumbs.children].forEach((s, i) => s.classList.toggle('selected', i === index));
  $('count').textContent = P.photos.length ? (index + 1) + ' / ' + P.photos.length : '';
}
function start() { clearInterval(timer); if (!paused && P.photos.length > 1 && !matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => show(index + 1), 4200); }
show(0); start();
$('pause').onclick = () => { paused = !paused; $('pause').textContent = paused ? '▶' : 'Ⅱ'; $('pause').setAttribute('aria-label', paused ? 'Reanudar carrusel' : 'Pausar carrusel'); start(); };
let touchX = 0; const hero = document.querySelector('.hero');
hero.addEventListener('touchstart', e => touchX = e.changedTouches[0].clientX, { passive: true });
hero.addEventListener('touchend', e => { const dx = e.changedTouches[0].clientX - touchX; if (Math.abs(dx) > 45) { show(index + (dx < 0 ? 1 : -1)); start(); } }, { passive: true });
document.querySelector('.prev').onclick = () => { show(index - 1); start(); };
document.querySelector('.next').onclick = () => { show(index + 1); start(); };
function showLight() { li = (li + total) % total; $('large').src = P.photos[li]; $('lcount').textContent = (li + 1) + ' / ' + P.photos.length; }
$('lprev').onclick = () => { li--; showLight(); };
$('lnext').onclick = () => { li++; showLight(); };
$('close').onclick = () => $('light').close();
$('light').addEventListener('close', start);
document.addEventListener('keydown', e => { if ($('light').open && ['ArrowLeft', 'ArrowRight'].includes(e.key)) { li += e.key === 'ArrowLeft' ? -1 : 1; showLight(); } });

// WhatsApp + IncrementaCRM: cada clic abre WhatsApp y registra el interés en el CRM.
// Catálogo y Simulador: primero se inicia la conversación y después se abre su página.
const crmForm = $('ClientWebFormForm'), crmCampo = $('ClientDetalleClic');
const avisoWa = $('wa-aviso'); let avisoTimer, ultimoClic = {}, redirigiendo = false;
function aviso(texto, ms = 4500) {
  avisoWa.textContent = texto; avisoWa.classList.add('visible');
  clearTimeout(avisoTimer); avisoTimer = setTimeout(() => avisoWa.classList.remove('visible'), ms);
}
function registrarCRM(acc) {
  if (VISTA_PREVIA || !crmForm) return false;
  const url = new URL(location.href), utm = url.searchParams.get('utm_campaign');
  const pagina = url.protocol === 'file:' ? url.href : url.origin + url.pathname;
  // El usuario no llena nada: nombre/apellido identifican el origen y campana_fb lleva el detalle
  $('ClientFirstName').value = 'Lead WhatsApp';
  $('ClientLastName').value = acc.etiqueta;
  crmCampo.value = [acc.interes, utm ? 'Campaña: ' + utm : '', 'Origen: ' + acc.origen, 'Landing: ' + P.name, 'URL: ' + pagina]
    .filter(Boolean).join(' | ').slice(0, 250);
  try { crmForm.submit(); return true; } catch (err) { return false; }
}
document.querySelectorAll('.rma-wa').forEach(a => a.addEventListener('click', () => {
  const clave = a.dataset.accion, acc = ACCIONES[clave];
  if (!acc) return;
  // El enlace abre WhatsApp en otra pestaña; esta página se queda para enviar el registro
  let enviado = false;
  if (Date.now() - (ultimoClic[clave] || 0) > 5000) { ultimoClic[clave] = Date.now(); enviado = registrarCRM(acc); }
  if (window.fbq) fbq('track', 'Contact');
  if (!acc.destino) { aviso('Abriendo WhatsApp…'); return; }
  if (redirigiendo) return;
  redirigiendo = true;
  aviso('Abriendo WhatsApp… en un momento te llevamos al ' + acc.nombre + '.', 6000);
  // Sale de la landing cuando el CRM respondió (máx. 2.5 s) y el aviso se alcanzó a leer (mín. 1.2 s)
  const inicio = Date.now();
  const ir = () => setTimeout(() => { location.href = acc.destino; }, Math.max(0, 1200 - (Date.now() - inicio)));
  if (enviado) {
    const marco = document.querySelector('iframe[name=rmaCrmFrame]');
    const t = setTimeout(ir, 2500);
    marco.addEventListener('load', () => { clearTimeout(t); ir(); }, { once: true });
  } else {
    ir();
  }
}));

// Píxel de Meta: solo después de aceptar la medición
if (PIXEL) {
  const b = document.createElement('button'); b.className = 'cookies'; b.textContent = 'Aceptar cookies de medición';
  document.body.append(b);
  b.onclick = () => {
    b.remove();
    window.fbq = function () { window.fbq.callMethod ? window.fbq.callMethod.apply(window.fbq, arguments) : window.fbq.queue.push(arguments); };
    window.fbq.queue = []; window.fbq.loaded = true; window.fbq.version = '2.0'; window._fbq = window.fbq;
    const s = document.createElement('script'); s.src = 'https://connect.facebook.net/en_US/fbevents.js'; document.head.append(s);
    fbq('init', PIXEL); fbq('track', 'PageView');
  };
}
})();
</script>
</body>
</html>

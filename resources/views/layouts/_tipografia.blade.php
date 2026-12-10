{{--
    Tipografías oficiales (Manual de identidad RMA, sección 07). Incluir después del script de Tailwind.
    - Times New Roman: logotipo y leyenda ("RMA" / "INMOBILIARIA") → clase font-logo
    - Poppins (principal): títulos, botones, etiquetas y encabezados → clase font-principal
    - Open Sans (secundaria): textos, formularios y tablas → tipografía base (font-sans)
--}}
<link rel="stylesheet" href="{{ asset('fonts/rma/rma-tipografia.css') }}">
<script>
    if (window.tailwind) tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Open Sans', 'Arial', 'sans-serif'],
                    principal: ['Poppins', 'Open Sans', 'Arial', 'sans-serif'],
                    logo: ['Times New Roman', 'Tinos', 'Times', 'serif'],
                },
            },
        },
    };
</script>
<style>
    body { font-family: var(--rma-font-secundaria); }
    h1, h2, h3, h4, h5, h6, th, button, input[type=submit], .uppercase, .font-principal { font-family: var(--rma-font-principal); }
    .font-logo, .rma-logo { font-family: var(--rma-font-logo); }
</style>

{{--
    Tipografías oficiales (Manual de identidad RMA) para PDFs generados con DomPDF.
    DomPDF necesita archivos TTF locales; Times New Roman usa la fuente "times" integrada en DomPDF.
    Uso: dentro de <style> → @include('layouts._tipografia_pdf')
--}}
@php $ttf = fn ($f) => 'file://' . str_replace('\\', '/', public_path('fonts/rma/ttf/' . $f . '.ttf')); @endphp
@font-face { font-family: 'Poppins'; font-style: normal; font-weight: normal; src: url('{{ $ttf('Poppins_500Medium') }}') format('truetype'); }
@font-face { font-family: 'Poppins'; font-style: normal; font-weight: bold; src: url('{{ $ttf('Poppins_700Bold') }}') format('truetype'); }
@font-face { font-family: 'Open Sans'; font-style: normal; font-weight: normal; src: url('{{ $ttf('OpenSans_400Regular') }}') format('truetype'); }
@font-face { font-family: 'Open Sans'; font-style: normal; font-weight: bold; src: url('{{ $ttf('OpenSans_700Bold') }}') format('truetype'); }
@font-face { font-family: 'Open Sans'; font-style: italic; font-weight: normal; src: url('{{ $ttf('OpenSans_400Regular_Italic') }}') format('truetype'); }
@font-face { font-family: 'Open Sans'; font-style: italic; font-weight: bold; src: url('{{ $ttf('OpenSans_700Bold_Italic') }}') format('truetype'); }
.rma-logo { font-family: 'Times New Roman', times, serif; font-weight: normal; letter-spacing: 1px; }

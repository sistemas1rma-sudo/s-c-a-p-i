<script src="{{ asset('js/rma-imagenes.js') }}"
        data-heic="{{ asset('vendor/heic/heic-to-1.6.7.js') }}"
        data-limite="{{ (int) min(\App\Support\LimitesSubida::porArchivo(), 10 * 1024 * 1024) }}"></script>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — RMA360° | RMA Inmobiliaria</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('layouts._tipografia')
</head>
<body class="bg-stone-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden border border-stone-200">
        <div class="bg-[#4A4A4A] p-6 text-center border-b-4 border-[#CACB02]">
            <p class="rma-logo text-sm tracking-[0.2em] text-[#CACB02]">RMA INMOBILIARIA</p>
            <h1 class="text-2xl font-bold text-white mt-1">RMA360°</h1>
            <p class="text-xs text-stone-300 mt-1">Sistema Central de Administración de Procesos Internos</p>
        </div>

        <form method="POST" action="{{ route('login.post') }}" class="p-6 space-y-4">
            @csrf

            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 text-sm rounded">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Correo Corporativo</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-3 py-2 border border-stone-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#CACB02]"
                    placeholder="usuario@rmainmobiliaria.com.mx">
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Contraseña</label>
                <input type="password" name="password" id="password" required
                    class="w-full px-3 py-2 border border-stone-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#CACB02]"
                    placeholder="••••••••">
            </div>

            <button type="submit"
                class="w-full bg-[#4A4A4A] hover:bg-stone-800 text-white font-bold py-2.5 px-4 rounded-lg transition border-b-2 border-[#CACB02]">
                Ingresar al Sistema
            </button>
        </form>

        <!-- Accesos rápidos de prueba (Entorno Dev) -->
        <div class="bg-stone-50 px-6 py-4 border-t border-stone-200">
            <p class="text-[11px] font-bold text-stone-500 uppercase mb-2">Acceso rápido de pruebas (Clave: 12345678)</p>
            <div class="grid grid-cols-2 gap-1.5 text-xs">
                <button type="button" onclick="fillLogin('gerencia@rmainmobiliaria.com.mx')" class="text-left px-2 py-1 bg-white border rounded hover:bg-amber-50 font-semibold text-stone-700">👑 Gerencia (Total)</button>
                <button type="button" onclick="fillLogin('asesor@rmainmobiliaria.com.mx')" class="text-left px-2 py-1 bg-white border rounded hover:bg-amber-50 text-stone-700">🏠 Asesor</button>
                <button type="button" onclick="fillLogin('titulacion@rmainmobiliaria.com.mx')" class="text-left px-2 py-1 bg-white border rounded hover:bg-amber-50 text-stone-700">⚖️ Titulación</button>
                <button type="button" onclick="fillLogin('recepcion@rmainmobiliaria.com.mx')" class="text-left px-2 py-1 bg-white border rounded hover:bg-amber-50 text-stone-700">🗂️ Recepción</button>
                <button type="button" onclick="fillLogin('marketing@rmainmobiliaria.com.mx')" class="text-left px-2 py-1 bg-white border rounded hover:bg-amber-50 text-stone-700 col-span-2">📣 Marketing (Cartera & Landings)</button>
            </div>
        </div>
    </div>

    <script>
        function fillLogin(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = '12345678';
        }
    </script>
</body>
</html>
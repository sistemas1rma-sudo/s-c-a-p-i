<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RMA360° — RMA Inmobiliaria')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('layouts._tipografia')
</head>
<body class="bg-[#DEE0E1] text-[#1C2020] min-h-screen flex">
    <!-- Sidebar Lateral (#1C2020 Negro Carbón) -->
    <aside class="w-64 bg-[#1C2020] text-white flex flex-col shrink-0 shadow-xl">
        <div class="p-5 border-b border-[#3D3839]">
            <span class="rma-logo text-[13px] tracking-[0.18em] text-[#CCB203]">RMA INMOBILIARIA</span>
            <h1 class="text-xl font-bold tracking-tight mt-0.5 text-white">RMA360° <span class="text-xs font-normal text-[#B8AD62]">v2.0</span></h1>
        </div>

        <nav class="flex-1 p-4 space-y-1 text-sm">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-[#3D3839] text-white font-semibold border-l-4 border-[#CCB203]' : 'text-stone-300 hover:bg-[#3D3839]/60' }} transition">
                <span>📊</span> Tablero Principal
            </a>

            @if(auth()->user()->puedeOperarExpedientes())
                <div class="pt-4 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-[#B8AD62]">Operación Comercial</div>
                <a href="{{ route('expedientes.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('expedientes.index') || request()->routeIs('expedientes.show') ? 'bg-[#3D3839] text-white font-semibold border-l-4 border-[#CCB203]' : 'text-stone-300 hover:bg-[#3D3839]/60' }} transition">
                    <span>📁</span> Expedientes
                </a>
                <a href="{{ route('expedientes.create') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('expedientes.create') ? 'bg-[#3D3839] text-white font-semibold border-l-4 border-[#CCB203]' : 'text-stone-300 hover:bg-[#3D3839]/60' }} transition">
                    <span>➕</span> Nuevo Expediente
                </a>
            @endif

            @if(auth()->user()->puedeAuditarExpedientes())
                <div class="pt-4 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-[#B8AD62]">Administración & Legal</div>
                <a href="{{ route('expedientes.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-stone-300 hover:bg-[#3D3839]/60 transition">
                    <span>✅</span> Bandeja de Revisión
                </a>
                <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-stone-300 hover:bg-[#3D3839]/60 transition">
                    <span>📄</span> Generador de Contratos
                </a>
            @endif

            @if(auth()->user()->puedeOperarMarketing())
                <div class="pt-4 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-[#B8AD62]">Marketing & Difusión</div>
                <a href="{{ route('marketing.fichas.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('marketing.fichas.*') ? 'bg-[#3D3839] text-white font-semibold border-l-4 border-[#CCB203]' : 'text-stone-300 hover:bg-[#3D3839]/60' }} transition">
                    <span>📑</span> Fichas de Expedientes
                </a>
                <a href="{{ route('marketing.propias.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('marketing.propias.*') ? 'bg-[#3D3839] text-white font-semibold border-l-4 border-[#CCB203]' : 'text-stone-300 hover:bg-[#3D3839]/60' }} transition">
                    <span>🏷️</span> Fichas Propias (Formulario)
                </a>
                <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-stone-300 hover:bg-[#3D3839]/60 transition">
                    <span>🏘️</span> Cartera de Inmuebles
                </a>
                <a href="{{ route('marketing.flyers.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('marketing.flyers.*') ? 'bg-[#3D3839] text-white font-semibold border-l-4 border-[#CCB203]' : 'text-stone-300 hover:bg-[#3D3839]/60' }} transition">
                    <span>🖼️</span> RMA FlyerExpress
                </a>
                <a href="{{ route('marketing.landings.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ (request()->routeIs('marketing.landings.*') && ! request()->routeIs('marketing.landings.prospectos*')) ? 'bg-[#3D3839] text-white font-semibold border-l-4 border-[#CCB203]' : 'text-stone-300 hover:bg-[#3D3839]/60' }} transition">
                    <span>🌐</span> RMA Landing Studio
                </a>
                <a href="{{ route('marketing.landings.prospectos') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('marketing.landings.prospectos*') ? 'bg-[#3D3839] text-white font-semibold border-l-4 border-[#CCB203]' : 'text-stone-300 hover:bg-[#3D3839]/60' }} transition">
                    <span>📇</span> Prospectos de Landings
                </a>
            @endif

            @if(auth()->user()->esGerencia())
                <div class="pt-4 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-[#CCB203]">Dirección General</div>
                <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-stone-300 hover:bg-[#3D3839]/60 transition">
                    <span>🛡️</span> Bitácora de Auditoría
                </a>
                <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-stone-300 hover:bg-[#3D3839]/60 transition">
                    <span>👥</span> Usuarios y Roles
                </a>
            @endif
        </nav>

        <div class="p-4 border-t border-[#3D3839] bg-[#1C2020]">
            <p class="text-xs font-semibold truncate text-white">{{ auth()->user()->name }}</p>
            <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-bold uppercase rounded bg-[#CCB203] text-[#1C2020]">
                Rol: {{ auth()->user()->rol }}
            </span>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="w-full text-left text-xs text-[#B8AD62] hover:text-[#CCB203] underline">
                    Cerrar sesión →
                </button>
            </form>
        </div>
    </aside>

    <!-- Contenido Principal -->
    <main class="flex-1 flex flex-col">
        <header class="bg-white border-b border-stone-300 px-8 py-4 flex justify-between items-center shadow-sm">
            <h2 class="text-lg font-bold text-[#1C2020]">@yield('header_title', 'Panel General')</h2>
            <span class="text-xs font-medium text-[#3D3839]">{{ now()->format('d/m/Y') }}</span>
        </header>

        <div class="p-8 flex-1">
            @if(session('success'))
                <div class="mb-5 bg-emerald-50 border-l-4 border-emerald-600 text-emerald-800 p-4 rounded-r-lg text-sm font-medium shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 bg-red-50 border-l-4 border-red-600 text-red-800 p-4 rounded-r-lg text-sm font-medium shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>
    @stack('scripts')
</body>
</html>
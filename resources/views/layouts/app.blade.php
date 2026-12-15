<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'SIGEL')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
    @auth
        <nav class="barra">
            <a href="{{ route('inicio') }}" class="marca">SIGEL</a>
        @if (auth()->user()->tieneRol('admin', 'operador'))
            <a href="{{ route('equipos.index') }}" class="enlace">Equipos</a>
            <a href="{{ route('prestamos.index') }}" class="enlace">Préstamos</a>
            <a href="{{ route('calendario') }}" class="enlace">Calendario</a>
        @endif
        
            @if (auth()->user()->tieneRol('admin'))
                <a href="{{ route('usuarios.index') }}" class="enlace">Usuarios</a>
                <a href="{{ route('configuracion.edit') }}" class="enlace">Configuración</a>
                <a href="{{ route('categorias.index') }}" class="enlace">Categorías</a>
                <a href="{{ route('proveedores.index') }}" class="enlace">Proveedores</a>
                <a href="{{ route('reportes.index') }}" class="enlace">Reportes</a>
            @endif
            <span class="usuario">{{ auth()->user()->nombre }} ({{ auth()->user()->rol->nombre }})</span>
            {{-- Logout por POST con @csrf: un enlace GET permitiría cerrar sesión desde otro sitio --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Cerrar sesión</button>
            </form>
        </nav>
    @endauth

    <main class="contenido">
        @if (session('exito'))
            <div class="alerta exito">{{ session('exito') }}</div>
        @endif
        @if (session('error'))
            <div class="alerta error">{{ session('error') }}</div>
        @endif

        @yield('contenido')
    </main>
</body>
</html>

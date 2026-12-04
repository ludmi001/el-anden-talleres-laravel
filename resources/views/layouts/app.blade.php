<!doctype html>
<html lang="es-AR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') | El Andén</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="barra">
    <div class="contenedor nav">
        <a class="marca" href="{{ route('inicio') }}"><span class="sello" aria-hidden="true">↗</span> El Andén</a>
        <nav aria-label="Navegación principal">
            <a @class(['activo' => request()->routeIs('inicio')]) href="{{ route('inicio') }}">Inicio</a>
            <a @class(['activo' => request()->routeIs('publico.*')]) href="{{ route('publico.talleres') }}">Talleres</a>
            <a @class(['activo' => request()->routeIs('contacto')]) href="{{ route('contacto') }}">Contacto</a>
            <a class="nav-gestion" href="{{ route('talleres.index') }}">Gestión ↗</a>
        </nav>
    </div>
</header>
<main class="contenedor contenido">
    @if (session('estado'))
        <p class="aviso exito" role="status">{{ session('estado') }}</p>
    @endif
    @if (session('fallo'))
        <p class="aviso error" role="alert">{{ session('fallo') }}</p>
    @endif
    @yield('contenido')
</main>
<footer class="pie">
    <div class="contenedor">
        <span>Centro Cultural El Andén</span>
        <a href="{{ route('contacto') }}">Av. Corrientes 6255 · Chacarita, Buenos Aires</a>
    </div>
</footer>
</body>
</html>

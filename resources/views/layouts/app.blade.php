<!doctype html>
<html lang="es-AR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') | El Telón Rojo</title>
    <link rel="icon" href="{{ asset('img/medio-telon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
<header class="barra">
    <div class="contenedor nav">
        <a class="marca" href="{{ route('inicio') }}"><img class="sello" src="{{ asset('img/medio-telon.svg') }}" width="36" height="36" alt=""> El Telón Rojo</a>
        <nav class="nav-enlaces" aria-label="Navegación principal">
            <a @class(['nav-boton', 'activo' => request()->routeIs('inicio')]) @if (request()->routeIs('inicio')) aria-current="page" @endif href="{{ route('inicio') }}">Inicio</a>
            <a @class(['nav-boton', 'activo' => request()->routeIs('publico.*')]) @if (request()->routeIs('publico.*')) aria-current="page" @endif href="{{ route('publico.talleres') }}">Talleres</a>
            <a @class(['nav-boton', 'activo' => request()->routeIs('contacto')]) @if (request()->routeIs('contacto')) aria-current="page" @endif href="{{ route('contacto') }}">Contacto</a>
            <a @class(['nav-boton', 'nav-gestion', 'activo' => request()->routeIs('talleres.*', 'inscripciones.index')]) @if (request()->routeIs('talleres.*', 'inscripciones.index')) aria-current="page" @endif href="{{ route('talleres.index') }}">Gestión <span aria-hidden="true">↗</span></a>
        </nav>
    </div>
</header>
@hasSection('navegacion')
<div class="barra-contextual">
    <nav class="contenedor" aria-label="Volver a la sección">
        @yield('navegacion')
    </nav>
</div>
@endif
<main @class(['contenido', request()->routeIs('inicio') ? 'contenido-inicio' : 'contenedor'])>
    @if (session('estado'))
        <p class="aviso exito" role="status">{{ session('estado') }}</p>
    @endif
    @if (session('fallo'))
        <p class="aviso error" role="alert">{{ session('fallo') }}</p>
    @endif
    @yield('contenido')
</main>
<footer class="pie">
    <div class="contenedor pie-columnas">
        <div class="pie-identidad">
            <a class="marca" href="{{ route('inicio') }}"><img class="sello" src="{{ asset('img/medio-telon.svg') }}" width="36" height="36" alt=""> El Telón Rojo</a>
            <p class="submarca">Centro cultural de música</p>
        </div>
        <nav class="pie-enlaces" aria-label="Enlaces del pie">
            <h2>Explorá</h2>
            <a href="{{ route('publico.talleres') }}">Cartelera de talleres <span aria-hidden="true">↗</span></a>
            <a href="{{ route('inicio') }}#talleres-realizados">Así se viven los talleres <span aria-hidden="true">↗</span></a>
        </nav>
        <div class="pie-visita">
            <h2>Vení al centro</h2>
            <address>
                <a href="{{ route('contacto') }}#ubicacion">{{ config('centro.direccion') }} · {{ config('centro.localidad') }}</a>
            </address>
        </div>
    </div>
</footer>
<script src="{{ asset('js/interfaz.js') }}?v={{ filemtime(public_path('js/interfaz.js')) }}" defer></script>
</body>
</html>

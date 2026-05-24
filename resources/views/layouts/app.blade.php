<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Rayuela')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="/"><img src="{{ asset('images/logo.png') }}" alt="Rayuela" class="navbar-logo"></a>
        <button class="nav-toggle" id="nav-toggle" aria-label="Menu"><i class="bi bi-list"></i></button>
        <div class="nav-menu" id="nav-menu">
            <ul class="nav-links">
                @auth
                    @if(Auth::user()->rol === 'alumno')
                        <li><a class="nav-link" href="{{ route('alumno.dashboard') }}">Inicio</a></li>
                        <li><a class="nav-link" href="{{ route('alumno.modulos') }}">Mis Modulos</a></li>
                    @elseif(Auth::user()->rol === 'profesor')
                        <li><a class="nav-link" href="{{ route('profesor.dashboard') }}">Mis Modulos</a></li>
                    @elseif(Auth::user()->rol === 'administrador')
                        <li><a class="nav-link" href="{{ route('admin.usuarios') }}">Usuarios</a></li>
                        <li><a class="nav-link" href="{{ route('admin.clases') }}">Clases</a></li>
                        <li><a class="nav-link" href="{{ route('admin.modulos') }}">Modulos</a></li>
                    @endif
                    <li><a class="nav-link" href="{{ route('centro') }}">Centro</a></li>
                @endauth
            </ul>
            <ul class="nav-links-right">
                @auth
                    <li><a class="nav-link" href="{{ route('perfil') }}">{{ Auth::user()->nombre }}</a></li>
                    <li><a class="nav-link" href="{{ route('logout') }}">Salir</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="container main-content">
    @if(session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('contenido')
</div>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>

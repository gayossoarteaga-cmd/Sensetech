<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CICACEP') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <!-- Bootstrap 5 CSS (desde CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Scripts -->
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ mix('js/app.js') }}" defer></script>
    <!--Icons-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body style="background: linear-gradient(to right, #bac9db, #dccbd7)">
    <div id="app">
    <nav class="navbar navbar-expand-md navbar-dark shadow-sm " style=" background: linear-gradient(to right, #6b235d, #0a4876)">
            <div class="container-fluid">
                <a class="navbar-brand" 
                href="{{ auth()->check() 
                    ? (auth()->user()->rol === 'admin' 
                        ? route('admin.inicioAdmin') 
                        : (auth()->user()->rol === 'profesor' 
                            ? route('profesor.inicioProfesor') 
                            : route('estudiante.inicioEstudiante'))
                    ) 
                    : route('login') }}">
                    <i class="fas fa-home me-3"></i>{{ config('app.name', 'CICACEP') }}
                </a>
                @auth
                @if(Auth::user()->rol === 'admin')
                {{-- Opciones para el admin --}}
                <a class="navbar-brand" href="{{route('admin.cursos.index')}}"><i class="fa-solid fa-book me-3"></i>Cursos</a>
                <a class="navbar-brand" href="{{route('admin.evaluaciones.index')}}"><i class="fa-solid fa-file me-3"></i>Evaluaciones</a>
                <a class="navbar-brand" href="{{route('admin.usuarios.index')}}"><i class="fa-solid fa-users me-3"></i>Usuarios</a>
                 <a class="navbar-brand" href="{{ route('notificaciones.index') }}"><i class="fa-solid fa-download me-3"></i>Notificaciones</a></li>
               
                <a class="navbar-brand" href="{{route('admin.descargas.index')}}"><i class="fa-solid fa-download me-3"></i>Descargas</a>
               {{-- Solicitudes igual que los demás --}}
    <a class="navbar-brand" href="{{ route('admin.solicitudes.index') }}">
        <i class="fa-solid fa-book me-3"></i>Solicitudes
    </a>
                @elseif(Auth::user()->rol === 'profesor')
                <a class="navbar-brand" href="{{route('admin.cursos.index')}}"><i class="fa-solid fa-book me-3"></i>Cursos</a>
                <a class="navbar-brand" href="{{route('admin.evaluaciones.index')}}"><i class="fa-solid fa-file me-3"></i>Evaluaciones</a>
                <a class="navbar-brand" href="{{route('admin.estudiantes.index')}}"><i class="fa-solid fa-circle-user me-3"></i>Estudiantes</a>
                <a class="navbar-brand" href="{{route('datos.profesor')}}"><i class="fa-solid fa-address-book me-3"></i>Datos</a>
     <a class="navbar-brand" href="{{ route('mis.notificaciones') }}"><i class="fa-solid fa-user-check me-3"></i>Notificaciones</a>
                <a class="navbar-brand" href="{{ route('solicitudes.aceptadas.profesor') }}"><i class="fa-solid fa-user-check me-3"></i>Solicitudes Aceptadas</a>
                @elseif(Auth::user()->rol === 'estudiante')
                {{-- Opciones para el estudiante --}}
                
                <a class="navbar-brand" href="{{route('datos.estudiante')}}"><i class="fa-solid fa-address-book me-3"></i>Datos</a>
                <a class="navbar-brand" href="{{ route('estudiante.cursos') }}">
   <a class="navbar-brand" href="{{ route('estudiante.cursos') }}">
    <i class="fa-solid fa-book me-3"></i> Solicitud
</a>



<a class="navbar-brand" href="{{ route('estudiante.mis-cursos') }}">
    <i class="fa-solid fa-graduation-cap me-3"></i>Mis Cursos
</a>

<a class="navbar-brand" href="{{ route('estudiante.mis-evaluaciones') }}">
    <i class="fa-solid fa-file-lines me-3"></i>Mis Evaluaciones
</a>


 <a class="navbar-brand" href="{{ route('mis.notificaciones') }}"><i class="fa-solid fa-user-check me-3"></i>Notificaciones</a>

                @endif
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                    </ul>
                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Iniciar Sesión') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Registrar') }}</a>
                                </li>
                            @endif
                        @else
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                {{ Auth::user()->name }}
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        {{ __('Cerrar sesión') }}
                                    </a>
                                </li>
                            </ul>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                        @endauth <!--Termina el auth-->
                        @endguest
                    </ul>
                </div>
            </div>
</nav>

        <main class="py-4">
            @yield('content')
        </main>
        
    </div>
     <!-- Bootstrap 5 JS (CDN) -->
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
     <!-- SweetAlert (CDN) -->
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


</body>
</html>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Maglares - Cuidado de los Manglares</title>

    <!-- Bootstrap -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
                <img src="{{ asset('images/maglares-logo.svg') }}" alt="Maglares" style="height:30px;" class="me-2">
                Maglares
            </a>
            <div class="d-flex">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/home') }}" class="btn btn-success ms-2">Panel</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-success me-2">Ingresar</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-success">Registrarse</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <header class="bg-success text-white text-center py-5">
        <div class="container">
            <h1 class="display-5 fw-bold">Bienvenido a Maglares</h1>
            <p class="lead">Plataforma dedicada al cuidado, monitoreo y protección de los manglares.</p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg mt-3">Únete a la comunidad</a>
        </div>
    </header>

    <!-- Sección de información -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-4">
                <h2 class="fw-bold">¿Por qué cuidar los manglares?</h2>
                <p class="text-muted">Los manglares son ecosistemas vitales que protegen la biodiversidad, regulan el clima y sostienen comunidades costeras.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">🌱 Biodiversidad</h5>
                            <p class="card-text">Los manglares son hogar de cientos de especies marinas y terrestres que dependen de su equilibrio natural.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">🌊 Protección costera</h5>
                            <p class="card-text">Actúan como barrera natural contra huracanes, marejadas y erosión, protegiendo a las comunidades cercanas.</p>
                        </div>
                    </div>
                <

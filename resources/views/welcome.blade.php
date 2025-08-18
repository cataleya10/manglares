<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manglares - Cuidado de los Manglares</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(90deg, #2e7d32, #1b5e20);">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="{{ url('/') }}">
                <i class="fa-solid fa-leaf me-2 text-success"></i>
                Manglares
            </a>
            <div class="d-flex">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/home') }}" class="btn btn-light ms-2">Panel</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Ingresar</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-light">Registrarse</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <header class="py-5 text-white text-center" style="background: url('{{ asset('images/manglar-bg.jpg') }}') center/cover no-repeat; position: relative;">
        <div class="container position-relative" style="z-index:1;">
            <h1 class="display-4 fw-bold">Bienvenido a Manglares</h1>
            <p class="lead">Plataforma dedicada al cuidado, monitoreo y protección de los manglares en Cd. del Carmen.</p>
            <a href="{{ route('register') }}" class="btn btn-success btn-lg mt-3">Únete a la comunidad</a>
        </div>
        <div style="position:absolute; inset:0; background: rgba(0,80,50,0.6);"></div>
    </header>

    <!-- Sección de información -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-success">¿Por qué cuidar los manglares?</h2>
            <p class="text-muted">Los manglares son ecosistemas vitales que protegen la biodiversidad, regulan el clima y sostienen comunidades costeras.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4 card-hover p-3">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold text-success">🌱 Biodiversidad</h5>
                        <p class="card-text">Los manglares son hogar de cientos de especies marinas y terrestres que dependen de su equilibrio natural.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4 card-hover p-3">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold text-success">🌊 Protección costera</h5>
                        <p class="card-text">Actúan como barrera natural contra huracanes, marejadas y erosión, protegiendo a las comunidades cercanas.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4 card-hover p-3">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold text-success">🌍 Regulación climática</h5>
                        <p class="card-text">Capturan CO₂ y ayudan a mitigar los efectos del cambio climático.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Estilos mínimos para la animación hover -->
<style>
.card-hover {
    transition: transform 0.2s ease-in-out;
}
.card-hover:hover {
    transform: scale(1.05);
}
</style>


    <!-- Footer -->
    <footer class="text-center text-white py-4" style="background-color:#1b5e20;">
        <p>© {{ date('Y') }} Manglares Cd. del Carmen. Todos los derechos reservados.</p>
    </footer>

    <!-- Scripts de Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

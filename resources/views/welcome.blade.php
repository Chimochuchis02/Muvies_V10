<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MUVIES & CD'S - Bienvenido al Club</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,900" rel="stylesheet" />
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-custom-dark { background-color: #18181b; }
        .bg-custom-darker { background-color: #09090b; }
        .text-indigo { color: #6366f1; }
        .btn-indigo { background-color: #6366f1; color: white; }
        .btn-indigo:hover { background-color: #4f46e5; color: white; }
        .product-card {
            aspect-ratio: 10/14;
            overflow: hidden;
            border-radius: 1.5rem;
            position: relative;
        }
        .product-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }
        .product-card:hover img { transform: scale(1.05); }
        .product-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
        }
        .product-card:hover .product-overlay { opacity: 1; }
    </style>
</head>
<body class="bg-light text-dark">
    
    <!-- Sección Hero / Portada -->
    <div class="bg-custom-darker text-white pb-5">
        <nav class="container d-flex align-items-center justify-content-between border-bottom border-secondary py-3">
            <span class="fw-bolder fs-4 text-uppercase">Muvies & CD's</span>
            @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-light rounded-pill fw-bold text-uppercase" style="font-size: 0.75rem;">Mi Tienda</a>
            @else
                <a href="{{ route('login') }}" class="text-white text-decoration-none fw-bold text-uppercase" style="font-size: 0.75rem;">Entrar</a>
            @endauth
        </nav>

        <div class="container py-5 mt-5 text-center">
            <h1 class="display-3 fw-bolder mb-4 text-uppercase lh-1">
                CINE & MÚSICA <br/> SIN LÍMITES.
            </h1>
            <p class="lead text-secondary mx-auto mb-5" style="max-width: 600px;">
                Únete a la comunidad de coleccionistas más grande. Compra artículos nuevos y seminuevos online. Para vender lo que ya no usas, visítanos en sucursal.
            </p>
            <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                <a href="{{ route('register') }}" class="btn btn-light rounded-4 fw-bolder text-uppercase px-5 py-3" style="font-size: 0.8rem; letter-spacing: 1px;">
                    Crear mi cuenta gratuita
                </a>
                <a href="#featured" class="btn btn-outline-light rounded-4 fw-bolder text-uppercase px-5 py-3" style="font-size: 0.8rem; letter-spacing: 1px;">
                    Ver Adelanto
                </a>
            </div>
        </div>
    </div>

    <!-- Adelanto del catálogo -->
    <main class="container py-5 mt-4" id="featured">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-end mb-5 gap-3">
            <div>
                <span class="text-indigo fw-bolder text-uppercase d-block mb-2" style="font-size: 0.75rem; letter-spacing: 3px;">Exclusive Preview</span>
                <h2 class="display-6 fw-bolder text-uppercase mb-0">LO QUE TE ESTÁS PERDIENDO</h2>
            </div>
            <p class="text-secondary fw-bold mb-0" style="max-width: 300px;">Más de 5,000 títulos disponibles. Regístrate para acceder al catálogo completo.</p>
        </div>

        <div class="row g-4">
            @foreach ($previewProducts as $product)
            <div class="col-6 col-lg-3">
                <div class="product-card bg-dark mb-3">
                    <img src="{{ asset('images/' . $product->imagen) }}" alt="{{ $product->titulo }}">
                    
                    <div class="product-overlay">
                        <a href="{{ route('login') }}" class="btn btn-light rounded-3 fw-bolder text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">
                            Inicia sesión para comprar
                        </a>
                    </div>
                </div>
                <h3 class="fw-bolder text-uppercase text-truncate mb-1" style="font-size: 0.9rem;">{{ $product->titulo }}</h3>
                <p class="text-secondary fw-bolder text-uppercase mb-0" style="font-size: 0.7rem;">${{ number_format($product->precio, 2) }} EXCLUSIVO SOCIOS</p>
            </div>
            @endforeach
        </div>
    </main>

    <!-- Sección de sucursales físicas -->
    <section class="container pb-5 mb-5">
        <div class="bg-warning bg-opacity-10 p-5 rounded-4 border border-warning border-opacity-25 d-flex flex-column flex-md-row align-items-center justify-content-between gap-4">
            <div class="text-center text-md-start" style="max-width: 400px;">
                <h3 class="h2 fw-bolder text-uppercase mb-3">¿Vendes artículos usados?</h3>
                <p class="text-secondary fw-bold mb-0">Visita nuestras sucursales oficiales para valoración presencial. No realizamos compras de usados a través de la plataforma digital.</p>
            </div>
            <div class="row g-3 w-100" style="max-width: 500px;">
                <div class="col-6">
                    <div class="bg-white p-4 rounded-3 border h-100 shadow-sm">
                        <h5 class="fw-bolder text-uppercase mb-1" style="font-size: 0.8rem;">Sucursal Centro</h5>
                        <p class="text-secondary fw-bold mb-0" style="font-size: 0.7rem;">Av. Principal #123</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="bg-white p-4 rounded-3 border h-100 shadow-sm">
                        <h5 class="fw-bolder text-uppercase mb-1" style="font-size: 0.8rem;">Sucursal Norte</h5>
                        <p class="text-secondary fw-bold mb-0" style="font-size: 0.7rem;">Plaza Comercial L45</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5 border-top text-center">
        <span class="fw-bolder text-uppercase text-secondary opacity-50" style="letter-spacing: 1px;">Muvies & CD's</span>
    </footer>
    
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>

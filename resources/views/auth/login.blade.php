<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acceso Clientes - MUVIES & CD'S</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,900" rel="stylesheet" />
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .bg-custom-dark { background-color: #18181b; }
        .text-indigo { color: #6366f1; }
        .btn-indigo { background-color: #6366f1; color: white; transition: all 0.3s; }
        .btn-indigo:hover { background-color: #4f46e5; color: white; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3); }
        .custom-input { background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 0.75rem; padding: 0.75rem 1.25rem; font-size: 0.875rem; font-weight: 600; transition: all 0.2s; }
        .custom-input:focus { border-color: #6366f1; box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.25); outline: none; }
        .card-container { border-radius: 2.5rem; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.1); border: 1px solid #eee; }
    </style>
</head>
<body class="min-vh-100 d-flex align-items-center justify-content-center p-3 p-md-4">
    <div class="card-container bg-white w-100 d-flex flex-column flex-md-row" style="max-width: 1000px;">
        <!-- Sección lateral -->
        <div class="bg-custom-dark p-4 p-md-5 text-white position-relative w-100 w-md-50 d-flex flex-column justify-content-between" style="overflow: hidden;">
            <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="pointer-events: none;">
                <svg width="100%" height="100%" fill="currentColor" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="40" stroke="white" stroke-width="0.1" fill="none" />
                    <rect x="20" y="20" width="60" height="60" stroke="white" stroke-width="0.1" fill="none" />
                </svg>
            </div>
            <div class="position-relative" style="z-index: 10;">
                <a href="/" class="fw-black fs-4 text-white text-decoration-none text-uppercase" style="letter-spacing: -1px;">Muvies & CD's</a>
            </div>
            <div class="position-relative py-5" style="z-index: 10;">
                <h1 class="display-5 fw-black mb-4 text-uppercase lh-1">BIENVENIDO<br/>A TU TIENDA<br/>FAVORITA.</h1>
                <p class="text-secondary fw-bold small" style="max-width: 80%;">Accede para gestionar tus compras, guardar artículos favoritos y recibir ofertas exclusivas.</p>
            </div>
            <div class="position-relative fw-bold text-uppercase text-secondary" style="z-index: 10; font-size: 0.6rem; letter-spacing: 2px;">
                Official Marketplace © 2026
            </div>
        </div>

        <!-- Formulario -->
        <div class="p-4 p-md-5 w-100 w-md-50 bg-white">
            <h2 class="h4 fw-black mb-5 text-uppercase" style="letter-spacing: -1px;">IDENTIFICACIÓN</h2>

            <x-auth-session-status class="mb-4 text-success fw-bold" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="d-flex flex-column gap-4">
                @csrf

                <!-- Correo -->
                <div>
                    <label for="email" class="form-label text-secondary fw-black text-uppercase mb-2" style="font-size: 0.65rem; letter-spacing: 2px;">Correo Electrónico</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="form-control custom-input w-100" placeholder="ejemplo@correo.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger small fw-bold" />
                </div>

                <!-- Contraseña -->
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label for="password" class="form-label text-secondary fw-black text-uppercase m-0" style="font-size: 0.65rem; letter-spacing: 2px;">Contraseña</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-secondary fw-bold text-uppercase text-decoration-none" style="font-size: 0.65rem;">¿Olvidaste tu contraseña?</a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password" required class="form-control custom-input w-100" placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger small fw-bold" />
                </div>

                <!-- Recordar sesión -->
                <div class="form-check d-flex align-items-center mt-2">
                    <input id="remember_me" type="checkbox" name="remember" class="form-check-input mt-0 me-2" style="width: 1.2rem; height: 1.2rem; cursor: pointer;">
                    <label for="remember_me" class="form-check-label text-secondary fw-bold text-uppercase mt-1" style="font-size: 0.75rem; letter-spacing: -0.5px; cursor: pointer;">
                        Recordar mi sesión
                    </label>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-indigo w-100 py-3 rounded-4 fw-black text-uppercase" style="font-size: 0.75rem; letter-spacing: 2px;">
                        Acceder a mi Cuenta
                    </button>
                </div>
            </form>

            <div class="mt-5 pt-4 border-top text-center">
                <p class="text-secondary fw-bold mb-3" style="font-size: 0.75rem;">¿AÚN NO TIENES CUENTA?</p>
                <a href="{{ route('register') }}" class="text-dark fw-black text-uppercase text-decoration-none border-bottom border-dark border-2 pb-1" style="font-size: 0.85rem; letter-spacing: 1px;">
                    Crea una cuenta ahora
                </a>
            </div>
        </div>
    </div>
</body>
</html>
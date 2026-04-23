<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear Cuenta - MUVIES & CD'S</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,900" rel="stylesheet" />
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .bg-indigo { background-color: #6366f1; }
        .text-indigo { color: #6366f1; }
        .btn-indigo { background-color: #6366f1; color: white; transition: all 0.3s; }
        .btn-indigo:hover { background-color: #4f46e5; color: white; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3); }
        .custom-input { background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 0.75rem; padding: 0.75rem 1.25rem; font-size: 0.875rem; font-weight: 600; transition: all 0.2s; }
        .custom-input:focus { border-color: #6366f1; box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.25); outline: none; }
        .card-container { border-radius: 2.5rem; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.1); border: 1px solid #eee; }
    </style>
</head>
<body class="min-vh-100 d-flex align-items-center justify-content-center p-3 p-md-4 py-5">
    <div class="card-container bg-white w-100 d-flex flex-column flex-md-row" style="max-width: 1000px;">
        <!-- Sección lateral -->
        <div class="bg-indigo p-4 p-md-5 text-white position-relative w-100 w-md-50 d-flex flex-column justify-content-between" style="overflow: hidden;">
            <div class="position-absolute top-0 end-0 w-100 h-100 opacity-25" style="pointer-events: none;">
                <svg width="100%" height="100%" fill="currentColor" viewBox="0 0 100 100" style="transform: scale(1.5) translate(20px, 0);">
                    <circle cx="50" cy="50" r="40" stroke="white" stroke-width="0.1" fill="none" />
                    <rect x="25" y="25" width="50" height="50" transform="rotate(25 50 50)" stroke="white" stroke-width="0.1" fill="none" />
                </svg>
            </div>
            <div class="position-relative" style="z-index: 10;">
                <a href="/" class="fw-black fs-4 text-white text-decoration-none text-uppercase" style="letter-spacing: -1px;">Muvies & CD's</a>
            </div>
            <div class="position-relative py-5" style="z-index: 10;">
                <h1 class="display-5 fw-black mb-4 text-uppercase lh-1">ÚNETE A LA<br/>COMUNIDAD DE<br/>COLECCIONISTAS.</h1>
                <p class="text-white-50 fw-bold small" style="max-width: 80%;">Crea tu cuenta oficial y obtén acceso prioritario a ediciones limitadas y eventos exclusivos en nuestras sucursales.</p>
            </div>
            <div class="position-relative fw-bold text-uppercase text-white-50" style="z-index: 10; font-size: 0.6rem; letter-spacing: 2px;">
                Join the Hub © 2026
            </div>
        </div>

        <!-- Formulario -->
        <div class="p-4 p-md-5 w-100 w-md-50 bg-white">
            <h2 class="h4 fw-black mb-4 text-uppercase" style="letter-spacing: -1px;">NUEVO REGISTRO</h2>

            <form method="POST" action="{{ route('register') }}" class="d-flex flex-column gap-3">
                @csrf

                <!-- Nombre -->
                <div>
                    <label for="name" class="form-label text-secondary fw-black text-uppercase mb-2" style="font-size: 0.65rem; letter-spacing: 2px;">Nombre Completo</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="form-control custom-input w-100" placeholder="Juan Pérez">
                    <x-input-error :messages="$errors->get('name')" class="mt-1 text-danger small fw-bold" />
                </div>

                <!-- Correo -->
                <div>
                    <label for="email" class="form-label text-secondary fw-black text-uppercase mb-2" style="font-size: 0.65rem; letter-spacing: 2px;">Correo Electrónico</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-control custom-input w-100" placeholder="ejemplo@correo.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-danger small fw-bold" />
                </div>

                <!-- Contraseña -->
                <div>
                    <label for="password" class="form-label text-secondary fw-black text-uppercase mb-2" style="font-size: 0.65rem; letter-spacing: 2px;">Contraseña</label>
                    <input id="password" type="password" name="password" required class="form-control custom-input w-100" placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-danger small fw-bold" />
                </div>

                <!-- Confirmar Contraseña -->
                <div>
                    <label for="password_confirmation" class="form-label text-secondary fw-black text-uppercase mb-2" style="font-size: 0.65rem; letter-spacing: 2px;">Confirmar Contraseña</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="form-control custom-input w-100" placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-danger small fw-bold" />
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-indigo w-100 py-3 rounded-4 fw-black text-uppercase" style="font-size: 0.75rem; letter-spacing: 2px;">
                        Crear mi Cuenta Oficial
                    </button>
                </div>
            </form>

            <div class="mt-4 pt-4 border-top text-center">
                <p class="text-secondary fw-bold mb-2" style="font-size: 0.75rem;">¿YA TIENES CUENTA?</p>
                <a href="{{ route('login') }}" class="text-dark fw-black text-uppercase text-decoration-none border-bottom border-dark border-2 pb-1" style="font-size: 0.85rem; letter-spacing: 1px;">
                    Inicia sesión aquí
                </a>
            </div>
        </div>
    </div>
</body>
</html>

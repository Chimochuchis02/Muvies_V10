<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MUVIES') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,900" rel="stylesheet" />

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #09090b;
            color: #f4f4f5;
            min-height: 100vh;
            margin: 0;
        }

        .bg-zinc-900 {
            background-color: #18181b !important;
        }

        .bg-zinc-950 {
            background-color: #090b0e !important;
        }

        .text-indigo-600 {
            color: #6366f1 !important;
        }

        .fw-black {
            font-weight: 900;
        }

        .tracking-tighter {
            letter-spacing: -0.05em;
        }

        .uppercase {
            text-transform: uppercase;
        }
    </style>
</head>

<body>
    <div class="d-flex min-vh-100">
        <!-- Sidebar -->
        <aside class="sidebar bg-zinc-950 border-end border-white border-opacity-10 d-none d-lg-flex flex-column"
            style="width: 280px; position: fixed; height: 100vh; z-index: 1000;">
            <div class="p-4 border-bottom border-white border-opacity-10">
                <a class="text-white text-decoration-none fw-black uppercase tracking-tighter fs-4 d-block text-center"
                    href="{{ route('admin.panel') }}">
                    MUVIES & CD'S
                </a>
            </div>

            <div class="flex-grow-1 py-4 px-3 overflow-y-auto">
                <div class="text-secondary small fw-bold uppercase tracking-widest mb-3 ps-3" style="font-size: 10px;">
                    Menú Principal</div>
                <nav class="nav flex-column gap-2">
                    <a href="{{ url('admin/panel') }}"
                        class="nav-link-custom {{ request()->is('admin/panel') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('movies.index') }}"
                        class="nav-link-custom {{ request()->routeIs('movies.*') ? 'active' : '' }}">
                        <i class="bi bi-film me-2"></i> Películas
                    </a>
                    <a href="{{ route('songs.index') }}"
                        class="nav-link-custom {{ request()->routeIs('songs.*') ? 'active' : '' }}">
                        <i class="bi bi-music-note-beamed me-2"></i> Música
                    </a>
                    <a href="{{ route('generos.index') }}"
                        class="nav-link-custom {{ request()->routeIs('generos.*') ? 'active' : '' }}">
                        <i class="bi bi-tags me-2"></i> Géneros
                    </a>
                    <a href="{{ route('Comentaries_admin') }}"
                        class="nav-link-custom {{ request()->routeIs('Comentaries_admin') ? 'active' : '' }}">
                        <i class="bi bi-chat-right-dots me-2"></i> Gestion Comentarios
                    </a>
                </nav>

                <div class="text-secondary small fw-bold uppercase tracking-widest mt-5 mb-3 ps-3"
                    style="font-size: 10px;">Sistema</div>
                <nav class="nav flex-column gap-2">
                    <a href="{{ route('profile.edit') }}" class="nav-link-custom">
                        <i class="bi bi-gear me-2"></i> Configuración
                    </a>
                </nav>
            </div>

            <div class="p-4 border-top border-white border-opacity-10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 fw-black uppercase small rounded-3">
                        <i class="bi bi-box-arrow-right me-2"></i> Salir
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-grow-1 bg-zinc-950" style="margin-left: 280px;">
            <!-- Topbar -->
            <header
                class="bg-zinc-950 border-bottom border-secondary border-opacity-10 sticky-top py-3 px-4 d-flex align-items-center justify-content-between"
                style="z-index: 900; background: rgba(9, 9, 11, 0.8); backdrop-filter: blur(12px);">
                <div>
                    @isset($header)
                        <h2 class="h5 mb-0 text-white fw-black uppercase tracking-tighter">
                            {{ $header }}
                        </h2>
                    @endisset
                </div>

                <div class="d-flex align-items-center gap-4">
                    <div class="text-end d-none d-md-block">
                        <div class="text-indigo-600 fw-black small uppercase lh-1">{{ Auth::user()->name }}</div>
                        <div class="text-secondary small uppercase mt-1" style="font-size: 9px;">Administrador</div>
                    </div>
                    <div class="bg-zinc-900 rounded-circle d-flex align-items-center justify-content-center border border-white border-opacity-10"
                        style="width: 40px; height: 40px;">
                        <i class="bi bi-person text-white"></i>
                    </div>
                </div>
            </header>

            <main class="p-4 p-lg-5">
                @if (session('success'))
                    <div
                        class="alert alert-success bg-success bg-opacity-10 border-success border-opacity-20 text-success fw-black uppercase small tracking-widest rounded-4 py-3 px-4 mb-5 shadow-sm d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-20 text-danger fw-black uppercase small tracking-widest rounded-4 py-3 px-4 mb-5 shadow-sm d-flex align-items-center gap-3">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <style>
        .sidebar {
            transition: transform 0.3s ease;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: #a1a1aa;
            text-decoration: none;
            border-radius: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            transition: all 0.2s;
        }

        .nav-link-custom:hover {
            color: white;
            background: rgba(255, 255, 255, 0.05);
        }

        .nav-link-custom.active {
            color: white;
            background: #6366f1;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .nav-link-custom i {
            font-size: 1.1rem;
        }

        /* Pagination Styling */
        .custom-pagination .pagination {
            gap: 5px;
        }

        .custom-pagination .page-link {
            background-color: #18181b !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #a1a1aa !important;
            border-radius: 8px !important;
            padding: 8px 16px !important;
            font-weight: 700 !important;
            font-size: 13px !important;
        }

        .custom-pagination .page-link:hover {
            background-color: #27272a !important;
            color: white !important;
        }

        .custom-pagination .page-item.active .page-link {
            background-color: #6366f1 !important;
            border-color: #6366f1 !important;
            color: white !important;
        }

        /* Neon Buttons */
        .btn-neon-indigo {
            background-color: #6366f1;
            border: none;
            color: white;
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.4);
        }

        .btn-neon-indigo:hover {
            background-color: #4f46e5;
            color: white;
            box-shadow: 0 0 25px rgba(99, 102, 241, 0.7);
            transform: translateY(-2px);
        }

        .btn-neon-success {
            background-color: #10b981;
            border: none;
            color: white;
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.4);
        }

        .btn-neon-success:hover {
            background-color: #059669;
            color: white;
            box-shadow: 0 0 25px rgba(16, 185, 129, 0.7);
            transform: translateY(-2px);
        }

        .btn-neon-warning {
            background-color: #f59e0b;
            border: none;
            color: white;
            box-shadow: 0 0 15px rgba(245, 158, 11, 0.4);
        }

        .btn-neon-warning:hover {
            background-color: #d97706;
            color: white;
            box-shadow: 0 0 25px rgba(245, 158, 11, 0.7);
            transform: translateY(-2px);
        }

        /* Responsive adjustments */
        @media (max-width: 991.98px) {
            aside.sidebar {
                display: none !important;
            }

            .flex-grow-1 {
                margin-left: 0 !important;
            }
        }
    </style>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
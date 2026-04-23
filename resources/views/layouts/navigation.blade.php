<nav class="navbar navbar-expand-lg border-bottom border-white border-opacity-10 sticky-top py-3" style="background: rgba(9, 9, 11, 0.8); backdrop-filter: blur(12px);">
    <div class="container">
        @if(auth()->user()->role == 'admin')
            <a class="navbar-brand text-white fw-black uppercase tracking-tighter fs-4 transition-all hover-scale"
                href="{{ url('/admin/panel') }}">
                MUVIES & CD'S
            </a>
        @else
            <a class="navbar-brand text-white fw-black uppercase tracking-tighter fs-4 transition-all hover-scale"
                href="{{ route('dashboard') }}">
                MUVIES & CD'S
            </a>
        @endif

        <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <i class="bi bi-list fs-2"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-2">
                @if(auth()->user()->role == 'admin')
                    <li class="nav-item">
                        <a class="nav-link text-white small fw-black uppercase px-3" href="{{ route('movies.index') }}">Inventario de Películas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white small fw-black uppercase px-3" href="{{ route('songs.index') }}">Inventario de Música</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white small fw-black uppercase px-3" href="{{ route('generos.index') }}">Géneros</a>
                    </li>
                @endif

                @if(auth()->user()->role == 'client')
                    <li class="nav-item">
                        <a class="nav-link text-white small fw-black uppercase {{ request()->routeIs('dashboard') ? 'border-bottom border-2' : 'text-secondary opacity-75' }}"
                            href="{{ route('dashboard') }}">Catálogo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary hover-white small fw-black uppercase px-3"
                            href="{{ route('favorites.index') }}">Favoritos</a>
                    </li>
                @endif
            </ul>

            <ul class="navbar-nav ms-auto align-items-center gap-3">
                @if(auth()->user()->role == 'client')
                    <li class="nav-item">
                        <a href="{{ route('carrito.show') }}" class="text-decoration-none">
                            <div class="bg-primary rounded-3 p-2 shadow-sm transition-transform hover-scale">
                                <i class="bi bi-cart-fill text-white"></i>
                            </div>
                        </a>
                    </li>
                @endif

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-black text-indigo-600 uppercase small" href="#" id="userDrop" role="button"
                        data-bs-toggle="dropdown">
                         {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 bg-zinc-900 py-2">
                        <li>
                            <a class="dropdown-item text-white small fw-bold uppercase py-2 px-4 hover-indigo" href="{{ route('profile.edit') }}">
                                <i class="bi bi-gear me-2"></i>{{ __('Perfil') }}
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider border-white border-opacity-10">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger small fw-bold uppercase py-2 px-4 hover-indigo">
                                    <i class="bi bi-box-arrow-right me-2"></i>{{ __('Cerrar Sesión') }}
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    .hover-indigo:hover {
        background-color: #6366f1 !important;
        color: white !important;
    }
    .hover-scale {
        transition: transform 0.2s ease;
    }
    .hover-scale:hover {
        transform: scale(1.05);
    }
    .dropdown-item {
        transition: all 0.2s;
    }
</style>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MUVIES & CD'S - Mi Biblioteca</title>

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,900" rel="stylesheet" />

    <style>
        :root {
            --bg-dark: #09090b;
            --bg-card: #18181b;
            --accent-indigo: #6366f1;
            --text-main: #f4f4f5;
            --text-muted: #a1a1aa;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Filtros CSS Modernos */
        #ver-cine:checked~main #seccion-musica { display: none; }
        #ver-musica:checked~main #seccion-cine { display: none; }

        /* Filtros de Géneros dinámicos */
        #ver-cine:checked~main .genre-item-cancion { display: none; }
        #ver-musica:checked~main .genre-item-pelicula { display: none; }

        /* Filtros de Condición */
        #ver-nuevo:checked~main .product-card:not(.condition-nuevo) { display: none; }
        #ver-usado:checked~main .product-card:not(.condition-usado) { display: none; }

        #ver-todos:checked~main label[for="ver-todos"],
        #ver-cine:checked~main label[for="ver-cine"],
        #ver-musica:checked~main label[for="ver-musica"],
        #ver-todas-condiciones:checked~main label[for="ver-todas-condiciones"],
        #ver-nuevo:checked~main label[for="ver-nuevo"],
        #ver-usado:checked~main label[for="ver-usado"] {
            background-color: var(--accent-indigo);
            color: white;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        @foreach($generos as $genero)
            #genre-{{ $genero->id }}:checked~main .product-card:not(.genre-{{ $genero->id }}) { display: none; }
            #genre-{{ $genero->id }}:checked~main label[for="genre-{{ $genero->id }}"] {
                color: var(--accent-indigo) !important;
                background: rgba(99, 102, 241, 0.1);
                border-radius: 0.5rem;
                padding-left: 0.75rem;
            }
        @endforeach

        .nav-custom {
            background: rgba(9, 9, 11, 0.8) !important;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            z-index: 1000;
        }

        .filter-pill {
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 0.6rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            font-weight: 900;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            border: 1px solid transparent;
            min-width: 100px;
            text-align: center;
        }

        .filter-pill:hover {
            color: white;
            background: rgba(255, 255, 255, 0.05);
        }

        .search-container input {
            background: var(--bg-card);
            border: 1px solid rgba(255, 255, 255, 0.05);
            color: white;
            border-radius: 1rem;
            padding: 0.75rem 1.25rem 0.75rem 3rem;
            transition: all 0.3s;
        }

        .search-container input:focus {
            background: #1e1e22;
            border-color: var(--accent-indigo);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            outline: none;
        }

        .genre-sidebar-item {
            padding: 0.5rem 0.5rem;
            transition: all 0.2s;
            border-left: 2px solid transparent;
            margin-bottom: 0.25rem;
        }

        .genre-sidebar-item:hover {
            border-left-color: var(--accent-indigo);
            background: rgba(255, 255, 255, 0.02);
        }

        /* Product Cards Premium */
        .product-card {
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .product-card-img {
            position: relative;
            border-radius: 1.5rem;
            overflow: hidden;
            background: #121214;
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.5);
        }

        .product-card:hover {
            transform: translateY(-8px);
        }

        .product-card:hover .product-card-img {
            border-color: rgba(99, 102, 241, 0.3);
            box-shadow: 0 20px 40px -15px rgba(99, 102, 241, 0.2);
        }

        .card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.9) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.3s;
            display: flex;
            align-items: flex-end;
            padding: 1.25rem;
        }

        .product-card:hover .card-overlay {
            opacity: 1;
        }

        .fw-black { font-weight: 900; }
        .tracking-tighter { letter-spacing: -0.05em; }
        .uppercase { text-transform: uppercase; }
        
        .badge-type {
            font-size: 0.6rem;
            font-weight: 900;
            padding: 0.4rem 0.7rem;
            border-radius: 0.5rem;
            background: white;
            color: black;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .price-tag {
            color: var(--accent-indigo);
            font-weight: 900;
            font-size: 0.85rem;
        }

        .cart-btn-premium {
            position: relative;
            background: rgba(99, 102, 241, 0.1);
            color: var(--accent-indigo);
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            border: 1px solid rgba(99, 102, 241, 0.2);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
        }

        .cart-btn-premium i {
            font-size: 1.2rem;
            transition: transform 0.3s;
        }

        .cart-btn-premium:hover {
            background: var(--accent-indigo);
            color: white;
            transform: scale(1.1) rotate(-5deg);
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.4);
            border-color: transparent;
        }

        .cart-btn-premium:hover i {
            transform: scale(1.1);
        }

        .cart-badge-dot {
            position: absolute;
            top: -4px;
            right: -4px;
            width: 12px;
            height: 12px;
            background: #ef4444;
            border: 2px solid var(--bg-dark);
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(239, 68, 68, 0.5);
            animation: pulse-red 2s infinite;
        }

        @keyframes pulse-red {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg-dark); }
        ::-webkit-scrollbar-thumb { background: #27272a; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #3f3f46; }
    </style>
</head>

<body>
    <input type="radio" name="filtro" id="ver-todos" class="d-none" checked>
    <input type="radio" name="filtro" id="ver-cine" class="d-none">
    <input type="radio" name="filtro" id="ver-musica" class="d-none">
    <input type="radio" name="filtro-condicion" id="ver-todas-condiciones" class="d-none" checked>
    <input type="radio" name="filtro-condicion" id="ver-nuevo" class="d-none">
    <input type="radio" name="filtro-condicion" id="ver-usado" class="d-none">
    @foreach($generos as $genero)
        <input type="radio" name="filtro-genero" id="genre-{{ $genero->id }}" class="d-none">
    @endforeach

    <nav class="sticky-top nav-custom py-3">
        <div class="container-xl d-flex align-items-center justify-content-between">
            <a href="{{ auth()->user()->role == 'admin' ? url('/admin/panel') : route('dashboard') }}" class="text-white text-decoration-none fw-black fs-4 tracking-tighter uppercase">
                Muvies <span class="text-indigo-600">&</span> CD's
            </a>

            <div class="d-flex align-items-center gap-4">
                <div class="d-none d-lg-flex gap-4 align-items-center">
                    <a href="{{ route('dashboard') }}" class="text-white text-decoration-none small fw-black uppercase">Catálogo</a>
                    <a href="{{ route('favorites.index') }}" class="text-secondary text-decoration-none small fw-black uppercase hover-white transition-all">Favoritos</a>
                    <a href="{{ route('carrito.show') }}" class="text-decoration-none">
                        <div class="cart-btn-premium">
                            <i class="bi bi-bag-heart-fill"></i>
                            @if(auth()->user()->carrito_relacion && auth()->user()->carrito_relacion->productos->count() > 0)
                                <span class="cart-badge-dot"></span>
                            @endif
                        </div>
                    </a>
                </div>

                <div class="vr bg-secondary opacity-25 d-none d-md-block" style="height: 25px;"></div>
                
                <div class="text-end">
                    <div class="text-indigo-600 fw-black small uppercase lh-1">{{ Auth::user()->name }}</div>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button class="btn btn-link p-0 text-secondary text-decoration-none fw-bold small" style="font-size: 9px;">SALIR</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="container mt-4">
            <div class="alert alert-success alert-dismissible border-0 bg-success bg-opacity-10 text-success fw-bold fade show shadow-sm rounded-4 py-3 px-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="container mt-4">
            <div class="alert alert-danger alert-dismissible border-0 bg-danger bg-opacity-10 text-danger fw-bold fade show shadow-sm rounded-4 py-3 px-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <main class="container-xl py-5">
        <!-- Hero Search Section -->
        <div class="row g-4 mb-5 align-items-center">
            <div class="col-lg-6">
                <div>
                    <h1 class="display-6 fw-black uppercase tracking-tighter mb-1">Tu Colección <span class="text-indigo-600">Premium</span></h1>
                    <p class="text-secondary small fw-bold uppercase tracking-widest">Lo mejor del cine y la música en un solo lugar</p>
                </div>
                <div class="d-flex flex-column gap-3 mt-3">
                    <div class="d-inline-flex bg-zinc-900 p-1 rounded-4 border border-white border-opacity-5 w-fit-content" style="width: fit-content;">
                        <label for="ver-todos" class="filter-pill">Ambos</label>
                        <label for="ver-cine" class="filter-pill">Cine</label>
                        <label for="ver-musica" class="filter-pill">Música</label>
                    </div>
                    <div class="d-inline-flex bg-zinc-900 p-1 rounded-4 border border-white border-opacity-5 w-fit-content" style="width: fit-content;">
                        <label for="ver-todas-condiciones" class="filter-pill">Todos</label>
                        <label for="ver-nuevo" class="filter-pill">Nuevos</label>
                        <label for="ver-usado" class="filter-pill">Usados</label>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <form action="{{ route('producto.index') }}" method="GET" class="search-container position-relative ms-lg-auto" style="max-width: 450px;">
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-4 text-secondary"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="form-control" placeholder="Explorar por título o artista..." onchange="this.form.submit()">
                </form>
            </div>
        </div>

        <div class="row g-5">
            <!-- Sidebar -->
            <aside class="col-lg-3 d-none d-lg-block">
                <div class="sticky-top" style="top: 100px;">
                    <div class="p-4 rounded-4 border border-white border-opacity-5 bg-zinc-900 bg-opacity-50">
                        <h6 class="text-secondary fw-black uppercase small tracking-widest mb-4 d-flex align-items-center gap-2">
                             <i class="bi bi-grid-fill text-indigo-600"></i> Géneros
                        </h6>
                        @if($generos->isEmpty())
                             <p class="text-secondary small italic">No hay géneros disponibles</p>
                        @else
                            <ul class="list-unstyled d-flex flex-column gap-1">
                                @foreach($generos as $genero)
                                    <li class="genre-sidebar-item genre-item-{{ $genero->tipo }}">
                                        <label for="genre-{{ $genero->id }}"
                                            class="text-secondary fw-bold uppercase small cursor-pointer hover-white transition-all d-block w-100">
                                            {{ $genero->nombre_genero }}
                                        </label>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    
                    <div class="mt-4 p-4 rounded-4 border border-indigo-600 border-opacity-10 bg-indigo-600 bg-opacity-5">
                        <h6 class="text-white fw-black uppercase small tracking-widest mb-2">Membresía V.I.P.</h6>
                        <p class="text-secondary small mb-0">Disfruta de envíos gratis en todas tus compras de cine y música.</p>
                    </div>
                </div>
            </aside>

            <!-- Grid -->
            <div class="col-lg-9">
                @if ($products->isEmpty())
                    <section class="text-center py-5 border border-dashed border-white border-opacity-10 rounded-5">
                        <i class="bi bi-search fs-1 text-secondary opacity-25 d-block mb-3"></i>
                        <h2 class="h5 fw-black uppercase m-0 tracking-tighter text-secondary">No se encontraron resultados</h2>
                        <p class="small text-secondary mt-2">Intenta con otros criterios de búsqueda</p>
                    </section>
                @else
                    <!-- Cine Section -->
                    <section id="seccion-cine" class="mb-5">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <h2 class="h4 fw-black uppercase m-0 tracking-tighter">Cinematografía</h2>
                            <span class="badge bg-indigo-600 bg-opacity-10 text-indigo-400 border border-indigo-500 border-opacity-20 uppercase small py-1 px-3 rounded-pill">Estrenos</span>
                            <hr class="flex-grow-1 border-secondary opacity-25">
                        </div>
                        <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-4">
                            @foreach ($products as $product)
                                @if ($product->tipo === 'pelicula' && $product->movie->activo === 1)
                                    <div class="col product-card genre-{{ $product->movie->id_generos }} condition-{{ $product->condicion }}">
                                        <div class="product-card-img" style="aspect-ratio: 10/14;">
                                            <img src="{{ asset('images/' . $product->imagen) }}"
                                                class="w-100 h-100 object-fit-cover">
                                            @if($product->condicion == 'usado')
                                                <div class="position-absolute top-0 end-0 p-3">
                                                    <span class="badge bg-amber-500 text-dark fw-black uppercase small shadow-sm" style="font-size: 0.55rem;">Usado</span>
                                                </div>
                                            @endif
                                            <div class="card-overlay">
                                                <a href="{{ route('product.details', ['type' => 'movie', 'id' => $product->id]) }}"
                                                    class="btn btn-light w-100 fw-black small uppercase py-2 rounded-3 shadow-lg">Ver Detalles</a>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <h6 class="small fw-black uppercase m-0 text-truncate">{{ $product->titulo }}</h6>
                                            <div class="d-flex justify-content-between align-items-center mt-1">
                                                <span class="price-tag">${{ number_format($product->precio, 2) }}</span>
                                                <span class="text-secondary uppercase fw-black" style="font-size: 0.6rem;">MXN</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </section>

                    <!-- Música Section -->
                    <section id="seccion-musica">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <h2 class="h4 fw-black uppercase m-0 tracking-tighter">Colección Musical</h2>
                            <span class="badge bg-success bg-opacity-10 text-success uppercase small py-1 px-3 rounded-pill" style="font-size: 0.65rem;">Hi-Fi</span>
                            <hr class="flex-grow-1 border-secondary opacity-25">
                        </div>
                        <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-4">
                            @foreach ($products as $product)
                                @if ($product->tipo === 'cancion' && $product->song->activo === 1)
                                    <div class="col product-card genre-{{ $product->song->id_generos }} condition-{{ $product->condicion }}">
                                        <div class="product-card-img" style="aspect-ratio: 1/1;">
                                            <img src="{{ asset('images/' . $product->imagen) }}"
                                                class="w-100 h-100 object-fit-cover">
                                            <span class="position-absolute top-0 end-0 m-3 badge-type shadow-sm">CD Audio</span>
                                            @if($product->condicion == 'usado')
                                                <div class="position-absolute top-0 start-0 p-3">
                                                    <span class="badge bg-amber-500 text-dark fw-black uppercase small shadow-sm" style="font-size: 0.55rem;">Usado</span>
                                                </div>
                                            @endif
                                            <div class="card-overlay">
                                                <a href="{{ route('product.details', ['type' => 'cancion', 'id' => $product->id]) }}"
                                                    class="btn btn-light w-100 fw-black small uppercase py-2 rounded-3 shadow-lg">Ver Detalles</a>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <h6 class="small fw-black uppercase m-0 text-truncate">{{ $product->titulo }}</h6>
                                            <div class="d-flex justify-content-between align-items-center mt-1">
                                                <span class="price-tag">${{ number_format($product->precio, 2) }}</span>
                                                <span class="text-secondary uppercase fw-black" style="font-size: 0.6rem;">MXN</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>
        </div>
    </main>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
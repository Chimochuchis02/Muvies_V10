<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MUVIES & CD'S - Mis Favoritos</title>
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
        }

        .bg-zinc-900 { background-color: var(--bg-card) !important; }
        .text-indigo-600 { color: var(--accent-indigo) !important; }
        .fw-black { font-weight: 900; }
        .tracking-tighter { letter-spacing: -0.05em; }
        .uppercase { text-transform: uppercase; }

        .btn-indigo {
            background-color: var(--accent-indigo);
            color: white;
            border-radius: 1rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.8rem 1.5rem;
            transition: all 0.3s;
            border: none;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        .btn-indigo:hover {
            background-color: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.5);
            color: white;
        }

        .nav-custom {
            background: rgba(9, 9, 11, 0.8) !important;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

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

        .product-card:hover { transform: translateY(-8px); }
        .product-card:hover .product-card-img { border-color: rgba(99, 102, 241, 0.3); }

        /* Premium Cart Button */
        .cart-btn-premium {
            position: relative;
            background: rgba(99, 102, 241, 0.1);
            color: var(--accent-indigo);
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            border: 1px solid rgba(99, 102, 241, 0.2);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
        }

        .cart-btn-premium:hover {
            background: var(--accent-indigo);
            color: white;
            transform: scale(1.1) rotate(-5deg);
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.4);
        }

        .cart-badge-dot {
            position: absolute;
            top: -2px;
            right: -2px;
            width: 10px;
            height: 10px;
            background: #ef4444;
            border: 2px solid var(--bg-dark);
            border-radius: 50%;
            box-shadow: 0 0 8px rgba(239, 68, 68, 0.5);
        }

        .card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.9) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.3s;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 1.25rem;
            gap: 0.5rem;
        }

        .product-card:hover .card-overlay { opacity: 1; }

        .price-tag {
            color: var(--accent-indigo);
            font-weight: 900;
            font-size: 0.85rem;
        }
    </style>
</head>

<body class="min-vh-100 d-flex flex-column">
    <nav class="sticky-top nav-custom py-3">
        <div class="container-xl d-flex align-items-center justify-content-between">
            <a href="{{ auth()->user()->role == 'admin' ? url('/admin/panel') : route('dashboard') }}" class="text-white text-decoration-none fw-black fs-4 tracking-tighter uppercase">
                Muvies <span class="text-indigo-600">&</span> CD's
            </a>

            <div class="d-flex align-items-center gap-4">
                <div class="d-none d-lg-flex gap-4 align-items-center">
                    <a href="{{ route('dashboard') }}" class="text-secondary text-decoration-none small fw-black uppercase hover-white transition-all">Catálogo</a>
                    <a href="{{ route('favorites.index') }}" class="text-white text-decoration-none small fw-black uppercase">Favoritos</a>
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

    <main class="container-xl py-5 flex-grow-1">
        <div class="d-flex align-items-center gap-3 mb-5">
            <div>
                <h2 class="h3 fw-black uppercase m-0 tracking-tighter text-white">Mi Biblioteca <span class="text-indigo-600">Favorita</span></h2>
                <p class="text-secondary small fw-bold uppercase tracking-widest mb-0">Tus películas y canciones guardadas</p>
            </div>
            <hr class="flex-grow-1 border-white opacity-5">
        </div>

        @if($favorites->isEmpty())
            <div class="text-center py-5 rounded-5 border border-dashed border-white border-opacity-10 bg-zinc-900 bg-opacity-30">
                <i class="bi bi-heart text-secondary fs-1 mb-3 d-block opacity-20"></i>
                <p class="text-secondary fw-bold uppercase small tracking-widest m-0">Aún no tienes elementos en favoritos</p>
                <a href="{{ route('dashboard') }}" class="btn btn-indigo mt-4 px-5">Explorar Catálogo</a>
            </div>
        @else
            <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-4">
                @foreach($favorites as $product)
                    <div class="col product-card">
                        <div class="product-card-img" style="aspect-ratio: {{ $product->tipo == 'pelicula' ? '10/14' : '1/1' }};">
                            <img src="{{ asset('images/' . $product->imagen) }}" class="w-100 h-100 object-fit-cover">
                            <div class="card-overlay">
                                <form action="{{ route('favoritos.toggle', $product->id) }}" method="POST" class="w-100 m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-danger w-100 fw-black small uppercase py-2 rounded-3 mb-1">
                                        <i class="bi bi-heartbreak-fill me-1"></i> Quitar
                                    </button>
                                </form>
                                <a href="{{ route('product.details', ['type' => $product->tipo, 'id' => $product->id]) }}"
                                    class="btn btn-light w-100 fw-black small uppercase py-2 rounded-3">Ver más</a>
                            </div>
                        </div>
                        <div class="mt-3">
                            <h6 class="small fw-black uppercase m-0 text-truncate">{{ $product->titulo }}</h6>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <span class="price-tag">${{ number_format($product->precio, 2) }}</span>
                                <span class="text-secondary uppercase fw-black" style="font-size: 0.6rem;">{{ $product->tipo }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <footer class="py-5 border-top border-white border-opacity-5 text-center mt-auto">
        <span class="small fw-bold text-secondary text-uppercase opacity-25 tracking-widest" style="font-size: 0.7rem;">Muvies & CD's Official Store © 2026</span>
    </footer>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
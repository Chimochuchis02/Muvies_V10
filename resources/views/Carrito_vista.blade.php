<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MUVIES & CD'S - Mi Carrito</title>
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
            padding: 1rem;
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

        .cart-item {
            background: rgba(24, 24, 27, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 1.5rem;
            transition: all 0.3s;
        }

        .cart-item:hover {
            background: rgba(24, 24, 27, 0.8);
            border-color: rgba(99, 102, 241, 0.2);
        }

        .summary-card {
            background: linear-gradient(135deg, #18181b 0%, #09090b 100%);
            border: 1px solid rgba(99, 102, 241, 0.1);
            border-radius: 2rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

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

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg-dark); }
        ::-webkit-scrollbar-thumb { background: #27272a; border-radius: 10px; }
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

    <main class="container-xl py-5 flex-grow-1">
        <div class="d-flex align-items-center gap-3 mb-5">
            <div>
                <h2 class="h3 fw-black uppercase m-0 tracking-tighter text-white">Mi Carrito <span class="text-indigo-600">Premium</span></h2>
                <p class="text-secondary small fw-bold uppercase tracking-widest mb-0">Revisa tus productos antes de confirmar</p>
            </div>
            <hr class="flex-grow-1 border-white opacity-5">
        </div>

        <div class="row g-5">
            <div class="col-lg-8">
                @if($carrito && $carrito->productos->count() > 0)
                        <div class="bg-zinc-900 rounded-5 p-4 border border-secondary border-opacity-10 shadow-sm">
                            @php $total = 0; @endphp
                            @foreach($carrito->productos as $producto)
                                <div class="d-flex align-items-center gap-4 py-4 border-bottom border-white border-opacity-10">
                                    <div class="position-relative">
                                        <img src="{{ asset('images/' . $producto->imagen) }}"
                                            class="rounded-4 object-fit-cover shadow-sm"
                                            style="width: 100px; height: 100px; border: 1px solid rgba(255,255,255,0.1);">
                                        <span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger fw-bold">
                                            {{ $producto->pivot->cantidad }}
                                        </span>
                                    </div>

                                    <div class="flex-grow-1">
                                        <h6 class="fw-black uppercase m-0 tracking-tight text-white">{{ $producto->titulo }}
                                        </h6>

                                        <div class="mt-2">
                                            <p class="small text-secondary fw-bold mb-0">
                                                Unitario: ${{ number_format($producto->precio, 2) }}
                                            </p>
                                            <p class="small text-indigo-600 fw-black uppercase mb-2"
                                                style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                                Subtotal:
                                                <span class="text-white">${{ number_format($producto->pivot->cantidad * $producto->precio, 2) }}</span>
                                            </p>
                                            
                                            <div class="d-flex align-items-center gap-2 bg-zinc-950 rounded-pill p-1 d-inline-flex border border-white border-opacity-10 mt-1">
                                                <form action="{{ route('carrito.update') }}" method="POST" class="m-0">
                                                    @csrf
                                                    <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                                    <input type="hidden" name="action" value="decrease">
                                                    <button type="submit" class="btn btn-dark rounded-circle p-0 d-flex align-items-center justify-content-center border-0 bg-transparent text-secondary hover-white" style="width: 28px; height: 28px; transition: all 0.2s;"><i class="bi bi-dash"></i></button>
                                                </form>
                                                <span class="fw-black text-white px-2 fs-6">{{ $producto->pivot->cantidad }}</span>
                                                <form action="{{ route('carrito.update') }}" method="POST" class="m-0">
                                                    @csrf
                                                    <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                                    <input type="hidden" name="action" value="increase">
                                                    <button type="submit" class="btn btn-dark rounded-circle p-0 d-flex align-items-center justify-content-center border-0 bg-transparent text-secondary hover-white" style="width: 28px; height: 28px; transition: all 0.2s;"><i class="bi bi-plus"></i></button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-end d-flex flex-column align-items-end gap-2">
                                        <span class="fw-black fs-5 text-white d-block">
                                            ${{ number_format($producto->pivot->cantidad * $producto->precio, 2) }}
                                        </span>
                                        <form action="{{ route('carrito.remove', $producto->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger border-0 p-0" title="Eliminar del carrito"
                                                style="font-size: 1.2rem; transition: transform 0.2s;"
                                                onmouseover="this.style.transform='scale(1.2)'"
                                                onmouseout="this.style.transform='scale(1)'">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                @php $total += ($producto->pivot->cantidad * $producto->precio); @endphp
                            @endforeach
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="bg-zinc-900 rounded-5 p-4 border border-indigo-600 border-opacity-25 shadow-lg sticky-top"
                            style="top: 100px;">
                            <h6 class="text-secondary fw-black uppercase small tracking-widest mb-4">Resumen de Pedido</h6>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-secondary small fw-bold uppercase">Subtotal General</span>
                                <span class="fw-black">${{ number_format($total ?? 0, 2) }}</span>
                            </div>

                            <div class="py-3 border-top border-secondary border-opacity-10">
                                <p class="text-secondary fw-black uppercase mb-2"
                                    style="font-size: 0.65rem; letter-spacing: 1px;">Desglose de productos:</p>
                                @foreach($carrito->productos as $producto)
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-secondary small fw-medium text-truncate me-2" style="max-width: 150px;">
                                            {{ $producto->titulo }} (x{{ $producto->pivot->cantidad }})
                                        </span>
                                        <span class="small fw-bold text-white">
                                            ${{ number_format($producto->pivot->cantidad * $producto->precio, 2) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                            @else
                        <div
                            class="text-center py-5 bg-zinc-900 rounded-5 border border-dashed border-secondary border-opacity-25">
                            <i class="bi bi-cart-x text-secondary fs-1 d-block mb-3"></i>
                            <p class="text-secondary fw-bold uppercase small tracking-widest m-0">Tu carrito está vacío</p>
                            <a href="{{ route('dashboard') }}"
                                class="btn btn-link text-indigo-600 fw-black text-decoration-none small mt-3">EXPLORAR
                                CATÁLOGO</a>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between mb-3 pt-3 border-top border-white border-opacity-5">
                        <span class="text-secondary small fw-bold uppercase">Envío V.I.P.</span>
                        <span class="text-success small fw-black uppercase">Gratis</span>
                    </div>

                    <hr class="border-white opacity-5 my-4">

                    <div class="d-flex justify-content-between align-items-end mb-4">
                        <span class="fw-black uppercase h6 m-0 text-white">Total Final</span>
                        <div class="text-end">
                            <span class="display-6 fw-black text-indigo-600 d-block tracking-tighter">
                                ${{ number_format($total ?? 0, 2) }}
                            </span>
                            <small class="text-secondary fw-bold uppercase tracking-widest" style="font-size: 9px;">IVA Incluido</small>
                        </div>
                    </div>

                    <form action="{{ route('carrito.confirmar') }}" method="POST" class="mt-4">
                        @csrf
                        <button type="submit" class="btn btn-indigo w-100 shadow-lg">
                            <i class="bi bi-shield-check me-2"></i> Confirmar Pedido
                        </button>
                    </form>

                    <div class="mt-4 pt-3 border-top border-white border-opacity-5 text-center">
                        <p class="text-secondary small fw-bold uppercase tracking-widest m-0" style="font-size: 8px;">
                            <i class="bi bi-lock-fill me-1 text-success"></i> Transacción Encriptada y Segura
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="py-5 border-top border-white border-opacity-5 text-center mt-auto">
        <span class="small fw-bold text-secondary text-uppercase opacity-25 tracking-widest" style="font-size: 0.7rem;">Muvies & CD's Official Store © 2026</span>
    </footer>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
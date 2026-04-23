<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MUVIES & CD'S - {{ $product->titulo }}</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,900" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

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

        .product-image-container {
            border-radius: 2.5rem;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.7);
            background: #121214;
        }

        .video-container {
            border-radius: 1.5rem;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .fw-black { font-weight: 900; }
        .tracking-tighter { letter-spacing: -0.05em; }
        .uppercase { text-transform: uppercase; }

        .nav-custom {
            background: rgba(9, 9, 11, 0.8) !important;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .comment-card {
            background: rgba(24, 24, 27, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-left: 4px solid var(--accent-indigo);
            transition: all 0.3s;
        }

        .comment-card:hover {
            background: rgba(24, 24, 27, 0.6);
            border-color: rgba(99, 102, 241, 0.2);
        }

        .badge-premium {
            background: rgba(99, 102, 241, 0.1);
            color: var(--accent-indigo);
            border: 1px solid rgba(99, 102, 241, 0.2);
            font-size: 0.65rem;
            padding: 0.4rem 0.8rem;
        }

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
    </style>
</head>

<body class="min-vh-100 d-flex flex-column">

    <nav class="sticky-top nav-custom py-3 bg-zinc-950">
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
            <div class="alert alert-success alert-dismissible border-0 bg-success bg-opacity-10 text-success fw-bold fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <main class="container py-5 flex-grow-1">
        @php
            $isActive = false;
            if ($product->tipo == 'pelicula' && $product->movie) {
                $isActive = $product->movie->activo == 1;
            } elseif ($product->tipo != 'pelicula' && $product->song) {
                $isActive = $product->song->activo == 1;
            }
        @endphp
        @if($isActive)
        <div class="row g-5 align-items-start">

            <div class="col-lg-6">
                <div class="product-image-container mb-4 position-relative">
                    <div class="ratio {{ $product->tipo == 'pelicula' ? 'ratio-3x4' : 'ratio-1x1' }}">
                        <img src="{{ asset('images/' . $product->imagen) }}" class="object-fit-cover w-100 h-100"
                            alt="{{ $product->titulo }}">
                    </div>
                    <div class="position-absolute top-0 start-0 p-4">
                        <span class="badge rounded-pill bg-white text-dark fw-black p-2 px-3 small uppercase tracking-widest shadow-sm">
                            {{ $product->tipo == 'pelicula' ? 'Cine' : 'Música' }}
                        </span>
                    </div>
                </div>

                <div class="p-4 bg-zinc-900 rounded-4 border border-white border-opacity-5 text-center">
                    @if($product->tipo == 'pelicula')
                        <h6 class="small fw-black uppercase tracking-widest mb-3 text-secondary opacity-50">Trailer Oficial</h6>
                        <div class="video-container ratio ratio-16x9">
                            <video controls class="w-100 h-100" poster="{{ asset('images/' . $product->imagen) }}">
                                <source src="{{ asset('trailers/' . $product->movie->video_demo) }}" type="video/mp4">
                            </video>
                        </div>
                    @else
                        <h6 class="small fw-black uppercase tracking-widest mb-3 text-secondary opacity-50">Escucha un avance</h6>
                        <div class="bg-dark bg-opacity-50 rounded-4 p-3 border border-white border-opacity-5">
                            <audio class="w-100" controls>
                                <source src="{{ asset('audios/' . $product->song->audio_demo) }}" type="audio/mpeg">
                            </audio>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-6 ps-lg-5">
                <div class="mb-5">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="text-indigo-600 small fw-black uppercase tracking-widest">
                            <i class="bi bi-box-seam me-1"></i> Stock: {{ $product->stock }} disponibles
                        </span>
                        <hr class="flex-grow-1 border-secondary opacity-25">
                    </div>
                    <h1 class="display-3 fw-black text-uppercase tracking-tighter mb-4">{{ $product->titulo }}</h1>
                    <div class="d-flex gap-2 mb-4">
                        <span class="badge bg-white text-dark fw-black uppercase p-2 px-3 tracking-widest small" style="font-size: 0.6rem;">
                            {{ $product->condicion == 'nuevo' ? 'Edición Original' : 'Segunda Mano (Usado)' }}
                        </span>
                        <span class="badge badge-premium uppercase tracking-widest">
                            {{ $product->tipo == 'pelicula' ? 'Formato Físico' : 'Hi-Fi Audio' }}
                        </span>
                    </div>
                    <p class="lead text-secondary fw-medium lh-lg mb-5">{{ $product->descripcion }}</p>

                    <div class="bg-zinc-900 rounded-4 p-4 border border-white border-opacity-5">
                        <div class="d-flex justify-content-between py-2 border-bottom border-white border-opacity-5">
                            <span class="small fw-bold text-secondary uppercase">ID Referencia</span>
                            <span class="small fw-black text-white">#{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom border-white border-opacity-5">
                            <span class="small fw-bold text-secondary uppercase">Categoría</span>
                            <span class="small fw-black text-white uppercase">{{ $product->tipo }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                             <span class="small fw-bold text-secondary uppercase">Envío</span>
                             <span class="small fw-black text-success uppercase">Gratis V.I.P.</span>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-6">
                            <span class="display-5 fw-black">${{ number_format($product->precio, 2) }}</span>
                            <span class="small fw-bold text-secondary uppercase tracking-widest ms-2">MXN</span>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <form action="{{ route('favoritos.toggle', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-link p-0 text-decoration-none transition-all hover-scale">
                                    <i class="bi {{ auth()->user()->favorites->contains($product->id) ? 'bi-heart-fill text-danger' : 'bi-heart text-secondary' }} fs-3"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="mt-4">
                        <form action="{{ route('carrito.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="producto_id" value="{{ $product->id }}">
                            
                            <div class="d-flex align-items-center justify-content-between mb-3 bg-zinc-900 p-3 rounded-4 border border-white border-opacity-5" x-data="{ cantidad: 1, max: {{ $product->stock }} }">
                                <span class="small fw-bold text-secondary uppercase tracking-widest">Cantidad</span>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" class="btn btn-dark rounded-circle d-flex align-items-center justify-content-center border border-secondary border-opacity-25" style="width: 35px; height: 35px;" @click="if(cantidad > 1) cantidad--">
                                        <i class="bi bi-dash-lg"></i>
                                    </button>
                                    <input type="number" name="cantidad" x-model="cantidad" :max="max" min="1" class="form-control bg-transparent border-0 text-white text-center fw-black fs-5 p-0 m-0" style="width: 50px; box-shadow: none;" readonly>
                                    <button type="button" class="btn btn-dark rounded-circle d-flex align-items-center justify-content-center border border-secondary border-opacity-25" style="width: 35px; height: 35px;" @click="if(cantidad < max) cantidad++">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-indigo w-100 py-3 fs-6 uppercase tracking-widest shadow-lg d-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-cart-plus-fill"></i> Añadir al Carrito
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="text-center py-5 my-5">
            <h1 class="display-3 fw-black text-uppercase tracking-tighter mb-5">{{ $product->titulo }}</h1>
            
            <div class="mx-auto bg-zinc-900 rounded-4 p-5 border border-white border-opacity-5 shadow-lg" style="max-width: 600px;">
                <div class="mb-4 mt-2">
                    <i class="bi bi-shield-lock-fill" style="font-size: 4.5rem; color: rgba(255, 255, 255, 0.05);"></i>
                </div>
                <h4 class="fw-black text-white uppercase tracking-widest mb-3">Producto no disponible</h4>
                <p class="text-secondary mb-5">Este producto no esta disponible por el momento.</p>
                <a href="{{ route('dashboard') }}" class="btn btn-indigo w-100 py-3 fs-6 uppercase tracking-widest shadow-lg d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-grid-fill"></i> Explorar Catalogo
                </a>
            </div>
        </div>
        @endif
    </main>

    @if($isActive)
    <section class="container mb-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <hr class="border-secondary border-opacity-25 mb-5">

                <h3 class="fw-black text-uppercase tracking-tighter mb-4">Reseñas de la comunidad</h3>

                <div class="bg-zinc-900 p-4 rounded-4 border border-white border-opacity-5 mb-5 shadow-sm">
                    <h6 class="small fw-black uppercase tracking-widest mb-3 text-indigo-600">¿Qué te pareció el producto?</h6>
                    <form action="{{ route('comentarios.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="producto_id" value="{{ $product->id }}">

                        <div class="mb-3">
                            <label class="small fw-bold text-secondary uppercase mb-2">Calificación</label>
                            <select name="calificacion" class="form-select bg-dark border-white border-opacity-10 text-white rounded-3">
                                <option value="5">⭐⭐⭐⭐⭐ (Excelente)</option>
                                <option value="4">⭐⭐⭐⭐ (Muy bueno)</option>
                                <option value="3">⭐⭐⭐ (Regular)</option>
                                <option value="2">⭐⭐ (Malo)</option>
                                <option value="1">⭐ (Pésimo)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <textarea name="contenido" rows="3" class="form-control bg-dark border-white border-opacity-10 text-white rounded-3"
                                placeholder="Escribe tu opinión aquí..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-indigo px-4 py-2 small">Publicar</button>
                    </form>
                </div>

                <div class="comments-list">
                    @forelse($product->comentarios->sortByDesc('created_at') as $comentario)
                        <div class="mb-4 p-4 rounded-4 comment-card">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-black text-white small uppercase tracking-wider">{{ $comentario->user->name }}</span>
                                <span class="text-warning small">
                                    {{ str_repeat('⭐', $comentario->calificacion) }}
                                </span>
                            </div>
                            <p class="text-secondary mb-2 small">{{ $comentario->contenido }}</p>
                            <span class="text-secondary opacity-50" style="font-size: 0.65rem;">
                                {{ $comentario->created_at->diffForHumans() }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-5 opacity-50">
                            <i class="bi bi-chat-dots fs-1 mb-3 d-block"></i>
                            <p class="fw-bold uppercase tracking-widest small">Sé el primero en comentar</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
    @endif

    <footer class="py-5 border-top border-white border-opacity-5 text-center mt-auto">
        <span class="small fw-bold text-secondary text-uppercase opacity-25 tracking-widest" style="font-size: 0.7rem;">Muvies & CD's Official Store © 2026 • Premium Content</span>
    </footer>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
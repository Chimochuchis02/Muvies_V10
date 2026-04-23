<x-app-layout>
    <x-slot name="header">
        Inventario de Películas
    </x-slot>

    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-black uppercase tracking-tighter m-0">Catálogo de Cine</h3>
            <p class="text-secondary small fw-bold uppercase tracking-widest mt-1 mb-0">Gestión de títulos y estrenos
            </p>
        </div>
        <a href="{{ route('movies.create') }}"
            class="btn btn-neon-indigo shadow-sm fw-black uppercase small px-4 py-2 rounded-pill transition-all">
            <i class="bi bi-plus-lg me-2"></i>Nueva Película
        </a>
    </div>


    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif


    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    <div class="card bg-zinc-900 border border-white border-opacity-10 rounded-4 overflow-hidden shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-dark-custom align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4 py-3">Portada</th>
                            <th class="py-3">Título y Director</th>
                            <th class="py-3">Género</th>
                            <th class="py-3">Precio</th>
                            <th class="py-3">Trailer</th>
                            <th class="text-center py-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($movies as $movie)
                            <tr>
                                <td class="ps-4">
                                    @if($movie->producto && $movie->producto->imagen)
                                        <div class="position-relative d-inline-block">
                                            <img src="{{ asset('images/' . $movie->producto->imagen) }}" alt="Portada"
                                                class="rounded-3 shadow-sm border border-white border-opacity-10"
                                                style="width: 50px; height: 65px; object-fit: cover;">
                                            @if(!$movie->activo)
                                                <span
                                                    class="position-absolute top-0 start-0 w-100 h-100 bg-black bg-opacity-50 rounded-3 d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-eye-slash-fill text-white small"></i>
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <div class="bg-zinc-950 rounded-3 text-center border border-white border-opacity-10"
                                            style="width: 50px; height: 65px; line-height: 65px;">
                                            <i class="bi bi-film text-secondary"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-black text-white uppercase small tracking-tighter lh-1">
                                        {{ $movie->producto->titulo }}</div>
                                    <div class="small text-secondary fw-bold uppercase mt-1" style="font-size: 10px;">
                                        {{ $movie->director }}</div>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-zinc-950 text-indigo-600 border border-white border-opacity-10 fw-black uppercase small px-3 py-2 rounded-pill">
                                        {{ $movie->genero->nombre_genero ?? 'Sin Género' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-black text-white">$
                                        {{ number_format($movie->producto->precio, 2) }}</span>
                                </td>
                                <td>
                                    @if($movie->video_demo)
                                        <button
                                            class="btn btn-dark-subtle btn-sm rounded-pill fw-bold uppercase p-0 overflow-hidden border border-white border-opacity-10"
                                            style="width: 40px; height: 40px;" data-bs-toggle="modal"
                                            data-bs-target="#videoModal{{ $movie->id }}">
                                            <i class="bi bi-play-fill text-indigo-600"></i>
                                        </button>

                                        <!-- Modal para Video -->
                                        <div class="modal fade" id="videoModal{{ $movie->id }}" tabindex="-1"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                                <div class="modal-content bg-zinc-950 border border-white border-opacity-10">
                                                    <div class="modal-header border-0 pb-0">
                                                        <h5 class="modal-title fw-black uppercase text-white">
                                                            {{ $movie->producto->titulo }} - Trailer</h5>
                                                        <button type="button" class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <video controls class="w-100 rounded-4 shadow">
                                                            <source src="{{ asset('trailers/' . $movie->video_demo) }}"
                                                                type="video/mp4">
                                                            Tu navegador no soporta video.
                                                        </video>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-secondary small fw-bold uppercase opacity-25">N/A</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('movies.edit', $movie->id) }}"
                                            class="btn btn-zinc shadow-sm rounded-3 d-flex align-items-center justify-content-center border border-white border-opacity-10"
                                            style="width: 38px; height: 38px;" data-bs-toggle="tooltip" title="Editar">
                                            <i class="bi bi-pencil-fill text-white small"></i>
                                        </a>

                                        <form action="{{ route('movies.destroy', $movie->id) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="btn {{ $movie->activo ? 'btn-outline-danger' : 'btn-outline-success' }} shadow-sm rounded-3 d-flex align-items-center justify-content-center"
                                                style="width: 38px; height: 38px;" data-bs-toggle="tooltip"
                                                title="{{ $movie->activo ? 'Desactivar' : 'Activar' }}">
                                                <i
                                                    class="bi {{ $movie->activo ? 'bi-eye-slash-fill' : 'bi-eye-fill' }} small"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-transparent border-top border-white border-opacity-10 py-4">
            <div class="d-flex justify-content-center custom-pagination">
                {{ $movies->links() }}
            </div>
        </div>
    </div>

    <style>
        .table-dark-custom thead th {
            background-color: #121217;
            color: #71717a;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 900;
            letter-spacing: 0.1em;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .table-dark-custom tbody td {
            background-color: transparent;
            color: #a1a1aa;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding-top: 1.25rem;
            padding-bottom: 1.25rem;
        }

        .table-dark-custom tbody tr:hover td {
            background-color: rgba(255, 255, 255, 0.02);
            color: white;
        }

        .btn-zinc {
            background-color: #18181b;
        }

        .btn-zinc:hover {
            background-color: #27272a;
        }

        .bg-dark-subtle {
            background-color: #09090b;
        }
    </style>
</x-app-layout>
out>
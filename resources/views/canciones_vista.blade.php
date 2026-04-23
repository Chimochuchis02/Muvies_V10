<x-app-layout>
    <x-slot name="header">
        Catálogo Musical
    </x-slot>

    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-black uppercase tracking-tighter m-0">Inventario Musical</h3>
            <p class="text-secondary small fw-bold uppercase tracking-widest mt-1 mb-0">Gestión de canciones y álbumes
            </p>
        </div>
        <a href="{{ route('songs.create') }}"
            class="btn btn-neon-success shadow-sm fw-black uppercase small px-4 py-2 rounded-pill transition-all">
            <i class="bi bi-plus-lg me-2"></i>Nueva Canción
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
                            <th class="py-3">Título y Artista</th>
                            <th class="py-3">Género</th>
                            <th class="py-3">Precio</th>
                            <th class="py-3">Demo</th>
                            <th class="text-center py-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($songs as $song)
                            <tr>
                                <td class="ps-4">
                                    @if($song->producto && $song->producto->imagen)
                                        <div class="position-relative d-inline-block">
                                            <img src="{{ asset('images/' . $song->producto->imagen) }}" alt="Portada"
                                                class="rounded-3 shadow-sm border border-white border-opacity-10"
                                                style="width: 50px; height: 50px; object-fit: cover;">
                                            @if(!$song->activo)
                                                <span
                                                    class="position-absolute top-0 start-0 w-100 h-100 bg-black bg-opacity-50 rounded-3 d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-eye-slash-fill text-white small"></i>
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <div class="bg-zinc-950 rounded-3 text-center border border-white border-opacity-10"
                                            style="width: 50px; height: 50px; line-height: 50px;">
                                            <i class="bi bi-music-note text-secondary"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-black text-white uppercase small tracking-tighter lh-1">
                                        {{ $song->producto->titulo }}</div>
                                    <div class="small text-secondary fw-bold uppercase mt-1" style="font-size: 10px;">
                                        {{ $song->artista }}</div>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-zinc-950 text-success border border-white border-opacity-10 fw-black uppercase small px-3 py-2 rounded-pill">
                                        {{ $song->genero->nombre_genero ?? 'Sin Género' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-black text-white">$
                                        {{ number_format($song->producto->precio, 2) }}</span>
                                </td>
                                <td>
                                    @if($song->audio_demo)
                                        <audio controls class="custom-audio-player">
                                            <source src="{{ asset('audios/' . $song->audio_demo) }}" type="audio/mpeg">
                                        </audio>
                                    @else
                                        <span class="text-secondary small fw-bold uppercase opacity-25">N/A</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('songs.edit', $song->id) }}"
                                            class="btn btn-zinc shadow-sm rounded-3 d-flex align-items-center justify-content-center border border-white border-opacity-10"
                                            style="width: 38px; height: 38px;" data-bs-toggle="tooltip" title="Editar">
                                            <i class="bi bi-pencil-fill text-white small"></i>
                                        </a>

                                        <form action="{{ route('songs.destroy', $song->id) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="btn {{ $song->activo ? 'btn-outline-danger' : 'btn-outline-success' }} shadow-sm rounded-3 d-flex align-items-center justify-content-center"
                                                style="width: 38px; height: 38px;" data-bs-toggle="tooltip"
                                                title="{{ $song->activo ? 'Desactivar' : 'Activar' }}">
                                                <i
                                                    class="bi {{ $song->activo ? 'bi-eye-slash-fill' : 'bi-eye-fill' }} small"></i>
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
                {{ $songs->links() }}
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

        .custom-audio-player {
            height: 30px;
            width: 150px;
            filter: invert(100%) hue-rotate(180deg) brightness(1.2);
            opacity: 0.7;
            transition: opacity 0.3s;
        }

        .custom-audio-player:hover {
            opacity: 1;
        }
    </style>
</x-app-layout>
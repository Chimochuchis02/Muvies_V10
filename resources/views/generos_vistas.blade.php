<x-app-layout>
    <x-slot name="header">
        Administración de Géneros
    </x-slot>

    <!-- Filtros Invisibles -->
    <input type="radio" name="filtro-genero" id="ver-todos" class="d-none" checked>
    <input type="radio" name="filtro-genero" id="ver-cine" class="d-none">
    <input type="radio" name="filtro-genero" id="ver-musica" class="d-none">

    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h3 class="fw-black uppercase tracking-tighter m-0">Categorías y Géneros</h3>
            <p class="text-secondary small fw-bold uppercase tracking-widest mt-1 mb-4">Gestión de taxonomía del catálogo</p>
            
            <div class="filter-wrapper">
                <div class="d-inline-flex bg-zinc-900 p-1 rounded-3 border border-white border-opacity-10">
                    <label for="ver-todos" class="filter-pill">Ambos Formatos</label>
                    <label for="ver-cine" class="filter-pill text-secondary">Solo Películas</label>
                    <label for="ver-musica" class="filter-pill text-secondary">Solo Música</label>
                </div>
            </div>
        </div>
        <a href="{{ route('generos.create') }}" class="btn btn-neon-warning shadow-sm fw-black uppercase small px-4 py-2 rounded-pill transition-all mb-1">
            <i class="bi bi-plus-lg me-2"></i>Nuevo Género
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show bg-zinc-900 border border-success border-opacity-25 text-success rounded-4 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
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
                            <th class="ps-4 py-3" style="width: 15%">ID</th>
                            <th class="py-3" style="width: 45%">Nombre del Género</th>
                            <th class="py-3" style="width: 25%">Aplica a...</th>
                            <th class="text-center py-3" style="width: 15%">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($generos as $genero)
                            <tr class="genre-row type-{{ $genero->tipo }}">
                                <td class="ps-4">
                                    <span class="text-secondary fw-bold uppercase" style="font-size: 11px;">#{{ $genero->id }}</span>
                                </td>
                                <td>
                                    <div class="fw-black text-white uppercase small tracking-tighter">{{ $genero->nombre_genero }}</div>
                                </td>
                                <td>
                                    @if($genero->tipo == 'pelicula')
                                        <span class="badge bg-zinc-950 text-indigo-600 border border-white border-opacity-10 fw-black uppercase small px-3 py-2 rounded-pill">
                                            <i class="bi bi-film me-2"></i> Películas
                                        </span>
                                    @elseif($genero->tipo == 'cancion')
                                        <span class="badge bg-zinc-950 text-success border border-white border-opacity-10 fw-black uppercase small px-3 py-2 rounded-pill">
                                            <i class="bi bi-music-note-beamed me-2"></i> Música
                                        </span>
                                    @else
                                        <span class="badge bg-zinc-950 text-warning border border-white border-opacity-10 fw-black uppercase small px-3 py-2 rounded-pill">
                                            <i class="bi bi-asterisk me-2"></i> Ambos
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('generos.edit', $genero->id) }}"
                                            class="btn btn-zinc shadow-sm rounded-3 d-flex align-items-center justify-content-center border border-white border-opacity-10"
                                            style="width: 38px; height: 38px;" data-bs-toggle="tooltip" title="Editar">
                                            <i class="bi bi-pencil-fill text-white small"></i>
                                        </a>

                                        <form action="{{ route('generos.destroy', $genero->id) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="btn {{ $genero->activo ? 'btn-outline-danger' : 'btn-outline-success' }} shadow-sm rounded-3 d-flex align-items-center justify-content-center"
                                                style="width: 38px; height: 38px;"
                                                data-bs-toggle="tooltip"
                                                title="{{ $genero->activo ? 'Desactivar' : 'Activar' }}">
                                                <i class="bi {{ $genero->activo ? 'bi-eye-slash-fill' : 'bi-eye-fill' }} small"></i>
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
        @if($generos->hasPages())
            <div class="card-footer bg-transparent border-top border-white border-opacity-10 py-4">
                <div class="d-flex justify-content-center custom-pagination">
                    {{ $generos->links() }}
                </div>
            </div>
        @endif
    </div>

    <style>
        /* Lógica de Filtros */
        #ver-cine:checked ~ .card .genre-row:not(.type-pelicula):not(.type-ambos) { display: none; }
        #ver-musica:checked ~ .card .genre-row:not(.type-cancion):not(.type-ambos) { display: none; }
        
        #ver-todos:checked ~ .d-flex label[for="ver-todos"],
        #ver-cine:checked ~ .d-flex label[for="ver-cine"],
        #ver-musica:checked ~ .d-flex label[for="ver-musica"] {
            background-color: #f4f4f5;
            color: #18181b !important;
        }

        .filter-pill {
            cursor: pointer;
            transition: all 0.2s;
            padding: 0.5rem 1.25rem;
            border-radius: 0.5rem;
            font-size: 0.65rem;
            text-transform: uppercase;
            font-weight: 900;
            letter-spacing: 0.05em;
        }

        .filter-pill:hover:not(.filter-pill-active) {
            color: white !important;
        }

        /* Estilos de Tabla */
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
    </style>
</x-app-layout>app-layout>
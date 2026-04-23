<x-app-layout>
    <x-slot name="header">
        Resumen de Actividad
    </x-slot>

    <!-- Ventana de Resumen de Actividad -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div
                class="admin-stat-card p-3 rounded-4 bg-zinc-900 border border-white border-opacity-10 d-flex align-items-center gap-3">
                <div class="stat-icon bg-indigo-600 bg-opacity-10 text-indigo-600 rounded-3 p-2">
                    <i class="bi bi-film fs-4"></i>
                </div>
                <div>
                    <div class="text-secondary small fw-bold uppercase tracking-widest" style="font-size: 0.65rem;">
                        Películas</div>
                    <div class="h4 fw-black m-0 text-white tracking-tighter">{{ \App\Models\Movie::count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div
                class="admin-stat-card p-3 rounded-4 bg-zinc-900 border border-white border-opacity-10 d-flex align-items-center gap-3">
                <div class="stat-icon bg-success bg-opacity-10 text-success rounded-3 p-2">
                    <i class="bi bi-music-note-beamed fs-4"></i>
                </div>
                <div>
                    <div class="text-secondary small fw-bold uppercase tracking-widest" style="font-size: 0.65rem;">
                        Catálogo Musical</div>
                    <div class="h4 fw-black m-0 text-white tracking-tighter">{{ \App\Models\Song::count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div
                class="admin-stat-card p-3 rounded-4 bg-zinc-900 border border-white border-opacity-10 d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning rounded-3 p-2">
                    <i class="bi bi-tags fs-4"></i>
                </div>
                <div>
                    <div class="text-secondary small fw-bold uppercase tracking-widest" style="font-size: 0.65rem;">
                        Géneros</div>
                    <div class="h4 fw-black m-0 text-white tracking-tighter">{{ \App\Models\Genero::count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gestión Principal -->
    <div class="row g-3">
        <div class="col-lg-12">
            <div class="bg-zinc-900 border border-white border-opacity-10 rounded-4 p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h3 class="h5 fw-black uppercase tracking-tighter m-0">Acciones de Gestión</h3>
                        <p class="text-secondary mb-0 small mt-1">Administra el contenido principal de la plataforma</p>
                    </div>
                    <span
                        class="badge bg-indigo-600 bg-opacity-10 text-indigo-400 border border-indigo-500 border-opacity-30 uppercase small py-2 px-3 rounded-pill">Sistema
                        Activo</span>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <a href="{{ route('movies.create') }}"
                            class="management-item bg-transparent text-white border border-white border-opacity-10 rounded-4 p-4 d-block text-decoration-none transition-all mb-3">
                            <div
                                class="management-icon-wrapper bg-indigo-600 bg-opacity-20 p-3 rounded-3 text-indigo-400 border border-indigo-500 border-opacity-30 mb-3 d-inline-block">
                                <i class="bi bi-film fs-3"></i>
                            </div>
                            <div>
                                <div class="fw-black uppercase small tracking-wider mb-1">Nueva Película</div>
                                <div class="text-secondary small">Añadir nuevos títulos al sitio</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('songs.create') }}"
                            class="management-item bg-transparent text-white border border-white border-opacity-10 rounded-4 p-4 d-block text-decoration-none transition-all mb-3">
                            <div
                                class="management-icon-wrapper bg-indigo-600 bg-opacity-20 p-3 rounded-3 text-indigo-400 border border-indigo-500 border-opacity-30 mb-3 d-inline-block">
                                <i class="bi bi-disc fs-3"></i>
                            </div>
                            <div>
                                <div class="fw-black uppercase small tracking-wider mb-1">Nueva Canción</div>
                                <div class="text-secondary small">Expandir el catálogo musical del sitio</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('generos.create') }}"
                            class="management-item bg-transparent text-white border border-white border-opacity-10 rounded-4 p-4 d-block text-decoration-none transition-all mb-3">
                            <div
                                class="management-icon-wrapper bg-indigo-600 bg-opacity-20 p-3 rounded-3 text-indigo-400 border border-indigo-500 border-opacity-30 mb-3 d-inline-block">
                                <i class="bi bi-grid-3x3-gap-fill fs-3"></i>
                            </div>
                            <div>
                                <div class="fw-black uppercase small tracking-wider mb-1">Gestionar Géneros</div>
                                <div class="text-secondary small">Organizar las categorías de contenido</div>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-3">
                        <a href="{{ route('Comentaries_admin') }}"
                            class="management-item bg-transparent text-white border border-white border-opacity-10 rounded-4 p-4 d-block text-decoration-none transition-all mb-3">
                            <div
                                class="management-icon-wrapper bg-indigo-600 bg-opacity-20 p-3 rounded-3 text-indigo-400 border border-indigo-500 border-opacity-30 mb-3 d-inline-block">
                                <i class="bi bi-chat-left-text-fill fs-3"></i>
                            </div>
                            <div>
                                <div class="fw-black uppercase small tracking-wider mb-1">Gestionar Géneros</div>
                                <div class="text-secondary small">Organizar las categorías de contenido</div>
                            </div>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <style>
        .admin-stat-card {
            border-style: dashed !important;
            opacity: 0.9;
        }

        .management-item {
            transition: all 0.3s ease;
        }

        .management-item:hover {
            background-color: rgba(255, 255, 255, 0.05) !important;
            border-color: rgba(99, 102, 241, 0.3) !important;
        }

        .management-icon-wrapper {
            transition: all 0.3s ease;
        }

        .management-item:hover .management-icon-wrapper {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.1);
        }

        .management-item:hover .bi-chat-left-text-fill {
            color: #818cf8;
        }

        .management-item:hover .bi-film {
            color: #818cf8;
        }

        .management-item:hover .bi-disc {
            color: #34d399;
        }

        .management-item:hover .bi-grid-3x3-gap-fill {
            color: #fbbf24;
        }

        .transition-all {
            transition: all 0.3s ease;
        }
    </style>
</x-app-layout>
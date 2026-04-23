<x-app-layout>
    <x-slot name="header">
        Registrar Película
    </x-slot>

    <div class="card bg-zinc-900 border border-white border-opacity-10 rounded-4 overflow-hidden shadow-sm">
        <div class="card-body p-5">
            <form action="{{ route('movies.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-5">
                    <div class="col-md-6 border-end border-white border-opacity-10">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="bg-indigo-600 bg-opacity-10 text-indigo-600 p-2 rounded-3">
                                <i class="bi bi-camera-reels fs-4"></i>
                            </div>
                            <h5 class="fw-black uppercase tracking-tighter m-0 text-white">Información General</h5>
                        </div>

                        <input type="hidden" name="tipo" value="pelicula">

                        <div class="mb-4">
                            <x-input-label for="titulo" :value="__('Título de la Película')" />
                            <x-text-input id="titulo" name="titulo" type="text" placeholder="Ej: Interstellar" value="{{ old('titulo') }}" required />
                            <x-input-error class="mt-2" :messages="$errors->get('titulo')" />
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <x-input-label for="precio" :value="__('Precio ($)')" />
                                <x-text-input id="precio" name="precio" type="number" step="0.01" placeholder="0.00" value="{{ old('precio') }}" required />
                                <x-input-error class="mt-2" :messages="$errors->get('precio')" />
                            </div>

                            <div class="col-md-4 mb-4">
                                <x-input-label for="stock" :value="__('Stock')" />
                                <x-text-input id="stock" name="stock" type="number" placeholder="0" value="{{ old('stock') }}" required />
                                <x-input-error class="mt-2" :messages="$errors->get('stock')" />
                            </div>

                            <div class="col-md-4 mb-4">
                                <x-input-label for="condicion" :value="__('Condición')" />
                                <select id="condicion" name="condicion" class="form-select bg-zinc-950 text-white border-white border-opacity-10 rounded-3 shadow-sm focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                                    <option value="nuevo" {{ old('condicion') == 'nuevo' ? 'selected' : '' }}>Nuevo</option>
                                    <option value="usado" {{ old('condicion') == 'usado' ? 'selected' : '' }}>Usado</option>
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('condicion')" />
                            </div>
                        </div>

                        <div class="mb-4">
                            <x-input-label for="descripcion" :value="__('Descripción / Sinopsis')" />
                            <textarea id="descripcion" name="descripcion" class="form-control bg-zinc-950 text-white border-white border-opacity-10 rounded-3 shadow-sm focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600" 
                                      rows="4" placeholder="Breve reseña...">{{ old('descripcion') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('descripcion')" />
                        </div>

                        <div class="mb-0">
                            <x-input-label for="imagen" :value="__('Póster de la Película')" />
                            <x-text-input id="imagen" name="imagen" type="file" required />
                            <x-input-error class="mt-2" :messages="$errors->get('imagen')" />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="bg-success bg-opacity-10 text-success p-2 rounded-3">
                                <i class="bi bi-film fs-4"></i>
                            </div>
                            <h5 class="fw-black uppercase tracking-tighter m-0 text-white">Detalles Técnicos</h5>
                        </div>

                        <div class="mb-4">
                            <x-input-label for="director" :value="__('Director')" />
                            <x-text-input id="director" name="director" type="text" placeholder="Ej: Christopher Nolan" value="{{ old('director') }}" required />
                            <x-input-error class="mt-2" :messages="$errors->get('director')" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="id_generos" :value="__('Género Cinematográfico')" />
                            <select id="id_generos" name="id_generos" class="form-select bg-zinc-950 text-white border-white border-opacity-10 rounded-3 shadow-sm focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                                <option value="" selected disabled>Selecciona un género...</option>
                                @foreach($generos as $genero)
                                    @if ($genero->activo === 1)
                                        <option value="{{ $genero->id }}" {{ old('id_generos') == $genero->id ? 'selected' : '' }}>
                                            {{ $genero->nombre_genero }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('id_generos')" />
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <x-input-label for="duracion" :value="__('Duración')" />
                                <x-text-input id="duracion" name="duracion" type="text" placeholder="169 min" value="{{ old('duracion') }}" required />
                                <x-input-error class="mt-2" :messages="$errors->get('duracion')" />
                            </div>
                            <div class="col-md-6 mb-4">
                                <x-input-label for="fecha_lanzamiento" :value="__('Fecha de Lanzamiento')" />
                                <x-text-input id="fecha_lanzamiento" name="fecha_lanzamiento" type="date" value="{{ old('fecha_lanzamiento') }}" required />
                                <x-input-error class="mt-2" :messages="$errors->get('fecha_lanzamiento')" />
                            </div>
                        </div>

                        <div class="mb-0">
                            <x-input-label for="video_demo" :value="__('Trailer (Archivo de Video)')" />
                            <x-text-input id="video_demo" name="video_demo" type="file" required />
                            <x-input-error class="mt-2" :messages="$errors->get('video_demo')" />
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-4 border-top border-white border-opacity-10 d-flex justify-content-end gap-3">
                    <a href="{{ route('movies.index') }}" class="btn btn-outline-light px-4 fw-black uppercase small rounded-pill">Cancelar</a>
                    <x-primary-button>
                        {{ __('Guardar Película') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
/x-app-layout>
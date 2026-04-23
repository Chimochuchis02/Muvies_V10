<x-app-layout>
    <x-slot name="header">
        Editar Película: {{ $movie->producto->titulo }}
    </x-slot>

    <div class="card bg-zinc-900 border border-white border-opacity-10 rounded-4 overflow-hidden shadow-sm">
        <div class="card-body p-5">
            <form action="{{ route('movies.update', $movie->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-md-6">
                        <x-input-label for="titulo" :value="__('Título de la Película')" />
                        <x-text-input id="titulo" name="titulo" type="text" value="{{ old('titulo', $movie->producto->titulo) }}" required />
                        <x-input-error class="mt-2" :messages="$errors->get('titulo')" />
                    </div>

                    <div class="col-md-6">
                        <x-input-label for="director" :value="__('Director')" />
                        <x-text-input id="director" name="director" type="text" value="{{ old('director', $movie->director) }}" required />
                        <x-input-error class="mt-2" :messages="$errors->get('director')" />
                    </div>

                    <div class="col-md-3">
                        <x-input-label for="id_generos" :value="__('Género')" />
                        <select id="id_generos" name="id_generos" class="form-select bg-zinc-950 text-white border-white border-opacity-10 rounded-3 shadow-sm focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                            @foreach($generos as $genero)
                                @if ($genero->activo === 1)
                                    <option value="{{ $genero->id }}" {{ old('id_generos', $movie->id_generos) == $genero->id ? 'selected' : '' }}>
                                        {{ $genero->nombre_genero }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('id_generos')" />
                    </div>

                    <div class="col-md-3">
                        <x-input-label for="precio" :value="__('Precio ($)')" />
                        <x-text-input id="precio" name="precio" type="number" step="0.01" value="{{ old('precio', $movie->producto->precio) }}" required />
                        <x-input-error class="mt-2" :messages="$errors->get('precio')" />
                    </div>

                    <div class="col-md-3">
                        <x-input-label for="stock" :value="__('Stock')" />
                        <x-text-input id="stock" name="stock" type="number" value="{{ old('stock', $movie->producto->stock) }}" required />
                        <x-input-error class="mt-2" :messages="$errors->get('stock')" />
                    </div>

                    <div class="col-md-3">
                        <x-input-label for="condicion" :value="__('Condición')" />
                        <select id="condicion" name="condicion" class="form-select bg-zinc-950 text-white border-white border-opacity-10 rounded-3 shadow-sm focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                            <option value="nuevo" {{ old('condicion', $movie->producto->condicion) == 'nuevo' ? 'selected' : '' }}>Nuevo</option>
                            <option value="usado" {{ old('condicion', $movie->producto->condicion) == 'usado' ? 'selected' : '' }}>Usado</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('condicion')" />
                    </div>

                    <div class="col-md-6">
                        <x-input-label for="imagen" :value="__('Cambiar Portada')" />
                        <x-text-input id="imagen" name="imagen" type="file" accept="image/*" />
                        <x-input-error class="mt-2" :messages="$errors->get('imagen')" />
                        <div class="mt-3 d-flex align-items-center gap-3">
                            <span class="text-secondary small uppercase fw-bold tracking-widest">Póster actual:</span>
                            <img src="{{ asset('images/' . $movie->producto->imagen) }}" width="60" class="rounded-3 border border-white border-opacity-10 shadow-sm">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <x-input-label for="video_demo" :value="__('Cambiar Trailer')" />
                        <x-text-input id="video_demo" name="video_demo" type="file" accept="video/mp4" />
                        <x-input-error class="mt-2" :messages="$errors->get('video_demo')" />
                        @if($movie->video_demo)
                            <div class="mt-3 bg-zinc-950 p-3 rounded-3 border border-white border-opacity-10 d-flex align-items-center gap-2">
                                <i class="bi bi-play-circle-fill text-indigo-600 fs-4"></i>
                                <span class="text-secondary small fw-bold">Trailer cargado correctamente</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-5 pt-4 border-top border-white border-opacity-10 d-flex justify-content-end gap-3">
                    <a href="{{ route('movies.index') }}" class="btn btn-outline-light px-4 fw-black uppercase small rounded-pill">Cancelar</a>
                    <x-primary-button>
                        {{ __('Actualizar Película') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
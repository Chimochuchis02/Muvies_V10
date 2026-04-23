<x-app-layout>
    <x-slot name="header">
        Editar Álbum/Canción: {{ $song->producto->titulo }}
    </x-slot>

    <div class="card bg-zinc-900 border border-white border-opacity-10 rounded-4 overflow-hidden shadow-sm">
        <div class="card-body p-5">
            <form action="{{ route('songs.update', $song->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-md-6">
                        <x-input-label for="titulo" :value="__('Título')" />
                        <x-text-input id="titulo" name="titulo" type="text" value="{{ old('titulo', $song->producto->titulo) }}" required />
                        <x-input-error class="mt-2" :messages="$errors->get('titulo')" />
                    </div>

                    <div class="col-md-6">
                        <x-input-label for="artista" :value="__('Artista')" />
                        <x-text-input id="artista" name="artista" type="text" value="{{ old('artista', $song->artista) }}" required />
                        <x-input-error class="mt-2" :messages="$errors->get('artista')" />
                    </div>

                    <div class="col-md-3">
                        <x-input-label for="id_generos" :value="__('Género')" />
                        <select id="id_generos" name="id_generos" class="form-select bg-zinc-950 text-white border-white border-opacity-10 rounded-3 shadow-sm focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                            @foreach($generos as $genero)
                                @if ($genero->activo === 1)
                                    <option value="{{ $genero->id }}" {{ old('id_generos', $song->id_generos) == $genero->id ? 'selected' : '' }}>
                                        {{ $genero->nombre_genero }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('id_generos')" />
                    </div>

                    <div class="col-md-3">
                        <x-input-label for="precio" :value="__('Precio ($)')" />
                        <x-text-input id="precio" name="precio" type="number" step="0.01" value="{{ old('precio', $song->producto->precio) }}" required />
                        <x-input-error class="mt-2" :messages="$errors->get('precio')" />
                    </div>

                    <div class="col-md-3">
                        <x-input-label for="stock" :value="__('Stock')" />
                        <x-text-input id="stock" name="stock" type="number" value="{{ old('stock', $song->producto->stock) }}" required />
                        <x-input-error class="mt-2" :messages="$errors->get('stock')" />
                    </div>

                    <div class="col-md-3">
                        <x-input-label for="condicion" :value="__('Condición')" />
                        <select id="condicion" name="condicion" class="form-select bg-zinc-950 text-white border-white border-opacity-10 rounded-3 shadow-sm focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                            <option value="nuevo" {{ old('condicion', $song->producto->condicion) == 'nuevo' ? 'selected' : '' }}>Nuevo</option>
                            <option value="usado" {{ old('condicion', $song->producto->condicion) == 'usado' ? 'selected' : '' }}>Usado</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('condicion')" />
                    </div>

                    <div class="col-md-6">
                        <x-input-label for="imagen" :value="__('Cambiar Portada')" />
                        <x-text-input id="imagen" name="imagen" type="file" accept="image/*" />
                        <x-input-error class="mt-2" :messages="$errors->get('imagen')" />
                        <div class="mt-3 d-flex align-items-center gap-3">
                            <span class="text-secondary small uppercase fw-bold tracking-widest">Imagen actual:</span>
                            <img src="{{ asset('images/' . $song->producto->imagen) }}" width="50" class="rounded-3 border border-white border-opacity-10 shadow-sm">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <x-input-label for="audio_demo" :value="__('Cambiar Audio Demo')" />
                        <x-text-input id="audio_demo" name="audio_demo" type="file" accept="audio/mpeg" />
                        <x-input-error class="mt-2" :messages="$errors->get('audio_demo')" />
                        @if($song->audio_demo)
                            <div class="mt-3 bg-zinc-950 p-3 rounded-3 border border-white border-opacity-10 d-flex align-items-center gap-2">
                                <i class="bi bi-music-note-beamed text-success fs-4"></i>
                                <span class="text-secondary small fw-bold">Demo de audio cargada</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-5 pt-4 border-top border-white border-opacity-10 d-flex justify-content-end gap-3">
                    <a href="{{ route('songs.index') }}" class="btn btn-outline-light px-4 fw-black uppercase small rounded-pill">Cancelar</a>
                    <x-primary-button>
                        {{ __('Actualizar Canción') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
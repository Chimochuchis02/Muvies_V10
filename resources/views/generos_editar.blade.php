<x-app-layout>
    <x-slot name="header">
        Editar Género: {{ $genero->nombre_genero }}
    </x-slot>

    <div class="card bg-zinc-900 border border-white border-opacity-10 rounded-4 overflow-hidden shadow-sm mt-4">
        <div class="card-body p-5">
            <form action="{{ route('generos.update', $genero->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-md-6">
                        <x-input-label for="nombre_genero" :value="__('Nombre del Género')" />
                        <x-text-input id="nombre_genero" name="nombre_genero" type="text" value="{{ old('nombre_genero', $genero->nombre_genero) }}" required />
                        <x-input-error class="mt-2" :messages="$errors->get('nombre_genero')" />
                    </div>

                    <div class="col-md-6">
                        <x-input-label for="tipo" :value="__('Aplica a...')" />
                        <select id="tipo" name="tipo" class="form-select bg-zinc-950 text-white border-white border-opacity-10 rounded-3 shadow-sm focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                            <option value="pelicula" {{ old('tipo', $genero->tipo) == 'pelicula' ? 'selected' : '' }}>Películas</option>
                            <option value="cancion" {{ old('tipo', $genero->tipo) == 'cancion' ? 'selected' : '' }}>Albumes/Canciones</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('tipo')" />
                    </div>
                </div>

                <div class="mt-5 pt-4 border-top border-white border-opacity-10 d-flex justify-content-end gap-3">
                    <a href="{{ route('generos.index') }}" class="btn btn-outline-light px-4 fw-black uppercase small rounded-pill">Cancelar</a>
                    <x-primary-button>
                        <i class="bi bi-pencil-fill me-2"></i>{{ __('Actualizar Género') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
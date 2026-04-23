<x-app-layout>
    <x-slot name="header">
        Moderación de Comentarios
    </x-slot>

    <div class="bg-zinc-900 border border-white border-opacity-10 rounded-4 p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h3 class="h5 fw-black uppercase tracking-tighter m-0 text-white">Buzón de Interacción</h3>
                <p class="text-secondary mb-0 small mt-1">Revisa y elimina comentarios de los usuarios</p>
            </div>
            <span
                class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-30 uppercase small py-2 px-3 rounded-pill">
                {{ $comentarios->total() }} Comentarios totales
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle border-transparent">
                <thead class="text-secondary small fw-bold uppercase tracking-widest">
                    <tr>
                        <th class="border-0 pb-3">Usuario</th>
                        <th class="border-0 pb-3">Producto</th>
                        <th class="border-0 pb-3">Comentario</th>
                        <th class="border-0 pb-3">Fecha</th>
                        <th class="border-0 pb-3 text-end">Acción</th>
                    </tr>
                </thead>
                <tbody class="text-white-50">
                    @foreach($comentarios as $comentario)
                        <tr class="border-white border-opacity-5">
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-indigo-600 rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 30px; height: 30px; font-size: 0.8rem;">
                                        {{ strtoupper(substr($comentario->user->name, 0, 1)) }}
                                    </div>
                                    <span class="text-white fw-bold">{{ $comentario->user->name }}</span>
                                </div>
                            </td>
                            <td>{{ $comentario->producto->titulo }}</td>
                            <td class="small italic text-white">"{{ $comentario->contenido }}"</td>
                            <td class="small">{{ $comentario->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <form action="{{ route('comentarios.destroy', $comentario->id) }}" method="POST"
                                    onsubmit="return confirm('¿Seguro que quieres borrar este comentario?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger border-opacity-25 rounded-3">
                                        <i class="bi bi-trash3-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $comentarios->links() }}
        </div>
    </div>

    <style>
        .table-hover tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.02) !important;
            transition: all 0.2s ease;
        }

        .pagination .page-link {
            background-color: #18181b;
            border-color: rgba(255, 255, 255, 0.1);
            color: #a1a1aa;
        }

        .pagination .page-item.active .page-link {
            background-color: #4f46e5;
            border-color: #6366f1;
        }
    </style>
</x-app-layout>
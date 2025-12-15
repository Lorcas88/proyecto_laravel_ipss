@extends('layouts.app')

@section('title', 'Lista de Proyectos')
@section('header', 'Lista de Proyectos')

@section('content')
    @if($user)
        <div class="sm:fixed sm:top-0 sm:left-0 p-6 text-left z-10">
            <div>Bienvenido, {{ $user['name'] }}</div>
        </div>
    @endif

    @if (Route::has('login'))
        <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline-2 focus:rounded-sm focus:outline-red-500 cursor-pointer">Cerrar sesión</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline-2 focus:rounded-sm focus:outline-red-500">Iniciar sesión</a>
            @endauth
        </div>
    @endif

    <div class="flex justify-between w-full items-center my-6">
        <div><strong>Valor UF:</strong> ${{ number_format($valorUf, 2, ',', '.') }}</div>
        <a class="primary-button" href="/proyectos/create">Nuevo Proyecto</a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-red-600 shadow-md w-full transition-all hover:shadow-red-400/20">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-red-600 text-white text-left *:py-4 *:px-4 *:text-lg *:font-semibold">
                    <th>Nombre</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($proyectos as $proyecto)
                    <tr class="hover:bg-red-50 dark:hover:bg-[#222] transition-colors">
                        <td class="py-3 px-4 font-medium">{{ $proyecto->nombre }}</td>

                        <td class="py-3 px-4">
                            <span class="
                                @if($proyecto->estado === 0) text-yellow-500
                                @elseif($proyecto->estado === 1) text-blue-500
                                @else text-green-500 @endif
                                font-semibold
                            ">
                                @if($proyecto->estado === 0)
                                    Pendiente
                                @elseif($proyecto->estado === 1)
                                    En Progreso
                                @else
                                    Completado
                                @endif
                            </span>
                        </td>

                        <td class="py-3 px-4 flex items-center gap-3 relative">
                            <a href="/proyectos/{{ $proyecto->id }}" class="relative">
                                <x-heroicon-o-document class="peer/view size-5 cursor-pointer text-gray-700 dark:text-gray-300 hover:text-red-600 transition-colors" />
                                <span class="absolute invisible peer-hover/view:visible bg-red-600 text-white text-xs py-1 px-2 rounded top-6 -left-4 shadow-md z-2 text-center">
                                    Ver detalle
                                </span>
                            </a>

                            <a href="/proyectos/{{ $proyecto->id }}/edit" class="relative">
                                <x-heroicon-o-pencil-square class="peer/edit size-5 cursor-pointer text-gray-700 dark:text-gray-300 hover:text-red-600 transition-colors" />
                                <span class="absolute invisible peer-hover/edit:visible bg-red-600 text-white text-xs py-1 px-2 rounded top-6 -left-3 shadow-md z-2 text-center">
                                    Editar
                                </span>
                            </a>

                            <dialog 
                              closedby="any"
                              id="modal-{{ $proyecto->id }}" 
                              class="rounded-xl shadow-2xl p-6 backdrop:bg-white backdrop:opacity-50 fixed inset-0 m-auto max-w-md w-[90%] bg-white dark:bg-gray-900"
                            >
                                <h2 class="text-gray-600 dark:text-gray-300 text-lg font-semibold mb-3">¿Eliminar proyecto?</h2>
                                <p class="text-gray-600 dark:text-gray-300 mb-6">
                                    Esta acción no se puede deshacer. ¿Estás seguro de eliminar <b>{{ $proyecto->nombre }}</b>?
                                </p>

                                <form method="POST" action="/proyectos/{{ $proyecto->id }}" class="flex justify-end gap-3">
                                    @csrf
                                    @method('DELETE')

                                    <button type="button" onclick="closeModal('{{ $proyecto->id }}')"
                                        class="px-4 py-2 rounded-lg border border-gray-400 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-[#222] transition">
                                        Cancelar
                                    </button>

                                    <button type="submit"
                                        class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition">
                                        Eliminar
                                    </button>
                                </form>
                            </dialog>

                            <button type="button" onclick="openModal('{{ $proyecto->id }}')" class="relative">
                                <x-heroicon-o-trash
                                    class="peer/delete size-5 cursor-pointer text-gray-700 dark:text-gray-300 hover:text-red-600 transition-colors"
                                />
                                <span class="absolute invisible peer-hover/delete:visible bg-red-600 text-white text-xs py-1 px-2 rounded top-6 -left-4 shadow-md z-2 text-center">
                                    Eliminar
                                </span>
                            </button>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-6 text-center text-gray-500 dark:text-gray-400">
                            No hay proyectos registrados
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

<script>
    function openModal(id) {
        const dialog = document.getElementById(`modal-${id}`);
        if (dialog) dialog.showModal();
    }

    function closeModal(id) {
        const dialog = document.getElementById(`modal-${id}`);
        if (dialog) dialog.close();
    }
</script>


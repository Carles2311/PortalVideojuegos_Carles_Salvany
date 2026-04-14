<x-app-layout>
    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <a href="/dashboard" class="text-blue-600 hover:text-blue-800">
            &larr; Volver a todos los juegos
        </a>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white h-100vh overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 h-screen text-gray-900 overflow-x-auto">
                     <table class="min-w-full text-sm text-left text-gray-600">
            <thead class="bg-gray-100 text-xs uppercase text-gray-700">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Nombre</th>
                    <th class="px-6 py-3">Descripción</th>
                    <th class="px-6 py-3">Path</th>
                    <th class="px-6 py-3">Creado</th>
                    <th class="px-6 py-3">Actualizado</th>
                    <th class="px-6 py-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @foreach ($games as $game)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $game->id }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $game->title }}
                        </td>

                        <td class="px-6 py-4 max-w-xs truncate">
                            {{ $game->description }}
                        </td>

                        <td class="px-6 py-4 text-blue-600">
                            {{ $game->path }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $game->created_at }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $game->updated_at }}
                        </td>

                        <td class="px-6 py-4 flex justify-center gap-2">
                            <!-- Botón Editar -->
                            <a href="{{ route('games.edit', $game->id) }}"
                               class="px-3 py-1 bg-blue-500  rounded-lg hover:bg-blue-600 transition">
                                Editar
                            </a>

                            <!-- Botón Eliminar -->
                            <form action="{{ route('games.destroy', $game->id) }}" method="POST"
                                  onsubmit="return confirm('¿Seguro que quieres eliminar este juego?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="px-3 py-1 bg-red-500  rounded-lg hover:bg-red-600 transition">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
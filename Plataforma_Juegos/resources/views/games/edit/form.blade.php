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
                <div class="p-6 h-screen text-gray-900">
                    <form action="{{ route('games.update', $game->id) }}" method="POST"
          class="bg-white shadow-lg rounded-xl p-6 space-y-4">
        
        @csrf
        @method('PUT')

        <!-- Nombre -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Nombre</label>
            <input type="text" name="name"
                   value="{{ old('name', $game->name) }}"
                   class="w-full mt-1 p-2 border rounded-lg focus:ring focus:ring-blue-200"
                   required>
        </div>

        <!-- Descripción -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Descripción</label>
            <textarea name="description" rows="4"
                      class="w-full mt-1 p-2 border rounded-lg focus:ring focus:ring-blue-200"
                      required>{{ old('description', $game->description) }}</textarea>
        </div>

        <!-- Path -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Path</label>
            <input type="text" name="path"
                   value="{{ old('path', $game->path) }}"
                   class="w-full mt-1 p-2 border rounded-lg focus:ring focus:ring-blue-200"
                   required>
        </div>

        <!-- Botones -->
        <div class="flex justify-between items-center">
            <a href="{{ route('games.edit.index') }}"
               class="text-gray-600 hover:underline">
                ← Volver
            </a>

            <button type="submit"
                    class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                Guardar cambios
            </button>
        </div>

    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
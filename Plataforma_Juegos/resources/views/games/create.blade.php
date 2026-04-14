<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<body>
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
                    <h2 class="text-2xl font-bold mb-6 text-gray-800">
            Crear Nuevo Juego
        </h2>

        <form action="/games" method="POST" class="space-y-5">
            @csrf

            <!-- Nombre -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Nombre</label>
                <input type="text" name="title"
                       value="{{ old('title') }}"
                       class="mt-1 w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Descripción -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Descripción</label>
                <textarea name="description"
                          class="mt-1 w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- URL -->
            <div>
                <label class="block text-sm font-medium text-gray-700">URL</label>
                <input type="text" name="path"
                       value="{{ old('path') }}"
                       class="mt-1 w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

                @error('path')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Botón -->
            <div class="flex justify-end">
                <button type="submit">
                    Guardar Juego
                </button>
            </div>

        </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
</body>


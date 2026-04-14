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
                    <iframe src="{{ $game->path }}"width="100%" 
    height="500px" frameborder="0" allowfullscreen></iframe>
                </div>
            </div>2
        </div>
    </div>
</x-app-layout>

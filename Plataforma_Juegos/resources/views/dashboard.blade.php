<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            All Games
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @foreach ($games as $game)
                    <div class="bg-gray-100 shadow-md inline-block rounded-2xl p-5 mb-6 w-64">
    
                    <h3 class="text-xl font-bold text-gray-800 mb-2">
                        {{ $game->title }}
                    </h3>

                    <p class="text-gray-600 text-sm mb-4">
                        {{ $game->description ?? 'Sin descripción disponible' }}
                    </p>

                    <a href="{{ route('games.play', $game->id) }}"
                    class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        Jugar  
                    </a>

                </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

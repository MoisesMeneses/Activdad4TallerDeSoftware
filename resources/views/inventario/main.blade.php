<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ __('Ambientes de la Unidad Educativa') }}
        </h2>
    </x-slot>

    <!-- Mostrar una grilla con todos los ambientes, tienen el atributo de nombre y descripcion -->
    <div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 p-6">
            @foreach ($ambientes as $ambiente)
                <div class="bg-white shadow-lg rounded-xl p-6 flex flex-col items-center transition-transform transform hover:scale-105 hover:shadow-2xl border border-gray-200">
                    <div class="w-32 h-16 flex items-center justify-center rounded-xl  bg-blue-100 mb-3">
                        <span class="text-2xl font-bold text-blue-700">{{ $ambiente->codigo }}</span>
                    </div>
                    <h3 class="text-lg font-semibold text-center mb-1">{{ $ambiente->nombre }}</h3>
                    <p class="text-gray-500 text-center mb-3">{{ $ambiente->descripcion }}</p>
                    <a href="{{ route('ambiente.inventario.index', $ambiente->id) }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm font-semibold transition-colors">Ver Inventario</a>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
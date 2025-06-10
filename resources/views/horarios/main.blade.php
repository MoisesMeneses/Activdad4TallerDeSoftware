<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Horarios') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($cursos as $curso)
                    <div class="bg-white shadow rounded-lg p-6 flex flex-col items-center justify-center">
                        <div class="text-2xl font-bold text-gray-800 mb-2">{{ $curso->nombre }}</div>
                        <div class="text-gray-500">Estudiantes: {{ $curso->estudiantes->count() }}</div>
                        <!-- Boton para ver horario -->
                        <a href="{{ route('curso.horario.index', $curso->id) }}" class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700">
                            Ver Horario
                        </a>
                        <!-- Puedes agregar más info o botones aquí -->
                    </div>
                @empty
                    <div class="col-span-full text-center text-gray-500">No hay cursos registrados.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

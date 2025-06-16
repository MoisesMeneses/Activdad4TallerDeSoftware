<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">Listado de Cursos</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-8">
                @forelse($cursos as $curso)
                    <div
                        class="bg-white shadow rounded-lg p-6 flex flex-col items-center border border-gray-200 hover:shadow-lg transition-shadow relative group">
                        <div class="mb-2 text-center">
                            <span class="text-3xl font-extrabold text-blue-700">{{ $curso->grado }}</span>
                            <span class="text-3xl font-extrabold text-blue-500 ml-2">{{ $curso->paralelo }}</span>
                        </div>
                        <div class="w-full mt-4">
                            <div class="flex justify-between py-1">
                                <span class="font-semibold text-gray-600">Estudiantes:</span>
                                <span>{{ $curso->estudiantes_count ?? 0 }}</span>
                            </div>
                            <div class="flex justify-between py-1">
                                <span class="font-semibold text-gray-600">Asignaturas:</span>
                                <span>{{ $curso->asignaturas ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between py-1">
                                <span class="font-semibold text-gray-600">Sin Docente:</span>
                                <span>{{ $curso->asignaturas_sin_docente ?? 'N/A' }}</span>
                            </div>
                        </div>
                        <div
                            class="absolute bottom-4  opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('curso.show', $curso->id) }}"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm font-semibold shadow">Ver
                                Detalles</a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-gray-500">
                        No hay cursos registrados.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

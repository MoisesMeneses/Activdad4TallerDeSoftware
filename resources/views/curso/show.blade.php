<x-app-layout>
    <x-slot name="header">
        <h2>Detalle del Curso</h2>
    </x-slot>

    <div class="py-8">

        <div class=" mx-auto px-4">
            <!-- Mensajes success y error -->
            @if (session('success'))
                <div class="mb-4 text-sm text-gray-50 bg-green-500 font-bold">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 text-sm text-gray-50 bg-red-500 ">
                    {{ session('error') }}
                </div>
            @endif
            <h3 class="text-lg font-semibold mb-4">Asignaturas del Curso</h3>
            <!-- Boton para agregar una nueva asignatura -->
            <div class="mb-4">
                <a href="{{ route('curso.asignatura.create', $curso) }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold">Agregar Asignatura</a>
            </div>
            <ul class="grid md:grid-cols-2 gap-x-4 gap-y-4">
                @forelse($curso->asignaturas as $asignatura)
                    <li class="h-full flex">
                        <a href="{{ route('curso.asignatura.show', $asignatura) }}"
                            class="block bg-white shadow rounded-lg p-4 hover:bg-blue-50 transition-colors w-full">
                            <div class="text-base font-bold text-blue-700">{{ $asignatura->materia->nombre ?? '-' }}
                            </div>
                            <div class="text-sm text-gray-600 mt-1">
                                @if ($asignatura->docente)
                                    {{ $asignatura->docente->nombre_completo }}
                                @else
                                    <span class="text-red-500">Sin docente</span>
                                @endif
                            </div>
                        </a>
                    </li>
                @empty
                    <li class="col-span-full text-center text-gray-500 py-4">No hay asignaturas registradas.</li>
                @endforelse
            </ul>
        </div>
    </div>
</x-app-layout>

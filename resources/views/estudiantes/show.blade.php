<x-app-layout>
    <x-slot name="header">
        <h2 class="">
            {{ __('Estudiantes') }}
        </h2>
    </x-slot>
    <div class="max-w-2xl mx-auto mt-8">
        <h1 class="text-2xl font-bold mb-4">Detalles del Estudiante</h1>
        <div class="bg-white shadow-md rounded-lg p-6">
            <p><strong>CI:</strong> {{ $estudiante->ci }}</p>
            <p><strong>Nombre:</strong> {{ $estudiante->nombres }}</p>
            <p><strong>Apellido Paterno:</strong> {{ $estudiante->apell_paterno }}</p>
            <p><strong>Apellido Materno:</strong> {{ $estudiante->apell_materno }}</p>
            <p><strong>Nombre del Tutor:</strong> {{ $estudiante->nombre_tutor }}</p>
            <p><strong>Teléfono del Tutor:</strong> {{ $estudiante->telefono_tutor }}</p>
        </div>
        <div class="flex justify-start space-x-2 mt-4">
            @can('editar estudiante')
            <a href="{{ route('curso.estudiantes.edit', ['curso' => $curso->id, 'estudiante' => $estudiante->id]) }}" class="bg-gray-200 uppercase border border-gray-400 px-2 py-2">
                Editar
            </a>
            @endcan
            <a href="{{ route('curso.estudiantes.index', $curso->id) }}" class="bg-gray-200 uppercase border border-gray-400 px-2 py-2">
                Volver a la lista
            </a>
            @can('eliminar estudiante')
            <form action="{{ route('curso.estudiantes.destroy', ['curso' => $curso->id, 'estudiante' => $estudiante->id]) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="bg-red-500 text-white uppercase border border-gray-400 px-2 py-2"
                    onclick="return confirm('¿Estás seguro de que deseas eliminar este estudiante?')"
                >
                    Eliminar
                </button>
            </form>
            @endcan
        </div>
    </div>

</x-app-layout>
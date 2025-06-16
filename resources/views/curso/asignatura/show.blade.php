<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">Detalle de la Asignatura</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Información de la Asignatura</h3>
            <div class="mb-4">
                <span class="font-semibold text-gray-700">Materia:</span>
                <span>{{ $asignatura->materia->nombre }}</span>
            </div>
            <div class="mb-4">
                <span class="font-semibold text-gray-700">Curso:</span>
                <span>
                    {{ $asignatura->curso->nombre }}
                </span>
            </div>
            <div class="mb-4 flex items-center gap-4">
                <span class="font-semibold text-gray-700">Docente asignado:</span>
                <span>
                    @if($asignatura->docente)
                        {{ $asignatura->docente->nombre_completo }}
                    @else
                        <span class="text-red-500 font-semibold">Sin docente</span>
                    @endif
                </span>
                @if($asignatura->docente)
                    <a href="{{ route('curso.asignatura.docente', $asignatura) }}" class="ml-4 px-3 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500 font-semibold text-xs">Cambiar docente</a>
                @else
                    <a href="{{ route('curso.asignatura.docente', $asignatura) }}" class="ml-4 px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 font-bold text-xs animate-pulse">Asignar docente</a>
                @endif
            </div>
            <div class="mb-4">
                <span class="font-semibold text-gray-700">Gestión:</span>
                <span>{{ $asignatura->gestion ?? '-' }}</span>
            </div>
            <div class="mb-4">
                <span class="font-semibold text-gray-700">ID de Asignación:</span>
                <span>{{ $asignatura->id }}</span>
            </div>
            <div class="flex gap-3 mt-6">
                <a href="#" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold text-sm">Editar</a>
                <form id="delete-asignatura-form" action="{{ route('curso.asignatura.destroy', $asignatura) }}" method="POST" onsubmit="return confirm('¿Está seguro de eliminar esta asignación? Esta acción no se puede deshacer.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold text-sm">
                        Eliminar
                    </button>
                </form>
                <a href="{{ route('curso.show', $asignatura->curso) }}" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 font-semibold text-sm">Cancelar</a>
            </div>
        </div>
    </div>
</x-app-layout>
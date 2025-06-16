<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">Seleccionar Docente</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Seleccione un docente para la asignatura</h3>
            <form action="{{ route('curso.asignatura.asignar_docente', $asignacionCursoMateria) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-6">
                    <label for="docente_ci" class="block text-sm font-medium text-gray-700 mb-2">Docente</label>
                    <select id="docente_ci" name="docente_ci" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Seleccione un docente</option>
                        @foreach($docentes as $docente)
                            <option value="{{ $docente->ci }}">{{$docente->nombre_completo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold">Asignar Docente</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
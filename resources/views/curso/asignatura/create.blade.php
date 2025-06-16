<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">Asignar Materia a Curso</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Seleccione la materia que desea asignar al curso</h3>
            <form action="{{ route('curso.asignatura.store', $curso->id) }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label for="materia_id" class="block text-sm font-medium text-gray-700 mb-2">Materia</label>
                    <select id="materia_id" name="materia_id" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="">Seleccione una materia</option>
                        @foreach($materias as $materia)
                            <option value="{{ $materia->id }}">{{ $materia->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold">Asignar Materia</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Ingresar Notas</h2>
    </x-slot>

    <div class="max-w-4xl mx-auto mt-8 bg-white shadow-md p-6 rounded">
        <!-- Mostrar la materia seleccionada -->
        <div class="mb-4">
            <label class="font-bold">Materia:</label>
            <input type="text" value="{{ $materia->nombre }}" class="w-full border rounded px-3 py-2" readonly>
        </div>

        <!-- Mostrar el curso seleccionado -->
        <div class="mb-4">
            <label class="font-bold">Curso:</label>
            <input type="text" value="{{ $curso->grado }} - {{ $curso->paralelo }}" class="w-full border rounded px-3 py-2" readonly>
        </div>

        <!-- Formulario de notas -->
        @if(isset($estudiantes) && $estudiantes->isNotEmpty())
            <form action="{{ route('notas.guardar') }}" method="POST">
                @csrf
                <input type="hidden" name="id_materia" value="{{ $materia->id }}">
                <input type="hidden" name="curso_id" value="{{ $curso->id }}">

                <div class="mb-4">
                    <label class="font-bold">Trimestre:</label>
                    <select name="trimestre" required class="w-full border rounded px-3 py-2">
                        <option value="1" {{ old('trimestre') == 1 ? 'selected' : '' }}>1er Trimestre</option>
                        <option value="2" {{ old('trimestre') == 2 ? 'selected' : '' }}>2do Trimestre</option>
                        <option value="3" {{ old('trimestre') == 3 ? 'selected' : '' }}>3er Trimestre</option>
                    </select>
                </div>

                <table class="min-w-full bg-white shadow border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-2 px-4">Estudiante</th>
                            <th class="py-2 px-4">Nota</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($estudiantes as $estudiante)
                            <tr class="border-t">
                                <td class="py-2 px-4">{{ $estudiante->nombres }} {{ $estudiante->apell_paterno }}</td>
                                <td class="py-2 px-4">
                                    <input type="number" name="notas[{{ $estudiante->id }}]" required 
                                           class="w-full border rounded px-3 py-2" min="1" max="100">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 mt-4 rounded">Guardar Notas</button>
            </form>
        @else
            <p class="text-red-500 text-center mt-4">No hay estudiantes disponibles en este curso.</p>
        @endif
    </div>
</x-app-layout>
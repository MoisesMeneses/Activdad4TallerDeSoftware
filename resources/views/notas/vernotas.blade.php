<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Ver Notas</h2>
    </x-slot>

    <div class="max-w-6xl mx-auto mt-8 bg-white shadow-md p-6 rounded">
        <!-- Filtros -->
        <form method="GET" action="{{ route('notas.vernotas') }}">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <!-- Filtrador de curso -->
                <div>
                    <label class="font-bold">Curso:</label>
                    <select name="curso_id" class="w-full border rounded px-3 py-2" onchange="this.form.submit()">
                        <option value="">Seleccione un curso</option>
                        @foreach ($cursos as $curso)
                            <option value="{{ $curso->id }}" {{ request()->curso_id == $curso->id ? 'selected' : '' }}>
                                {{ $curso->grado }} - {{ $curso->paralelo }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filtrador de estudiante (solo se muestra si hay un curso seleccionado) -->
                <div>
                    <label class="font-bold">Estudiante:</label>
                    <select name="id_estudiante" class="w-full border rounded px-3 py-2" onchange="this.form.submit()">
                        <option value="">Seleccione un estudiante</option>
                        @foreach ($estudiantes as $estudiante)
                            <option value="{{ $estudiante->id }}" {{ request()->id_estudiante == $estudiante->id ? 'selected' : '' }}>
                                {{ $estudiante->nombres }} {{ $estudiante->apell_paterno }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </form>

        <!-- Reporte de notas -->
        @if ($notas->isNotEmpty())
            <h3 class="text-xl font-bold mt-4">Notas de {{ $materias->first()->nombre }}</h3>

            <table class="min-w-full bg-white shadow border mt-4">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4">Materia</th>
                        <th class="py-2 px-4">1er Trimestre</th>
                        <th class="py-2 px-4">2do Trimestre</th>
                        <th class="py-2 px-4">3er Trimestre</th>
                        <th class="py-2 px-4">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($materias as $materia)
                        <tr>
                            <td class="py-2 px-4 font-bold">{{ $materia->nombre }}</td>
                            <td class="py-2 px-4">{{ $notas[$materia->id]->where('trimestre', 1)->first()->puntaje ?? '-' }}</td>
                            <td class="py-2 px-4">{{ $notas[$materia->id]->where('trimestre', 2)->first()->puntaje ?? '-' }}</td>
                            <td class="py-2 px-4">{{ $notas[$materia->id]->where('trimestre', 3)->first()->puntaje ?? '-' }}</td>
                            <td class="py-2 px-4 font-bold">{{ $notas[$materia->id]->sum('puntaje') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-app-layout>
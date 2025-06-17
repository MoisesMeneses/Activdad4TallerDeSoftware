<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Ver Notas</h2>
    </x-slot>

    <div class="max-w-6xl mx-auto mt-8 bg-white shadow-md p-6 rounded">

        <!-- Filtros -->
        <form method="GET" action="{{ route('vernotas') }}">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="font-bold">Curso:</label>
                    <select name="curso_id" class="w-full border rounded px-3 py-2" onchange="this.form.submit()">
                        <option value="">Seleccione un curso</option>
                        @foreach ($cursos as $curso)
                        <option value="{{ $curso->id }}" {{ request()->curso_id == $curso->id ? 'selected' : '' }}>
                            {{ $curso->nombre }}
                        </option>
                        @endforeach
                    </select>
                </div>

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

        @if ($materias->isNotEmpty())
            <div class="flex justify-between items-center mt-4">
                <h3 class="text-xl font-bold">
                    Notas de {{ $estudianteSeleccionado->nombres ?? 'Estudiante' }} {{ $estudianteSeleccionado->apell_paterno ?? '' }}
                </h3>

                <a href="{{ route('notas.pdf', ['id_estudiante' => $estudianteSeleccionado->id]) }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    📄 Exportar PDF
                </a>
            </div>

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
                    @foreach ($materias as $asignacion)
                        <tr>
                            <td class="py-2 px-4 font-bold">{{ $asignacion->materia->nombre }}</td>

                            <td class="py-2 px-4">
                                @if (isset($notas[$asignacion->id]))
                                {{ $notas[$asignacion->id]->where('trimestre', 1)->first()?->puntaje ?? '-' }}
                                @else
                                -
                                @endif
                            </td>

                            <td class="py-2 px-4">
                                @if (isset($notas[$asignacion->id]))
                                {{ $notas[$asignacion->id]->where('trimestre', 2)->first()?->puntaje ?? '-' }}
                                @else
                                -
                                @endif
                            </td>

                            <td class="py-2 px-4">
                                @if (isset($notas[$asignacion->id]))
                                {{ $notas[$asignacion->id]->where('trimestre', 3)->first()?->puntaje ?? '-' }}
                                @else
                                -
                                @endif
                            </td>
                            <td class="py-2 px-4 font-bold">
                                @if (isset($notas[$asignacion->id]))
                                                        <?php
                                            $nota1 = $notas[$asignacion->id]->where('trimestre', 1)->first()?->puntaje ?? 0;
                                            $nota2 = $notas[$asignacion->id]->where('trimestre', 2)->first()?->puntaje ?? 0;
                                            $nota3 = $notas[$asignacion->id]->where('trimestre', 3)->first()?->puntaje ?? 0;
                                            $promedio = ($nota1 + $nota2 + $nota3) / 3;
                                    ?>
                                                        {{ round($promedio, 2) }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif (request()->id_estudiante)
        <div class="bg-yellow-200 text-yellow-800 p-4 rounded mt-4">
            Este estudiante aún no tiene notas registradas.
        </div>
        @endif

    </div>
</x-app-layout>
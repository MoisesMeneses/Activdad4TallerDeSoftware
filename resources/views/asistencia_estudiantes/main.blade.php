<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Atrasos Estudiantes</h2>
    </x-slot>

    <div class="max-w-6xl mx-auto mt-6">
        <!-- Selector de curso -->
        <form method="GET" action="{{ route('asistencia_estudiantes.index') }}">
            <label for="curso" class="font-bold">Filtrar por curso:</label>
            <select id="curso" name="curso" onchange="this.form.submit()" class="border rounded px-3 py-2">
                <option value="">Todos</option>
                @foreach ($cursos as $curso)
                    <option value="{{ $curso->id }}" {{ $cursoSeleccionado == $curso->id ? 'selected' : '' }}>
                        {{ $curso->nombre }}
                    </option>
                @endforeach
            </select>
        </form>

        <a href="{{ route('asistencia_estudiantes.create') }}" class="mb-4 inline-block bg-green-700 text-white px-4 py-2 rounded">
            Registrar Atraso
        </a>

        <table class="min-w-full bg-white shadow border">
            <thead class="bg-red-100">
                <tr>
                    <th class="py-2 px-4 text-left">Nombre</th>
                    <th class="py-2 px-4 text-left">Fecha</th>
                    <th class="py-2 px-4 text-left">Hora Ingreso</th>
                    <th class="py-2 px-4 text-left">Uniforme</th>
                    <th class="py-2 px-4 text-left">Motivo</th>
                    <th class="py-2 px-4 text-left">Número de Atrasos</th>
                    <th class="py-2 px-4 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($asistencias as $asistencia)
                    @php
                        $num_atrasos = $asistencia->estudiante->num_atrasos; // Obtener número de atrasos
                    @endphp
                    <tr class="border-t {{ $num_atrasos >= 3 ? 'bg-red-500 text-white' : '' }}">
                        <td class="py-2 px-4">{{ $asistencia->estudiante->nombres }} {{ $asistencia->estudiante->apell_paterno }}</td>
                        <td class="py-2 px-4">{{ $asistencia->fecha }}</td>
                        <td class="py-2 px-4">{{ $asistencia->hora_ingreso }}</td>
                        <td class="py-2 px-4">{{ $asistencia->uniforme ? 'Sí' : 'No' }}</td>
                        <td class="py-2 px-4">{{ $asistencia->motivo ?? '-' }}</td>
                        <td class="py-2 px-4 font-bold">{{ $num_atrasos }}</td>
                        <td class="py-2 px-4">
                            <a href="{{ route('asistencia_estudiantes.edit', $asistencia->id) }}" class="text-yellow-600 hover:underline mr-3">Editar</a>
                            <form action="{{ route('asistencia_estudiantes.destroy', $asistencia->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar este atraso?');">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
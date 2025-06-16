<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Seleccionar Curso y Materia</h2>
    </x-slot>

    <div class="max-w-xl mx-auto mt-8 bg-white shadow-md p-6 rounded">

        @if ($materias->isEmpty() || $cursos->isEmpty())
            <div class="bg-yellow-500 text-white p-3 rounded mb-4">
                {{ session('error') ?? 'Usted no tiene asignaciones registradas.' }}
            </div>
        @else
            <form action="{{ route('notas.ingresar') }}" method="GET">
                @csrf

                <!-- Selección de materia -->
                <div class="mb-4">
                    <label class="font-bold">Materia:</label>
                    <select name="id_materia" required class="w-full border rounded px-3 py-2">
                        @foreach ($materias as $materia)
                            <option value="{{ $materia->id }}">{{ $materia->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Selección de curso -->
                <div class="mb-4">
                    <label class="font-bold">Curso:</label>
                    <select name="curso_id" required class="w-full border rounded px-3 py-2">
                        @foreach ($cursos as $curso)
                            <option value="{{ $curso->id }}">{{ $curso->grado }} - {{ $curso->paralelo }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded">
                    Aceptar
                </button>
            </form>
        @endif

    </div>
</x-app-layout>
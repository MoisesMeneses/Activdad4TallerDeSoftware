<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Registrar Atraso de Estudiante</h2>
    </x-slot>

    <div class="max-w-xl mx-auto mt-8 bg-white shadow-md p-6 rounded">
        <form action="{{ route('asistencia_estudiantes.store') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Selección de estudiante -->
            <div>
                <label class="font-bold">Estudiante:</label>
                <select name="id_estudiante" required class="w-full border rounded px-3 py-2">
                    <option value="">Seleccione un estudiante</option>
                    @foreach ($estudiantes as $estudiante)
                        <option value="{{ $estudiante->id }}">
                            {{ $estudiante->nombres }} {{ $estudiante->apellidos }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Estado de asistencia -->
            <div>
                <label class="font-bold">Estado:</label>
                <select name="estado" required class="w-full border rounded px-3 py-2">
                    <option value="Atraso">Atraso</option>
                    <option value="Falta">Falta</option>
                    <option value="Permiso">Permiso</option>
                </select>
            </div>

            <!-- Uniforme -->
            <div>
                <label class="font-bold">Uniforme:</label>
                <select name="uniforme" required class="w-full border rounded px-3 py-2">
                    <option value="1">Sí</option>
                    <option value="0">No</option>
                </select>
            </div>

            <!-- Motivo (opcional) -->
            <div>
                <label class="font-bold">Motivo:</label>
                <input type="text" name="motivo" class="w-full border rounded px-3 py-2">
            </div>

            <!-- Observación -->
            <div>
                <label class="font-bold">Observación:</label>
                <textarea name="observacion" class="w-full border rounded px-3 py-2"></textarea>
            </div>

            <!-- Botón de guardar -->
            <button class="bg-green-700 text-white px-4 py-2 rounded">Registrar Atraso</button>
        </form>
    </div>
</x-app-layout>
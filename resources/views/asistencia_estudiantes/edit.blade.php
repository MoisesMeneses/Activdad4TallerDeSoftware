<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Editar Atraso de Estudiante</h2>
    </x-slot>

    <div class="max-w-xl mx-auto mt-8 bg-white shadow-md p-6 rounded">
        <form action="{{ route('asistencia_estudiantes.update', $asistencia) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Estudiante -->
            <div>
                <label class="font-bold">Estudiante:</label>
                <input type="text" value="{{ $asistencia->estudiante->nombres }} {{ $asistencia->estudiante->apellidos }}" disabled class="w-full border rounded px-3 py-2 bg-gray-100">
            </div>

            <!-- Estado de asistencia -->
            <div>
                <label class="font-bold">Estado:</label>
                <select name="estado" class="w-full border rounded px-3 py-2">
                    <option value="Atraso" {{ $asistencia->estado == 'Atraso' ? 'selected' : '' }}>Atraso</option>
                    <option value="Falta" {{ $asistencia->estado == 'Falta' ? 'selected' : '' }}>Falta</option>
                    <option value="Permiso" {{ $asistencia->estado == 'Permiso' ? 'selected' : '' }}>Permiso</option>
                </select>
            </div>

            <!-- Uniforme -->
            <div>
                <label class="font-bold">Uniforme:</label>
                <select name="uniforme" class="w-full border rounded px-3 py-2">
                    <option value="1" {{ $asistencia->uniforme ? 'selected' : '' }}>Sí</option>
                    <option value="0" {{ !$asistencia->uniforme ? 'selected' : '' }}>No</option>
                </select>
            </div>

            <!-- Motivo (opcional) -->
            <div>
                <label class="font-bold">Motivo:</label>
                <select name="motivo" class="w-full border rounded px-3 py-2">
                    <option value="">Seleccione un motivo (Opcional)</option>
                    <option value="Tráfico">Tráfico</option>
                    <option value="Enfermedad">Enfermedad</option>
                    <option value="Problemas familiares">Problemas familiares</option>
                    <option value="Cita médica">Cita médica</option>
                    <option value="Clima">Clima</option>
                    <option value="Otros">Otros</option>
                </select>
            </div>

            <!-- Observación -->
            <div>
                <label class="font-bold">Observación:</label>
                <textarea name="observacion" class="w-full border rounded px-3 py-2">{{ old('observacion', $asistencia->observacion) }}</textarea>
            </div>

            <!-- Botones -->
            <div class="flex space-x-3">
                <button class="bg-blue-700 text-white px-4 py-2 rounded">Actualizar</button>
                <a href="{{ route('asistencia_estudiantes.index') }}" class="bg-gray-300 px-4 py-2 rounded">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>
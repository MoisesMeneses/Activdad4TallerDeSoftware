<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Estudiantes') }}
        </h2>
    </x-slot>
    <form action="">
        <div>
            <label for="ci">CI</label>
            <input type="text" id="ci" name="ci">
        </div>
        <div>
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>
        <div>
            <label for="apellido">Apellido</label>
            <input type="text" id="apellido" name="apellido" required>
        </div>
        <div>
            <label for="curso">Curso</label>
            <select id="curso" name="curso" required>
                <option value="">Seleccione un curso</option>
                @foreach ($cursos as $curso)
                    <option value="{{ $curso->id }}">{{ $curso->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="nombre_tutor">Nombre del Tutor</label>
            <input type="text" id="nombre_tutor" name="nombre_tutor" required>
        </div>
        <div>
            <label for="telefono_tutor">Teléfono del Tutor</label>
            <input type="text" id="telefono_tutor" name="telefono_tutor" required>
        </div>
        <div class="flex justify-start space-x-2 mt-4">
            <button type="submit" class="bg-gray-200 uppercase border border-gray-400 px-2 py-2">
                Guardar
            </button>
            <a href="{{ route('estudiantes.index') }}" class="bg-gray-200 uppercase border border-gray-400 px-2 py-2">
                Cancelar
            </a>
        </div>
    </form>

</x-app-layout>
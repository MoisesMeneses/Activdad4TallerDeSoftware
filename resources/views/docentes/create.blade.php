<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crear Docente') }}
        </h2>
    </x-slot>

    <form action="{{ route('docentes.store') }}" method="POST" class="max-w-2xl mx-auto mt-8">
        @csrf

        <div>
            <label for="ci">CI</label>
            <input type="text" id="ci" name="ci" value="{{ old('ci') }}" required>
            @error('ci')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nombres">Nombre</label>
            <input type="text" id="nombres" name="nombres" required value="{{ old('nombres') }}">
            @error('nombres')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="apell_paterno">Apellido Paterno</label>
            <input type="text" id="apell_paterno" name="apell_paterno" value="{{ old('apell_paterno') }}">
            @error('apell_paterno')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="apell_materno">Apellido Materno</label>
            <input type="text" id="apell_materno" name="apell_materno" value="{{ old('apell_materno') }}">
            @error('apell_materno')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="carga_horaria">Carga Horaria</label>
            <input type="number" id="carga_horaria" name="carga_horaria" value="{{ old('carga_horaria') }}">
            @error('carga_horaria')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="horarios_libres">Horarios Libres</label>
            <input type="text" id="horarios_libres" name="horarios_libres" value="{{ old('horarios_libres') }}">
            @error('horarios_libres')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-start space-x-2 mt-4">
            <button type="submit" class="bg-gray-200 uppercase border border-gray-400 px-2 py-2">
                Guardar
            </button>
            <a href="{{ route('docentes.index') }}" class="bg-gray-200 uppercase border border-gray-400 px-2 py-2">
                Cancelar
            </a>
        </div>
    </form>

</x-app-layout>


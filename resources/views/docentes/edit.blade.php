<x-app-layout>
    <x-slot name="header">
        <h2 class="">
            {{ __('Editar Docente') }}
        </h2>
    </x-slot>

    <form action="{{ route('docentes.update', ['ci' => $docente->ci]) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="ci">CI</label>
            <input type="text" id="ci" name="ci" value="{{ old('ci', $docente->ci) }}" readonly>
        </div>

        <div>
            <label for="nombres">Nombre</label>
            <input type="text" id="nombres" name="nombres" value="{{ old('nombres', $docente->nombres) }}">
            @error('nombres')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="apell_paterno">Apellido Paterno</label>
            <input type="text" id="apell_paterno" name="apell_paterno" value="{{ old('apell_paterno', $docente->apell_paterno) }}">
            @error('apell_paterno')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="apell_materno">Apellido Materno</label>
            <input type="text" id="apell_materno" name="apell_materno" value="{{ old('apell_materno', $docente->apell_materno) }}">
            @error('apell_materno')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="carga_horaria">Carga Horaria</label>
            <input type="number" id="carga_horaria" name="carga_horaria" value="{{ old('carga_horaria', $docente->carga_horaria) }}">
            @error('carga_horaria')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="horarios_libres">Horarios Libres</label>
            <input type="text" id="horarios_libres" name="horarios_libres" value="{{ old('horarios_libres', $docente->horarios_libres) }}">
            @error('horarios_libres')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="rol_id">Rol</label>
            <select id="rol_id" name="rol_id" class="w-full border rounded px-2 py-1">
                @foreach($roles as $rol)
                    <option value="{{ $rol->id }}" {{ old('rol_id', $docente->rol_id ?? 8) == $rol->id ? 'selected' : '' }}>
                        {{ ucfirst($rol->name) }}
                    </option>
                @endforeach
            </select>
            @error('rol_id')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-start space-x-2 mt-4">
            <button type="submit" class="bg-blue-600 text-white uppercase border border-blue-700 px-4 py-2 rounded hover:bg-blue-700 transition">
                Guardar cambios
            </button>
            <a href="{{ route('docentes.index') }}" class="bg-gray-300 uppercase border border-gray-400 px-4 py-2 rounded hover:bg-gray-400 transition">
                Cancelar
            </a>
        </div>
    </form>
</x-app-layout>


<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Estudiantes') }}
        </h2>
    </x-slot>
    <form action="{{ route('curso.estudiantes.update', ['curso' => $curso->id, 'estudiante' => $estudiante->id]) }}" method="POST" class="max-w-2xl mx-auto mt-8">
        @csrf
        @method('PUT')
        <div>

            <label for="ci">CI</label>
            <input type="text" id="ci" name="ci" value="{{ old('ci', $estudiante->ci) }}">
            @error('ci')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                
            @enderror
        </div>
        <div>
            <label for="nombres">Nombre</label>
            <input type="text" id="nombres" name="nombres" required value="{{ old('nombres', $estudiante->nombres) }}">
            @error('nombres')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="apell_paterno">Apellido Paterno</label>
            <input type="text" id="apell_paterno" name="apell_paterno" value="{{ old('apell_paterno', $estudiante->apell_paterno) }}">
            @error('apell_paterno')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="apell_materno">Apellido Materno</label>
            <input type="text" id="apell_materno" name="apell_materno" value="{{ old('apell_materno', $estudiante->apell_materno) }}">
            @error('apell_materno')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nombre_tutor">Nombre del Tutor</label>
            <input type="text" id="nombre_tutor" name="nombre_tutor"  value="{{ old('nombre_tutor', $estudiante->nombre_tutor) }}">
            @error('nombre_tutor')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="telefono_tutor">Teléfono del Tutor</label>
            <input type="text" id="telefono_tutor" name="telefono_tutor"  value="{{ old('telefono_tutor', $estudiante->telefono_tutor) }}">
            @error('telefono_tutor')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex justify-start space-x-2 mt-4">
            <button type="submit" class="bg-gray-200 uppercase border border-gray-400 px-2 py-2">
                Actualizar
            </button>
            <a href="{{ route('curso.estudiantes.index', $curso->id) }}" class="bg-gray-200 uppercase border border-gray-400 px-2 py-2">
                Cancelar
            </a>
        </div>
    </form>

</x-app-layout>
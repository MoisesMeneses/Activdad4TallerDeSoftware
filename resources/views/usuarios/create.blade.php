<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Crear Usuario</h2>
    </x-slot>

    <form action="{{ route('usuarios.store') }}" method="POST" class="max-w-lg mx-auto mt-8 space-y-4">
        @csrf

        <div>
            <label for="personal_ci">Personal</label>
            <select name="personal_ci" class="w-full border rounded px-3 py-2">
                <option value="">Seleccione personal</option>
                @foreach ($docentes as $docente)
                    <option value="{{ $docente->ci }}" {{ old('personal_ci') == $docente->ci ? 'selected' : '' }}>
                        {{ $docente->nombres }} {{ $docente->apell_paterno }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="email">Correo</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label for="password">Contraseña</label>
            <input type="password" name="password" required class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label for="password_confirmation">Confirmar Contraseña</label>
            <input type="password" name="password_confirmation" required class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label for="rol">Rol</label>
            <select name="rol" class="w-full border rounded px-3 py-2">
                @foreach ($roles as $rol)
                    <option value="{{ $rol->id }}" {{ old('rol') == $rol->name ? 'selected' : '' }}>{{ $rol->nombre }}</option>
                @endforeach
            </select>
        </div>
        <button class="bg-green-700 text-white px-4 py-2 rounded">Guardar</button>
    </form>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Editar Usuario</h2>
    </x-slot>

    <div class="max-w-lg mx-auto mt-8 bg-white shadow-md p-6 rounded">
        <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Selección de Docente -->
            <div>
                <label for="personal_ci" class="font-bold">Docente</label>
                <select name="personal_ci" class="w-full border rounded px-3 py-2">
                    @foreach ($personal as $docente)
                        <option value="{{ $docente->ci }}" {{ $usuario->personal_ci == $docente->ci ? 'selected' : '' }}>
                            {{ $docente->nombres }} {{ $docente->apell_paterno }}
                        </option>
                    @endforeach
                </select>
                @error('personal_ci')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Correo Electrónico -->
            <div>
                <label for="email" class="font-bold">Correo</label>
                <input type="email" name="email" value="{{ old('email', $usuario->email) }}" required class="w-full border rounded px-3 py-2">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nueva Contraseña -->
            <div>
                <label for="password" class="font-bold">Nueva Contraseña (opcional)</label>
                <input type="password" name="password" class="w-full border rounded px-3 py-2">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirmar Nueva Contraseña -->
            <div>
                <label for="password_confirmation" class="font-bold">Confirmar Contraseña</label>
                <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2">
                @error('password_confirmation')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
             <!-- Rol del Usuario -->
            <div>
                <label for="rol" class="font-bold">Rol</label>
                <select name="rol" class="w-full border rounded px-3 py-2">
                    @foreach ($roles as $rol)
                        <option value="{{ $rol->id }}" {{ $usuario->rol == $rol->name ? 'selected' : '' }}>{{ $rol->nombre }}</option>
                    @endforeach
                </select>
                @error('rol')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>


            <!-- Botones -->
            <div class="flex space-x-3">
                <button class="bg-blue-700 text-white px-4 py-2 rounded">Actualizar</button>
                <a href="{{ route('usuarios.index') }}" class="bg-gray-300 px-4 py-2 rounded">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>
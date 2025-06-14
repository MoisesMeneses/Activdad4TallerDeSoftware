<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Usuarios</h2>
    </x-slot>

    <div class="max-w-6xl mx-auto mt-6">
        <a href="{{ route('usuarios.create') }}" class="mb-4 inline-block bg-green-700 text-white px-4 py-2 rounded">
            <i class="fas fa-user-plus mr-2"></i> Añadir Usuario
        </a>

        @if(session('success'))
            <div class="text-green-600 mb-2">{{ session('success') }}</div>
        @endif

        <table class="min-w-full bg-white shadow border">
            <thead class="bg-blue-100">
                <tr>
                    <th class="py-2 px-4 text-left">CI</th>
                    <th class="py-2 px-4 text-left">Nombre</th>
                    <th class="py-2 px-4 text-left">Email</th>
                    <th class="py-2 px-4 text-left">Rol</th>
                    <th class="py-2 px-4 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($usuarios as $usuario)
                    <tr class="border-t">
                        <td class="py-2 px-4">{{ $usuario->personal_ci }}</td>
                        <td class="py-2 px-4">{{ $usuario->personal->nombres ?? '-' }} {{ $usuario->personal->apell_paterno ?? '' }}</td>
                        <td class="py-2 px-4">{{ $usuario->email }}</td>
                        <td class="py-2 px-4">{{ $usuario->rol_nombre }}</td>
                        <td class="py-2 px-4">
                            <a href="{{ route('usuarios.edit', $usuario->id) }}" class="text-yellow-600 hover:underline mr-3">Editar</a>
                            <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar este usuario?');">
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
<x-app-layout>
    <x-slot name="header">
        <h2 class="">
            {{ __('Docentes') }}
        </h2>
    </x-slot>

    <div class="py-1">
        <div class="max-w-7xl mx-auto ">
            <main>
                @if ($docentes->isEmpty())
                <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4">
                    <p>No hay docentes registrados.</p>
                </div>
                @else
                <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
                    <a href="{{ route('docentes.create') }}"
                        class="inline-flex items-center px-4 py-2 bg-green-800 text-white font-semibold rounded-md">
                        ➕ Añadir Personal
                    </a>
                    <a href="{{ route('personal.pdf.docentes') }}"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                        📄 Descargar PDF Personal
                    </a>
                    <form action="{{ route('asistencias.docentes.pdf') }}" method="GET" class="ml-auto flex items-end gap-3">
                        <div>
                            <label class="block text-sm mb-1">Desde:</label>
                            <input type="date" name="desde" class="border px-2 py-1 rounded" required>
                        </div>
                        <div>
                            <label class="block text-sm mb-1">Hasta:</label>
                            <input type="date" name="hasta" class="border px-2 py-1 rounded" required>
                        </div>
                        <button type="submit"
                            class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded h-[38px]">
                            📄 Descargar Asistencias
                        </button>
                    </form>
                </div>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CI</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paterno</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Materno</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cargo</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($docentes as $docente)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $docente->ci }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $docente->nombres }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $docente->apell_paterno }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $docente->apell_materno }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $docente->rol->nombre }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex space-x-2">
                                    <a href="{{ route('docentes.asistencias', $docente->ci) }}" class="text-blue-600 hover:underline mr-3">Ver asistencia</a>
                                    <a href="{{ route('docentes.edit', $docente->ci) }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                                    <form action="{{ route('docentes.destroy', $docente->ci) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este docente?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </main>
        </div>
    </div>
</x-app-layout>
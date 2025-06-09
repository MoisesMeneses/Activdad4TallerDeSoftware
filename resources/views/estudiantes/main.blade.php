<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Estudiantes') }}
        </h2>
    </x-slot>

    <div class="py-1">
        <div class="max-w-7xl mx-auto ">
            <section>
                @include('estudiantes.partials.search-form')
            </section>
            <!-- Boton para crear un nuevo estudiante -->
            
            <main>
                <!-- Comprobar si la variable $estudiantes está definida -->
                @if ($estudiantes == null || $estudiantes->isEmpty())
                    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4">
                        <p>Seleccione un curso para ver los estudiantes.</p>
                    </div>
                @else
                <div class="flex justify-start mb-4">
                <a href="{{ route('curso.estudiantes.create', $curso->id) }}" class="inline-flex items-center px-4 py-2 bg-green-800 text-white font-semibold rounded-md">
                    Añadir Estudiante al Curso
                </a>

                <!-- Mostar mensajes de insertar, actualizar o eliminar -->
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <strong class="font-bold">{{ session('success') }}</strong>
                    </div>
                @endif
            </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nombre
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Paterno
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Materno
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($estudiantes as $estudiante)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $estudiante->nombres }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $estudiante->apell_paterno }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $estudiante->apell_materno }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex space-x-2">
                                        <a 
                                            href="{{ route('curso.estudiantes.show', ['curso' => $curso->id, 'estudiante' => $estudiante->id]) }}"
                                            class="text-blue-600 hover:text-blue-900">Ver</a>
                                        <a href="{{ route('curso.estudiantes.edit', ['curso' => $curso->id, 'estudiante' => $estudiante->id]) }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                                        <form action="{{ route('curso.estudiantes.destroy', ['curso' => $curso->id, 'estudiante' => $estudiante->id]) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este estudiante?');">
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

<x-app-layout>
    <x-slot name="header">
        <h2 class="">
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
                    <div class="flex justify-between items-center mb-4">

                        @can('crear estudiante')
                        <a href="{{ route('curso.estudiantes.create', $curso->id) }}"
                            class="inline-flex items-center px-4 py-2 bg-green-800 text-white font-semibold rounded-md">
                            Añadir Estudiante al Curso
                        </a>
                        @endcan

                        <a href="{{ route('reporte.estudiantes.pdf') }}"
                            class="bg-red-700 text-white px-4 py-2 rounded hover:bg-green-800 mb-4 inline-block">
                            📄 Descargar PDF
                        </a>

                        <!-- Mostar mensajes de insertar, actualizar o eliminar -->
                        @if (session('success'))
                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                                role="alert">
                                <strong class="font-bold">{{ session('success') }}</strong>
                            </div>
                        @endif
                    </div>
                    <div
                        class="bg-gray-50 rounded-t px-4 py-2 font-semibold text-gray-600 flex flex-col sm:flex-row gap-2 border-b">
                        <div class="sm:w-1/3">Nombre</div>
                        <div class="sm:w-1/3">Apellido Paterno</div>
                        <div class="sm:w-1/3">Apellido Materno</div>
                    </div>
                    <ul class="divide-y divide-gray-200 bg-white rounded-b shadow">
                        @foreach ($estudiantes as $estudiante)
                            <li>
                                <a href="{{ route('curso.estudiantes.show', ['curso' => $curso->id, 'estudiante' => $estudiante->id]) }}"
                                    class="flex items-center px-4 py-4 hover:bg-gray-100 transition-colors cursor-pointer">
                                    <div class="flex flex-col sm:flex-row flex-1 gap-2">
                                        <div class="sm:w-1/3"><span
                                                class="font-semibold text-gray-800">{{ $estudiante->nombres }}</span>
                                        </div>
                                        <div class="sm:w-1/3"><span
                                                class="text-gray-700">{{ $estudiante->apell_paterno }}</span></div>
                                        <div class="sm:w-1/3"><span
                                                class="text-gray-700">{{ $estudiante->apell_materno }}</span></div>
                                    </div>
                                    <span class="text-blue-600 hover:underline ml-2">Ver</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </main>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <!-- Lista de estudiantes -->
    <x-slot name="header">
        <h2 class="">
            {{ __('Curso: ' . $curso->nombre) }}
        </h2>
    </x-slot>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CI</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre Completo</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ap. Paterno</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ap. Materno</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($estudiantes as $estudiante)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $estudiante->ci ?? '' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $estudiante->nombres }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $estudiante->apell_paterno ?? '' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $estudiante->apell_paterno ?? '' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('notas.estudiante', [$estudiante->id]) }}" class="text-blue-600 hover:text-blue-900">Ver notas</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-gray-500 py-4">No hay estudiantes registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
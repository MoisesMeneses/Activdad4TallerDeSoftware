<x-app-layout>
    <x-slot name="header">
        <h2 class="">
            {{ __('Notas del Estudiante: ' . $estudiante->nombres . ' ' . $estudiante->apell_paterno . ' ' . $estudiante->apell_materno) }}
        </h2>
    </x-slot>
<table class="min-w-full border text-center">
    <thead>
        <tr>
            <th class="border px-2 py-1">Nombre Asignatura</th>
            <th class="border px-2 py-1">Trimestre 1</th>
            <th class="border px-2 py-1">Trimestre 2</th>
            <th class="border px-2 py-1">Trimestre 3</th>
            <th class="border px-2 py-1">Total Asignatura</th>
        </tr>
    </thead>
    <tbody>
       @forelse ($notas as $nota)
        <tr>
            <td class="border px-2 py-1">{{ $nota->materia_nombre }}</td>
            @forelse ($nota->notas as $trimestre)
                <td class="border px-2 py-1">{{ $trimestre->puntaje }}</td>
            @empty
                <td class="border px-2 py-1">-</td>
            @endforelse
                
        </tr>
           
       @empty
           
       @endforelse
    </tbody>
</table>
</x-app-layout>
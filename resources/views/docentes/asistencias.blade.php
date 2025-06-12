<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Asistencias de {{ $personal->nombres }} {{ $personal->apell_paterno }}
        </h2>
    </x-slot>

    <div class="max-w-6xl mx-auto mt-6">
        <table class="min-w-full bg-white shadow border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-2 px-4">Fecha</th>
                    <th class="py-2 px-4">Hora Ingreso</th>
                    <th class="py-2 px-4">Hora Salida</th>
                    <th class="py-2 px-4">Minutos de Atraso</th>
                    <th class="py-2 px-4">Abandono</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($asistencias as $asistencia)
                    <tr class="border-t">
                        <td class="py-2 px-4">{{ $asistencia->fecha }}</td>
                        <td class="py-2 px-4">{{ $asistencia->hora_ingreso }}</td>
                        <td class="py-2 px-4">{{ $asistencia->hora_salida ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $asistencia->minutos_atraso }}</td>
                        <td class="py-2 px-4">{{ $asistencia->abandono ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Horarios de :curso', ['curso' => $curso->nombre]) }}
        </h2>
    </x-slot>

    <div class="py-6">
        @php
            $dias = [
                1 => 'Lunes',
                2 => 'Martes',
                3 => 'Miércoles',
                4 => 'Jueves',
                5 => 'Viernes',
                6 => 'Sábado',
                7 => 'Domingo',
            ];
            // Agrupar por día de semana
            $horariosPorDia = [];
            foreach ($asignaturas as $asignatura) {
                foreach ($asignatura->horarios as $horario) {
                    $horariosPorDia[$horario->dia_semana][] = [
                        'asignatura' => $asignatura->materia_nombre ?? $asignatura->nombre,
                        'hora_inicio' => $horario->hora_inicio,
                        'hora_fin' => $horario->hora_fin,
                    ];
                }
            }
        @endphp

        <div class="overflow-x-auto">
            <div class="grid grid-cols-7 gap-4">
                @foreach ($dias as $num => $nombre)
                    <div class="bg-gray-100 rounded shadow p-2 min-h-[120px]">
                        <div class="font-bold text-center mb-2">{{ $nombre }}</div>
                        @if (!empty($horariosPorDia[$num]))
                            @foreach ($horariosPorDia[$num] as $item)
                                <div class="mb-2 p-2 bg-white rounded shadow text-sm text-center">
                                    <div class="font-semibold">{{ $item['asignatura'] }}</div>
                                    <div class="text-gray-600">{{ $item['hora_inicio'] }} - {{ $item['hora_fin'] }}</div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-gray-400 text-xs text-center">Sin clases</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Asistencias de Docentes</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2, h4 { text-align: center; margin: 0; }
        .subtitulo { margin-top: 4px; text-align: center; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f0f0f0; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h2>Reporte de Asistencias de Personal Docente</h2>
    <p class="subtitulo">Desde {{ \Carbon\Carbon::parse($desde)->format('d/m/Y') }} hasta {{ \Carbon\Carbon::parse($hasta)->format('d/m/Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>CI</th>
                <th>Nombre</th>
                <th>Hora Ingreso</th>
                <th>Hora Salida</th>
                <th>Min. Atraso</th>
                <th>Abandono</th>
            </tr>
        </thead>
        <tbody>
            @forelse($asistencias as $asistencia)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($asistencia->fecha)->format('d/m/Y') }}</td>
                    <td>{{ $asistencia->personal->ci }}</td>
                    <td>{{ $asistencia->personal->nombres }} {{ $asistencia->personal->apell_paterno }} {{ $asistencia->personal->apell_materno }}</td>
                    <td>{{ $asistencia->hora_ingreso ?? '-' }}</td>
                    <td>{{ $asistencia->hora_salida ?? '-' }}</td>
                    <td class="text-center">{{ $asistencia->minutos_atraso ?? '0' }}</td>
                    <td class="text-center">{{ $asistencia->abandono ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No se encontraron registros en este rango de fechas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
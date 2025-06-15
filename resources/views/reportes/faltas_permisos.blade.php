<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Faltas y Permisos</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: left; }
        th { background-color: #f3f3f3; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Reporte de Faltas y Permisos</h2>
    <p>Fecha de generación: {{ $fecha }}</p>

    <table>
        <thead>
            <tr>
                <th>Estudiante</th>
                <th>Curso</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Motivo</th>
                <th>Observación</th>
            </tr>
        </thead>
        <tbody>
            @foreach($asistencias as $a)
            <tr>
                <td>{{ $a->estudiante->nombres }} {{ $a->estudiante->apell_paterno }}</td>
                <td>{{ $a->estudiante->curso->nombre ?? '—' }}</td>
                <td>{{ $a->fecha }}</td>
                <td>{{ $a->estado }}</td>
                <td>{{ $a->motivo ?? '—' }}</td>
                <td>{{ $a->observacion ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
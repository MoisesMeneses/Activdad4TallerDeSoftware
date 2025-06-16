<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Estudiantes</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 4px; }
        th { background-color: #f3f3f3; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Reporte General de Estudiantes</h2>
    <p>Fecha de generación: {{ $fecha }}</p>

    <table>
        <thead>
            <tr>
                <th>CI</th>
                <th>Nombre Completo</th>
                <th>Curso</th>
                <th>Nombre del Tutor</th>
                <th>Teléfono</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estudiantes as $e)
            <tr>
                <td>{{ $e->ci }}</td>
                <td>{{ $e->nombres }} {{ $e->apell_paterno }} {{ $e->apell_materno }}</td>
                <td>{{ $e->curso->nombre ?? '—' }}</td>
                <td>{{ $e->nombre_tutor }}</td>
                <td>{{ $e->telefono_tutor }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
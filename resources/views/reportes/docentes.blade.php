<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Listado de Personal</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
        }
    </style>
</head>

<body>
    <h3 style="text-align: center;">NOMINA DEL PERSONAL DOCENTE Y ADMINISTRATIVO 31 DE OCTUBRE C NIVEL SECUNDARIO</h3>

    <table>
        <tbody>
            <tr>
                <th style="background-color: #f0f0f0;">CI</th>
                <th style="background-color: #f0f0f0;">Nombres</th>
                <th style="background-color: #f0f0f0;">Apellido Paterno</th>
                <th style="background-color: #f0f0f0;">Apellido Materno</th>
                <th style="background-color: #f0f0f0;">Cargo</th>
            </tr>
            @foreach($docentes as $docente)
            @if(strtolower($docente->rol->nombre ?? '') !== 'administrador')
            <tr>
                <td>{{ $docente->ci }}</td>
                <td>{{ $docente->nombres }}</td>
                <td>{{ $docente->apell_paterno }}</td>
                <td>{{ $docente->apell_materno }}</td>
                <td>{{ $docente->rol->nombre ?? '-' }}</td>
            </tr>
            @endif
            @endforeach
        </tbody>
    </table>
</body>

</html>
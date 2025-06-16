<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Libreta de Notas - {{ $estudiante->nombres }} {{ $estudiante->apell_paterno }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .titulo {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .info {
            margin-bottom: 20px;
        }
        .info p {
            margin: 2px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: center;
        }
        th {
            background-color: #f0f0f0;
        }
        .total {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="titulo">LIBRETA DE NOTAS</div>

    <div class="info">
        <p><strong>Estudiante:</strong> {{ $estudiante->nombres }} {{ $estudiante->apell_paterno }} {{ $estudiante->apell_materno }}</p>
        <p><strong>Curso:</strong> {{ $estudiante->curso->nombre ?? '-' }}</p>
        <p><strong>Fecha:</strong> {{ now()->format('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Materia</th>
                <th>1er Trimestre</th>
                <th>2do Trimestre</th>
                <th>3er Trimestre</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($materias as $asignacion)
                <tr>
                    <td>{{ $asignacion->materia->nombre }}</td>

                    <td>
                        @if (isset($notas[$asignacion->id]))
                            {{ $notas[$asignacion->id]->where('trimestre', 1)->first()?->puntaje ?? '-' }}
                        @else
                            -
                        @endif
                    </td>

                    <td>
                        @if (isset($notas[$asignacion->id]))
                            {{ $notas[$asignacion->id]->where('trimestre', 2)->first()?->puntaje ?? '-' }}
                        @else
                            -
                        @endif
                    </td>

                    <td>
                        @if (isset($notas[$asignacion->id]))
                            {{ $notas[$asignacion->id]->where('trimestre', 3)->first()?->puntaje ?? '-' }}
                        @else
                            -
                        @endif
                    </td>

                    <td class="total">
                        @if (isset($notas[$asignacion->id]))
                            {{ $notas[$asignacion->id]->sum('puntaje') }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
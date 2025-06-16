<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Inventario</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 20px; }
        .titulo { text-align: center; font-size: 18px; font-weight: bold; margin-bottom: 4px; }
        .ambiente-info { text-align: center; font-size: 13px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <div class="titulo">REPORTE DE INVENTARIO</div>
    <div class="ambiente-info">
        <strong>Código:</strong> {{ $ambiente->codigo }} &nbsp;&nbsp;
        <strong>Nombre:</strong> {{ $ambiente->nombre }}
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NOMBRE</th>
                <th>PROVEEDOR</th>
                <th>DESCRIPCIÓN</th>
                <th>CANTIDAD</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nombre }}</td>
                    <td>{{ $item->proveedor }}</td>
                    <td>{{ $item->descripcion }}</td>
                    <td>{{ $item->cantidad }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
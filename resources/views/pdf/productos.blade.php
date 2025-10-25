<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Listado de Productos</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 25px;
            font-size: 12px;
            color: #333;
        }

        h1 {
            text-align: center;
            margin-bottom: 5px;
            color: #2c3e50;
        }

        .header {
            text-align: right;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .total {
            text-align: right;
            font-weight: bold;
            color: #444;
            font-size: 14px;
            margin-top: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) td {
            background-color: #fafafa;
        }
    </style>
</head>

<body>
    <div class="header">
        Fecha de generación: {{ now()->format('d/m/Y H:i') }}
    </div>

    <h1>Listado de Productos</h1>

    <div class="total">
        Total de productos registrados: {{ $total }}
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio ($)</th>
                <th>Creado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $producto)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $producto->nombre }}</td>
                <td>{{ $producto->descripcion }}</td>
                <td>{{ number_format($producto->precio, 2) }}</td>
                <td>{{ $producto->created_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;">No hay productos registrados.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte PDF</title>

    <style>
        body { font-family: Arial, sans-serif; }
        h2 { text-align: center; margin-bottom: 20px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        th, td {
            border: 1px solid #555;
            padding: 8px;
        }
        th {
            background: #2b6f3e;
            color: white;
        }
    </style>
</head>
<body>

<h2>Reporte del Comedor Público</h2>

<h3>Beneficiarios</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>DNI</th>
        <th>Dirección</th>
    </tr>
    @foreach ($beneficiarios as $b)
    <tr>
        <td>{{ $b->id }}</td>
        <td>{{ $b->nombre }}</td>
        <td>{{ $b->dni }}</td>
        <td>{{ $b->direccion }}</td>
    </tr>
    @endforeach
</table>

<h3>Donaciones</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Fecha</th>
    </tr>
    @foreach ($donaciones as $d)
    <tr>
        <td>{{ $d->id }}</td>
        <td>{{ $d->producto }}</td>
        <td>{{ $d->cantidad }}</td>
        <td>{{ $d->fecha }}</td>
    </tr>
    @endforeach
</table>

</body>
</html>
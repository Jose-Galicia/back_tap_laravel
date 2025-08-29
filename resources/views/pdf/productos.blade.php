<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Productos</title>
    <style>
        /* Estilos básicos para la tabla y el texto del PDF */
        body { 
            font-family: sans-serif; 
            margin: 40px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px;
        }
        th, td { 
            border: 1px solid #000; 
            padding: 8px; 
            text-align: left; 
        }
        th { 
            background-color: #f2f2f2; 
        }
        h1 { 
            text-align: center;
            color: #333;
        }
    </style>
</head>
<body>
    <h1>Reporte de Productos</h1>
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Marca</th>
                <th>Precio</th>
                <th>Fecha de Creación</th>
            </tr>
        </thead>
        <tbody>
            {{-- Blade loop para iterar sobre cada producto --}}
            @foreach($productos as $producto)
            <tr>
                <td>{{ $producto->codigo }}</td>
                <td>{{ $producto->nombre }}</td>
                <td>{{ $producto->marca }}</td>
                <td>{{ $producto->precio }}</td>
                <td>{{ $producto->fecha_creacion }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

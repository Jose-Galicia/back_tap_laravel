<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Perfiles</title>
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
        /* Estilo para los permisos, si son una lista */
        ul {
            padding-left: 20px;
            margin: 0;
        }
    </style>
</head>
<body>
    <h1>Reporte de Perfiles</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Permisos</th>
                <th>Fecha de Creación</th>
                <th>Fecha de Actualización</th>
            </tr>
        </thead>
        <tbody>
            {{-- Blade loop para iterar sobre cada perfil --}}
            @foreach($profiles as $profile)
            <tr>
                <td>{{ $profile->_id }}</td>
                <td>{{ $profile->name }}</td>
                <td>
                    {{-- Verifica si los permisos son un array antes de iterar --}}
                    @if(is_array($profile->permissions))
                        <ul>
                        @foreach($profile->permissions as $permission)
                            <li>{{ $permission }}</li>
                        @endforeach
                        </ul>
                    @else
                        {{-- Muestra el valor crudo si no es un array --}}
                        {{ $profile->permissions }}
                    @endif
                </td>
                <td>{{ $profile->created_at }}</td>
                <td>{{ $profile->updated_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

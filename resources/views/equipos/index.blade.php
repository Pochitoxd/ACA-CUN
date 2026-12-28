<!DOCTYPE html>
<html>
<head>
    <title>Inventario de Equipos</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>

<div class="container mt-4">

    <h1>Inventario de Equipos</h1>

    <a href="{{ route('equipos.create') }}" class="btn btn-success mb-3">
    Nuevo Equipo
</a>

    <table class="table table-bordered table-striped">

        <thead>
            <tr>
                <th>ID</th>
                <th>Serial</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Usuario</th>
                <th>Área</th>
                <th>Hostname</th>
                <th>IP</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>

        @forelse($equipos as $equipo)

            <tr>
                <td>{{ $equipo->id }}</td>
                <td>{{ $equipo->serial }}</td>
                <td>{{ $equipo->marca }}</td>
                <td>{{ $equipo->modelo }}</td>
                <td>{{ $equipo->usuario }}</td>
                <td>{{ $equipo->area }}</td>
                <td>{{ $equipo->hostname }}</td>
                <td>{{ $equipo->ip }}</td>
                <td>{{ $equipo->estado }}</td>
            </tr>

        @empty

            <tr>
                <td colspan="9">No hay equipos registrados</td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

</body>
</html>
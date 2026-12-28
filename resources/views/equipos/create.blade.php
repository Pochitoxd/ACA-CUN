<!DOCTYPE html>
<html>
<head>
    <title>Registrar Equipo</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>

<div class="container mt-4">

    <h2>Registrar Equipo</h2>

    <form action="{{ route('equipos.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Serial</label>
            <input type="text" name="serial" class="form-control">
        </div>

        <div class="mb-3">
            <label>Marca</label>
            <input type="text" name="marca" class="form-control">
        </div>

        <div class="mb-3">
            <label>Modelo</label>
            <input type="text" name="modelo" class="form-control">
        </div>

        <div class="mb-3">
            <label>Usuario</label>
            <input type="text" name="usuario" class="form-control">
        </div>

        <div class="mb-3">
            <label>Área</label>
            <input type="text" name="area" class="form-control">
        </div>

        <div class="mb-3">
            <label>Hostname</label>
            <input type="text" name="hostname" class="form-control">
        </div>

        <div class="mb-3">
            <label>IP</label>
            <input type="text" name="ip" class="form-control">
        </div>

        <div class="mb-3">
            <label>Estado</label>
            <select name="estado" class="form-control">
                <option value="Activo">Activo</option>
                <option value="Mantenimiento">Mantenimiento</option>
                <option value="Bodega">Bodega</option>
                <option value="Baja">Baja</option>
            </select>
        </div>

        <button class="btn btn-primary">
            Guardar Equipo
        </button>

    </form>

</div>

</body>
</html>
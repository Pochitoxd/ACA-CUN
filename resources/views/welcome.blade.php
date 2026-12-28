<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>ACA-CUN</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">ACA-CUN</a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="{{ route('equipos.index') }}">Equipos</a>
            <a class="nav-link" href="#">Servidores</a>
            <a class="nav-link" href="#">Tickets</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h1 class="text-primary">ACA-CUN</h1>
    <h3>Sistema de Gestión TI</h3>

    <div class="col-md-4">
        <div class="card shadow border-0">
             <div class="card-body">
                  <h5 class="card-title">💻 Equipos</h5>
                  <h2 class="text-primary">25</h2>
                  <p class="text-muted">Equipos registrados</p>
             </div>
         </div> 
     </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5>🖥️ Servidores</h5>
                    <p>0 registrados</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5>🎫 Tickets</h5>
                    <p>0 abiertos</p>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
<?php include 'includes/header.php'; ?>

<div class="row text-center mt-5">
    <div class="col-md-12">
        <h1>Bienvenido a mi Sistema de Control</h1>
        <p class="lead">Selecciona una categoria para gestionar los registros</p>
    </div>
    <div class="col-md-6 mt-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3>Equipos de Laboratorio</h3>
                <p>Inventario de hardware y estado operativo.</p>
                <a href="equipos/index.php" class="btn btn-primary">Ir a Equipos</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 mt-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3>Eventos Academicos</h3>
                <p>Agenda, modalidades y gestion de cupos</p>
                <a href="eventos/index.php" class="btn btn-success">Ir a Eventos</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
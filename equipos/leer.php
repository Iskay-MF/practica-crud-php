<?php 
require_once '../config/db.php'; 
include '../includes/header.php'; 

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM equipos_laboratorio WHERE id = $id";
$resultado = $conn->query($sql);
$equipo = $resultado->fetch_assoc();

if (!$equipo) {
    echo "<div class='alert alert-danger'>Equipo no encontrado.</div>";
    include '../includes/footer.php';
    exit();
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white text-center py-3">
                <h4 class="mb-0">Ficha Tecnica del Equipo</h4>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <h2 class="display-6"><?php echo $equipo['nombre_equipo']; ?></h2>
                    <span class="badge rounded-pill <?php echo ($equipo['estado_operativo'] == 1) ? 'bg-success' : 'bg-warning text-dark'; ?>">
                        <?php echo ($equipo['estado_operativo'] == 1) ? 'ACTIVO' : 'EN REPARACIÓN'; ?>
                    </span>
                </div>

                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>Numero de Serie:</strong> 
                        <span><?php echo $equipo['numero_serie']; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>Categoria:</strong> 
                        <span><?php echo $equipo['tipo']; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>Fecha de Adquisicion:</strong> 
                        <span><?php echo date('d/m/Y', strtotime($equipo['fecha_adquisicion'])); ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>ID:</strong> 
                        <span>#<?php echo $equipo['id']; ?></span>
                    </li>
                </ul>

                <div class="mt-4 d-grid gap-2">
                    <a href="editar.php?id=<?php echo $equipo['id']; ?>" class="btn btn-primary">Editar Informacion</a>
                    <a href="index.php" class="btn btn-outline-secondary">Regresar al Inventario</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
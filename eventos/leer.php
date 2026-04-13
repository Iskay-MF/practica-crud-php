<?php 
require_once '../config/db.php'; 
include '../includes/header.php'; 

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM eventos_academicos WHERE id = $id";
$resultado = $conn->query($sql);
$evento = $resultado->fetch_assoc();
if (!$evento) {
    echo "<div class='alert alert-danger'>Evento no encontrado.</div>";
    include '../includes/footer.php';
    exit();
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Agenda</a></li>
                <li class="breadcrumb-item active">Detalles del Evento</li>
            </ol>
        </nav>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Información del Evento</h4>
                <span class="badge bg-light text-dark"><?php echo $evento['modalidad']; ?></span>
            </div>
            <div class="card-body p-4">
                <h2 class="text-primary mb-3"><?php echo $evento['titulo_evento']; ?></h2>
                
                <div class="row mb-4">
                    <div class="col-sm-6">
                        <h5><i class="bi bi-calendar-event"></i> Fecha y Hora</h5>
                        <p class="text-muted">
                            <?php echo date('d/m/Y - H:i', strtotime($evento['fecha_evento'])); ?> hs
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <h5><i class="bi bi-people"></i> Cupo Disponible</h5>
                        <p class="text-muted"><?php echo $evento['cupo_maximo']; ?> personas</p>
                    </div>
                </div>

                <hr>

                <h5>Descripcion del Evento</h5>
                <p class="card-text border p-3 bg-light rounded" style="white-space: pre-line;">
                    <?php echo !empty($evento['descripcion']) ? $evento['descripcion'] : 'Sin descripción disponible.'; ?>
                </p>

                <div class="mt-4 d-flex gap-2">
                    <a href="editar.php?id=<?php echo $evento['id']; ?>" class="btn btn-warning">Editar Datos</a>
                    <a href="index.php" class="btn btn-outline-secondary">Volver a la Lista</a>
                </div>
            </div>
            <div class="card-footer text-muted text-end">
                ID de Registro: #<?php echo $evento['id']; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
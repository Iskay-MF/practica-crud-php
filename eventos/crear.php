<?php 
require_once '../config/db.php'; 
include '../includes/header.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo    = $_POST['titulo_evento'];
    $desc      = $_POST['descripcion'];
    $fecha     = $_POST['fecha_evento'];
    $modalidad = $_POST['modalidad'];
    $cupo      = intval($_POST['cupo_maximo']);

    $sql = "INSERT INTO eventos_academicos (titulo_evento, descripcion, fecha_evento, modalidad, cupo_maximo) 
            VALUES ('$titulo', '$desc', '$fecha', '$modalidad', $cupo)";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Evento programado con exito</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Crear Nuevo Evento Académico</h4>
            </div>
            <div class="card-body">
                <form action="crear.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Titulo del Evento</label>
                        <input type="text" name="titulo_evento" class="form-control" placeholder="Ej: Seminario de Ciberseguridad" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripcion</label>
                        <textarea name="descripcion" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha y Hora</label>
                            <input type="datetime-local" name="fecha_evento" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Cupo Maximo</label>
                            <input type="number" name="cupo_maximo" class="form-control" min="1" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Modalidad</label>
                        <select name="modalidad" class="form-select" required>
                            <option value="Presencial">Presencial</option>
                            <option value="Virtual">Virtual</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success">Publicar Evento</button>
                        <a href="index.php" class="btn btn-light">Volver a la Agenda</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
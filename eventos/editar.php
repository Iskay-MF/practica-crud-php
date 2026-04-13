<?php 
require_once '../config/db.php'; 
include '../includes/header.php'; 

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $resultado = $conn->query("SELECT * FROM eventos_academicos WHERE id = $id");
    $evento = $resultado->fetch_assoc();

    if (!$evento) {
        header("Location: index.php");
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id        = intval($_POST['id']);
    $titulo    = $_POST['titulo_evento'];
    $desc      = $_POST['descripcion'];
    $fecha     = $_POST['fecha_evento'];
    $modalidad = $_POST['modalidad'];
    $cupo      = intval($_POST['cupo_maximo']);

    $sql = "UPDATE eventos_academicos SET 
            titulo_evento = '$titulo', 
            descripcion = '$desc', 
            fecha_evento = '$fecha', 
            modalidad = '$modalidad', 
            cupo_maximo = $cupo 
            WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Evento actualizado con exito</div>";
        $resultado = $conn->query("SELECT * FROM eventos_academicos WHERE id = $id");
        $evento = $resultado->fetch_assoc();
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">Editar Evento: <?php echo $evento['titulo_evento']; ?></h4>
            </div>
            <div class="card-body">
                <form action="editar.php?id=<?php echo $id; ?>" method="POST">
                    <input type="hidden" name="id" value="<?php echo $evento['id']; ?>">

                    <div class="mb-3">
                        <label class="form-label">Titulo del Evento</label>
                        <input type="text" name="titulo_evento" class="form-control" 
                               value="<?php echo $evento['titulo_evento']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripcion</label>
                        <textarea name="descripcion" class="form-control" rows="3"><?php echo $evento['descripcion']; ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha y Hora</label>
                            <input type="datetime-local" name="fecha_evento" class="form-control" 
                                   value="<?php echo date('Y-m-d\TH:i', strtotime($evento['fecha_evento'])); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Cupo Maximo</label>
                            <input type="number" name="cupo_maximo" class="form-control" 
                                   value="<?php echo $evento['cupo_maximo']; ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Modalidad</label>
                        <select name="modalidad" class="form-select" required>
                            <option value="Presencial" <?php echo ($evento['modalidad'] == 'Presencial') ? 'selected' : ''; ?>>Presencial</option>
                            <option value="Virtual" <?php echo ($evento['modalidad'] == 'Virtual') ? 'selected' : ''; ?>>Virtual</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Actualizar Cambios</button>
                        <a href="index.php" class="btn btn-light">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
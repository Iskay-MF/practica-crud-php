<?php 
require_once '../config/db.php'; 
include '../includes/header.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n_serie = $_POST['numero_serie'];
    $nombre  = $_POST['nombre_equipo'];
    $tipo    = $_POST['tipo'];
    $fecha   = $_POST['fecha_adquisicion'];
    $estado  = isset($_POST['estado_operativo']) ? 1 : 0;

    // Preparar la consulta SQL
    $sql = "INSERT INTO equipos_laboratorio (numero_serie, nombre_equipo, tipo, fecha_adquisicion, estado_operativo) 
            VALUES ('$n_serie', '$nombre', '$tipo', '$fecha', '$estado')";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Equipo registrado exitosamente</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Registrar Nuevo Equipo</h4>
            </div>
            <div class="card-body">
                <form action="crear.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Numero de Serie</label>
                        <input type="text" name="numero_serie" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre del Equipo</label>
                        <input type="text" name="nombre_equipo" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipo de Equipo</label>
                        <select name="tipo" class="form-select" required>
                            <option value="">Seleccione una opcion...</option>
                            <option value="Computadora">Computadora</option>
                            <option value="Proyector">Proyector</option>
                            <option value="Servidor">Servidor</option>
                            <option value="Redes">Redes</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Fecha de Adquisicion</label>
                        <input type="date" name="fecha_adquisicion" class="form-control" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success">Guardar Equipo</button>
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
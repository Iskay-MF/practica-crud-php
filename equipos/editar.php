<?php 
require_once '../config/db.php'; 
include '../includes/header.php'; 

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $resultado = $conn->query("SELECT * FROM equipos_laboratorio WHERE id = $id");
    $equipo = $resultado->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id      = intval($_POST['id']);
    $n_serie = $_POST['numero_serie'];
    $nombre  = $_POST['nombre_equipo'];
    $tipo    = $_POST['tipo'];
    $fecha   = $_POST['fecha_adquisicion'];
    $estado  = isset($_POST['estado_operativo']) ? 1 : 0;

    $sql = "UPDATE equipos_laboratorio SET 
            numero_serie = '$n_serie', 
            nombre_equipo = '$nombre', 
            tipo = '$tipo', 
            fecha_adquisicion = '$fecha', 
            estado_operativo = $estado 
            WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Equipo actualizado</div>";
        $resultado = $conn->query("SELECT * FROM equipos_laboratorio WHERE id = $id");
        $equipo = $resultado->fetch_assoc();
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Editar Equipo: <?php echo $equipo['numero_serie']; ?></h4>
            </div>
            <div class="card-body">
                <form action="editar.php?id=<?php echo $id; ?>" method="POST">
                    <input type="hidden" name="id" value="<?php echo $equipo['id']; ?>">

                    <div class="mb-3">
                        <label class="form-label">Número de Serie</label>
                        <input type="text" name="numero_serie" class="form-control" 
                               value="<?php echo $equipo['numero_serie']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre del Equipo</label>
                        <input type="text" name="nombre_equipo" class="form-control" 
                               value="<?php echo $equipo['nombre_equipo']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select" required>
                            <?php 
                            $opciones = ['Computadora', 'Proyector', 'Servidor', 'Redes'];
                            foreach($opciones as $opcion):
                                $selected = ($equipo['tipo'] == $opcion) ? 'selected' : '';
                                echo "<option value='$opcion' $selected>$opcion</option>";
                            endforeach;
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Fecha de Adquisición</label>
                        <input type="date" name="fecha_adquisicion" class="form-control" 
                               value="<?php echo $equipo['fecha_adquisicion']; ?>" required>
                    </div>

                    <div class="mb-4 form-check form-switch">
                        <input type="checkbox" name="estado_operativo" class="form-check-input" id="swEstado" 
                               <?php echo ($equipo['estado_operativo'] == 1) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="swEstado">Equipo Operativo / Activo</label>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                        <a href="index.php" class="btn btn-light">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
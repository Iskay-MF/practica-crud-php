<?php 
require_once '../config/db.php'; 
include '../includes/header.php'; 

$sql = "SELECT * FROM equipos_laboratorio ORDER BY id DESC";
$resultado = $conn->query($sql);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Inventario de Equipos</h2>
    <a href="crear.php" class="btn btn-primary">Registrar Nuevo Equipo</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nº Serie</th>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Adquisición</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($resultado->num_rows > 0): ?>
                    <?php while($row = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><strong><?php echo $row['numero_serie']; ?></strong></td>
                            <td><?php echo $row['nombre_equipo']; ?></td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    <?php echo $row['tipo']; ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($row['fecha_adquisicion'])); ?></td>
                            <td>
                                <?php if ($row['estado_operativo'] == 1): ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">En Reparación</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="leer.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary">Ver</a>
                                    <a href="editar.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                    <a href="eliminar.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger">Eliminar</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">No hay equipos registrados actualmente.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
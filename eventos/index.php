<?php 
require_once '../config/db.php'; 
include '../includes/header.php'; 

$sql = "SELECT * FROM eventos_academicos ORDER BY fecha_evento ASC";
$resultado = $conn->query($sql);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-calendar3"></i> Agenda de Eventos</h2>
    <a href="crear.php" class="btn btn-success">Programar Nuevo Evento</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Titulo</th>
                    <th>Fecha y Hora</th>
                    <th>Modalidad</th>
                    <th>Cupo</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($resultado->num_rows > 0): ?>
                    <?php while($row = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo $row['titulo_evento']; ?></strong></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($row['fecha_evento'])); ?></td>
                            <td>
                                <?php 
                                    $clase = ($row['modalidad'] == 'Presencial') ? 'bg-primary' : 
                                            (($row['modalidad'] == 'Virtual') ? 'bg-info text-dark' : 'bg-secondary');
                                ?>
                                <span class="badge <?php echo $clase; ?>">
                                    <?php echo $row['modalidad']; ?>
                                </span>
                            </td>
                            <td><?php echo $row['cupo_maximo']; ?></td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="leer.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-dark">Detalles</a>
                                    <a href="editar.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                    <a href="eliminar.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('¿Eliminar evento: <?php echo $row['titulo_evento']; ?>?')">
                                       Borrar
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">No hay eventos programados</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
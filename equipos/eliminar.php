<?php
require_once '../config/db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "DELETE FROM equipos_laboratorio WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?mensaje=eliminado");
    } else {
        echo "Error al eliminar el registro: " . $conn->error;
    }
} else {
    header("Location: index.php");
}

$conn->close();
?>
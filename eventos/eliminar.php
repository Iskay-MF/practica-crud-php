<?php
require_once '../config/db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM eventos_academicos WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?status=deleted");
    } else {
        echo "Error al intentar eliminar: " . $conn->error;
    }
} else {
    header("Location: index.php");
}

$conn->close();
?>
<?php
session_start();
if (!isset($_SESSION['admin_id'])) { exit("Acceso denegado"); }
include 'conexion.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Ejecutar eliminación
    $sql = "DELETE FROM mensajes WHERE id = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php?status=deleted");
    } else {
        echo "Error al eliminar: " . mysqli_error($conn);
    }
}
?>
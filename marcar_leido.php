<?php
session_start();
if (!isset($_SESSION['admin_id'])) { exit("Acceso denegado"); }
include 'conexion.php';

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    // Actualizamos el estado a 1 (Leído)
    $sql = "UPDATE mensajes SET leido = 1 WHERE id = '$id'";
    mysqli_query($conn, $sql);
    echo "success";
}
?>
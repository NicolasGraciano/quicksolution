<?php
include 'conexion.php';
$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT ruta_imagen FROM fotos_servicios WHERE id = $id");
$f = mysqli_fetch_assoc($res);
unlink($f['ruta_imagen']); // Borra el archivo de la carpeta
mysqli_query($conn, "DELETE FROM fotos_servicios WHERE id = $id");
header("Location: galeria.php");
?>
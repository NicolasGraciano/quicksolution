<?php
include 'conexion.php';

$nombre = $_POST['name'];
$email  = $_POST['email'];
$tel    = $_POST['phone'];
$msg    = $_POST['message'];

$sql = "INSERT INTO mensajes (nombre, email, telefono, mensaje) VALUES ('$nombre', '$email', '$tel', '$msg')";

if (mysqli_query($conn, $sql)) {
    // Redirige de vuelta con un mensaje de éxito
    header("Location: index.html?enviado=1");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
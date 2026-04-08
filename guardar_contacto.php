<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Capturamos los datos del formulario
    $nombre    = mysqli_real_escape_string($conn, $_POST['name']);
    $telefono  = mysqli_real_escape_string($conn, $_POST['phone']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $mensaje   = mysqli_real_escape_string($conn, $_POST['message']);
    
    // CAPTURAMOS EL SERVICIO (El name del select era service_type)
    $servicio  = mysqli_real_escape_string($conn, $_POST['service']);

    // Insertamos en la base de datos (asegúrate que los nombres coincidan con tu tabla)
    $sql = "INSERT INTO mensajes (nombre, email, telefono, servicio, mensaje, fecha) 
            VALUES ('$nombre', '$email', '$telefono', '$servicio', '$mensaje', NOW())";

    if (mysqli_query($conn, $sql)) {
        // Redirigimos con éxito (puedes usar el SweetAlert aquí también)
        header("Location: index.html?envio=success");
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    // Si el campo robot_check no está vacío, es un bot
if (!empty($_POST['robot_check'])) {
    exit("Spam detectado.");
}
}
?>
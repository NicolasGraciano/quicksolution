<?php
include 'conexion.php';

// Crear carpeta si no existe
$dir = "uploads/";
if (!file_exists($dir)) {
    mkdir($dir, 0777, true);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["foto"])) {
    $nombre = time() . "_" . basename($_FILES["foto"]["name"]);
    $ruta_final = $dir . $nombre;
    $cat = mysqli_real_escape_string($conn, $_POST['categoria']);

    if (move_uploaded_file($_FILES["foto"]["tmp_name"], $ruta_final)) {
        $sql = "INSERT INTO fotos_servicios (ruta_imagen, categoria) VALUES ('$ruta_final', '$cat')";
        mysqli_query($conn, $sql);
        header("Location: galeria.php");
    } else {
        header("Location: admin.php?error=upload_failed");
    }
}
?>
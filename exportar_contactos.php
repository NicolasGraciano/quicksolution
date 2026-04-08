<?php
session_start();
if (!isset($_SESSION['admin_id'])) { exit(); }
include 'conexion.php';

// Nombre del archivo con la fecha actual
$filename = "contactos_quick_solution_" . date('Y-m-d') . ".csv";

// Cabeceras para forzar la descarga
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

// Crear el puntero de archivo para la salida
$output = fopen('php://output', 'w');

// Cabeceras de las columnas en el CSV
fputcsv($output, array('ID', 'Nombre', 'Email', 'Telefono', 'Servicio', 'Mensaje', 'Fecha'));

// Obtener los datos
$query = "SELECT id, nombre, email, telefono, servicio, mensaje, fecha FROM mensajes ORDER BY fecha DESC";
$rows = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($rows)) {
    fputcsv($output, $row);
}

fclose($output);
exit();
?>
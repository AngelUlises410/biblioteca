<?php
include "../db/db.php";

// Verificar que se haya enviado el parámetro correcto
if (!isset($_GET['prestamo_id'])) {
    die("Error: No se recibió el ID del préstamo.");
}

$prestamo_id = intval($_GET['prestamo_id']);

// Ejecutar la eliminación
$query = "DELETE FROM prestamos WHERE prestamo_id = $prestamo_id";
$resultado = mysqli_query($conexion, $query);

// Comprobar resultado
if ($resultado) {
    header("Location: tabla_prestamos.php");
    exit;
} else {
    die("Error al eliminar el préstamo: " . mysqli_error($conexion));
}
?>

<?php
include "../db/db.php";
$reserva= $_GET['id'];
$peticion = "DELETE FROM reservas WHERE id = ".$reserva."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla_reservas.php");
?>

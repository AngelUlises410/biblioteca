<?php
include "../db/db.php";
$peticion = "UPDATE prestamos SET prestamo_id = '".$_POST['prestamo_id']."', usuario_id = '".$_POST['usuario_id']."',
libro_id = '".$_POST['libro_id']."', fecha_prestamo = '".$_POST['fecha_prestamo']."', fecha_devolucion = '".$_POST['fecha_devolucion']."',
estado = '".$_POST['estado']."' WHERE prestamo_id = ".$_POST['prestamo_id']."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla_prestamos.php?mensaje=5");

?>
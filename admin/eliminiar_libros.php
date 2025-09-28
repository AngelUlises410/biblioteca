<?php
include "../db/db.php";
$libro= $_GET['id'];
$peticion = "DELETE FROM libros WHERE id = ".$libro."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla_libros.php");
?>

<?php
include "../db/db.php";
$autor= $_GET['id'];
$peticion = "DELETE FROM autores WHERE id = ".$autor."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla_autores.php");
?>

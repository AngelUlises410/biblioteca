<?php
include "../db/db.php";
$categoria= $_GET['id'];
$peticion = "DELETE FROM categorias WHERE id = ".$categoria."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla_categorias.php");
?>

<?php
include "../db/db.php";
$usuario= $_GET['id'];
$peticion = "DELETE FROM usuarios WHERE id = ".$usuario."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla_usuarios.php");
?>

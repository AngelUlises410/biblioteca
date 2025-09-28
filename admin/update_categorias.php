<?php
include "../db/db.php";
$peticion = "UPDATE categorias SET libro_id = '".$_POST['libro_id']."', nombre = '".$_POST['nombre']."',
descripcion = '".$_POST['descripcion']."' WHERE categoria_id = ".$_POST['categoria_id']."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla_categorias.php?mensaje=5");

?>
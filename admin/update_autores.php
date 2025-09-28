<?php
include "../db/db.php";
$peticion = "UPDATE autores SET nombre = '".$_POST['nombre']."', biografia = '".$_POST['biografia']."',
fecha_nacimiento = '".$_POST['fecha_nacimiento']."', nacionalidad = '".$_POST['nacionalidad']."'
WHERE autor_id = ".$_POST['autor_id']."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla_autores.php?mensaje=5");

?>
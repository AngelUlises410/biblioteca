<?php
include "../db/db.php";
$peticion = "UPDATE usuarios SET nombre_completo = '".$_POST['nombre_completo']."', email = '".$_POST['email']."',
carrera = '".$_POST['carrera']."', semestre = '".$_POST['semestre']."', turno = '".$_POST['turno']."', direccion = '".$_POST['direccion']."', telefono = '".$_POST['telefono']."',
fecha_registro = '".$_POST['fecha_registro']."' WHERE usuario_id = ".$_POST['usuario_id']."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla_usuarios.php?mensaje=5");

?>
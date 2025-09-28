<?php
include "../db/db.php";
$peticion = "UPDATE reservas SET usuario_id = '".$_POST['usuario_id']."', libro_id = '".$_POST['libro_id']."',
num_paginas = '".$_POST['num_paginas']."', editorial = '".$_POST['editorial']."', fecha_reserva = '".$_POST['fecha_reserva']."',
fecha_limite = '".$_POST['fecha_limite']."' WHERE reserva_id = ".$_POST['reserva_id']."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla_reservas.php?mensaje=5");

?>
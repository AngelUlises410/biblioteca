<?php
include "../db/db.php";
$peticion = "UPDATE libros SET titulo = '".$_POST['titulo']."', autor_id = '".$_POST['autor_id']."',
año_publicacion = '".$_POST['año_publicacion']."', genero = '".$_POST['genero']."', idioma = '".$_POST['idioma']."',
cantidad = '".$_POST['cantidad']."', descripcion = '".$_POST['descripcion']."' WHERE libro_id = ".$_POST['libro_id']."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla_libros.php?mensaje=5");

?>
<?php 

$servidor ="localhost";
$usuario = "ulises";  //Usuario de la base de datos.
$password= "1234";   //Contraseña del usuario de la base de datos.
$nombredb= "biblioteca";    //nombre de la base de datos en phpmyadmin

$conexion = mysqli_connect($servidor,$usuario,$password,$nombredb);
?>

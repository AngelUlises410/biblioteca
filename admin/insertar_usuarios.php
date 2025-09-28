<?php
// Incluir archivo de conexión a la base de datos
include '../db/db.php'; // Asegúrate de que la ruta sea correcta

// Verificar si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Obtener los datos del formulario
    $nombre_completo = mysqli_real_escape_string($conexion, $_POST['nombre_completo']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $carrera = mysqli_real_escape_string($conexion, $_POST['carrera']);
    $semestre = mysqli_real_escape_string($conexion, $_POST['semestre']);
    $turno = mysqli_real_escape_string($conexion, $_POST['turno']);
    $direccion = mysqli_real_escape_string($conexion, $_POST['direccion']);
    $telefono = mysqli_real_escape_string($conexion, $_POST['telefono']);
    $fecha_registro = mysqli_real_escape_string($conexion, $_POST['fecha_registro']);

    // Crear la consulta SQL para insertar los datos
    $sql = "INSERT INTO usuarios (nombre_completo, email, carrera, semestre, turno, direccion, telefono, fecha_registro) 
            VALUES ('$nombre_completo', '$email', '$carrera', '$semestre', '$turno', '$direccion', '$telefono', '$fecha_registro')";

    // Ejecutar la consulta
    if (mysqli_query($conexion, $sql)) {
        // Si la inserción es exitosa, redirigir al usuario a la página principal o mostrar un mensaje de éxito
        header("Location: menu.php");  // Redirige a una página de éxito (puedes personalizarla)
        exit();
    } else {
        // Si ocurre un error, mostrar el mensaje de error
        echo "Error: " . $sql . "<br>" . mysqli_error($conexion);
    }
}

// Cerrar la conexión a la base de datos
mysqli_close($conexion);
?>
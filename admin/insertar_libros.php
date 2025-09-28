<?php
// Incluir el archivo de conexión a la base de datos
include "../db/db.php";

// Verificar si el formulario fue enviado (método POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Recoger los datos del formulario
    $titulo = mysqli_real_escape_string($conexion, $_POST['titulo']);
    $autor_id = mysqli_real_escape_string($conexion, $_POST['autor_id']);
    $año_publicacion = mysqli_real_escape_string($conexion, $_POST['año_publicacion']);
    $genero = mysqli_real_escape_string($conexion, $_POST['genero']);
    $idioma = mysqli_real_escape_string($conexion, $_POST['idioma']);
    $cantidad = mysqli_real_escape_string($conexion, $_POST['cantidad']);
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);

    // Validar que los campos no estén vacíos
    if (empty($titulo) || empty($autor_id) || empty($año_publicacion) || empty($genero) || empty($idioma) || empty($cantidad) || empty($descripcion)) {
        echo "Todos los campos son obligatorios.";
        exit();
    }

    // Preparar la consulta SQL para insertar los datos en la base de datos
    $query = "INSERT INTO libros (titulo, autor_id, año_publicacion, genero, idioma, cantidad, descripcion) 
              VALUES ('$titulo', '$autor_id', '$año_publicacion', '$genero', '$idioma', '$cantidad', '$descripcion')";

    // Ejecutar la consulta
    if (mysqli_query($conexion, $query)) {
        // Si la inserción es exitosa, redirigir al usuario a una página de éxito o mostrar un mensaje
        echo "Libro agregado exitosamente.";
        header("Location: menu.php"); // Redirigir a la página de la tabla de libros
        exit();
    } else {
        // Si hubo un error al insertar, mostrar un mensaje de error
        echo "Error al agregar el libro: " . mysqli_error($conexion);
    }
}
?>

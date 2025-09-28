<?php
include "../db/db.php"; // Incluye tu conexión a la base de datos

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar y recibir datos del formulario
    $libro_id = isset($_POST['libro_id']) ? intval($_POST['libro_id']) : null;
    $nombre = isset($_POST['nombre']) ? mysqli_real_escape_string($conexion, trim($_POST['nombre'])) : null;
    $descripcion = isset($_POST['descripcion']) ? mysqli_real_escape_string($conexion, trim($_POST['descripcion'])) : null;

    // Validar que los campos no estén vacíos
    if (!$libro_id || !$nombre || !$descripcion) {
        echo "Error: Todos los campos son obligatorios.";
        header("Refresh: 3; url=menu.php"); // Redirige al formulario después de 3 segundos
        exit();
    }

    // Insertar datos en la tabla de categorías
    $query = "INSERT INTO categorias (libro_id, nombre, descripcion) VALUES ($libro_id, '$nombre', '$descripcion')";
    $result = mysqli_query($conexion, $query);

    if ($result) {
        echo "Categoría insertada correctamente.";
        header("Location: menu.php?success=1"); // Redirige inmediatamente al formulario con un indicador de éxito
        exit();
    } else {
        echo "Error al insertar la categoría: " . mysqli_error($conexion);
        header("Refresh: 3; url=menu.php"); // Redirige al formulario después de 3 segundos
        exit();
    }
}
?>

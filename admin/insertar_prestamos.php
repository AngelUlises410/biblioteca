<?php
// Incluir la conexión a la base de datos
include "../db/db.php";

// Comprobar si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recibir los datos del formulario
    $usuario_id = isset($_POST['usuario_id']) ? intval($_POST['usuario_id']) : null;
    $libro_id = isset($_POST['libro_id']) ? intval($_POST['libro_id']) : null;
    $fecha_prestamo = isset($_POST['fecha_prestamo']) ? mysqli_real_escape_string($conexion, $_POST['fecha_prestamo']) : null;
    $fecha_devolucion = isset($_POST['fecha_devolucion']) ? mysqli_real_escape_string($conexion, $_POST['fecha_devolucion']) : null;
    $estado = isset($_POST['estado']) ? mysqli_real_escape_string($conexion, $_POST['estado']) : null;

    // Validar que los campos no estén vacíos
    if (!$usuario_id || !$libro_id || !$fecha_prestamo || !$fecha_devolucion || !$estado) {
        // Redirigir a la página del formulario con un mensaje de error
        header("Location: formulario_prestamos.php?error=Todos los campos son obligatorios");
        exit();
    }

    // Insertar los datos en la tabla de prestamos
    $query = "INSERT INTO prestamos (usuario_id, libro_id, fecha_prestamo, fecha_devolucion, estado) 
              VALUES ($usuario_id, $libro_id, '$fecha_prestamo', '$fecha_devolucion', '$estado')";
    
    // Ejecutar la consulta
    $result = mysqli_query($conexion, $query);

    // Verificar si la inserción fue exitosa
    if ($result) {
        // Redirigir a una página de éxito
        header("Location: tabla_prestamos.php?success=Prestamo insertado correctamente");
        exit();
    } else {
        // Redirigir a la página del formulario con un mensaje de error
        header("Location: menu.php?error=" . urlencode("Error al insertar el préstamo: " . mysqli_error($conexion)));
        exit();
    }
} else {
    // Redirigir a la página del formulario si se accede directamente
    header("Location: menu.php");
    exit();
}
?>

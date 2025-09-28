<?php
include "../db/db.php"; // Incluye tu conexión a la base de datos

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar y recibir datos del formulario
    $usuario_id = isset($_POST['usuario_id']) ? intval($_POST['usuario_id']) : null;
    $libro_id = isset($_POST['libro_id']) ? intval($_POST['libro_id']) : null;
    $num_paginas = isset($_POST['num_paginas']) ? mysqli_real_escape_string($conexion, trim($_POST['num_paginas'])) : null;
    $editorial = isset($_POST['editorial']) ? mysqli_real_escape_string($conexion, trim($_POST['editorial'])) : null;
    $fecha_reserva = isset($_POST['fecha_reserva']) ? mysqli_real_escape_string($conexion, trim($_POST['fecha_reserva'])) : null;
    $fecha_limite = isset($_POST['fecha_limite']) ? mysqli_real_escape_string($conexion, trim($_POST['fecha_limite'])) : null;

    // Validar que los campos no estén vacíos
    if (!$usuario_id || !$libro_id || !$num_paginas || !$editorial || !$fecha_reserva || !$fecha_limite) {
        echo "Error: Todos los campos son obligatorios.";
        header("Refresh: 3; url=reserva_inicio.php"); // Redirige al formulario después de 3 segundos
        exit();
    }

    // Insertar datos en la tabla de reservas
    $query = "INSERT INTO reservas (usuario_id, libro_id, num_paginas, editorial, fecha_reserva, fecha_limite) 
              VALUES ($usuario_id, $libro_id, '$num_paginas', '$editorial', '$fecha_reserva', '$fecha_limite')";
    $result = mysqli_query($conexion, $query);

    if ($result) {
        echo "Reserva insertada correctamente.";
        header("Location: reserva_inicio.php?success=1"); // Redirige inmediatamente al formulario con un indicador de éxito
        exit();
    } else {
        echo "Error al insertar la reserva: " . mysqli_error($conexion);
        header("Refresh: 3; url=reserva_inicio.php"); // Redirige al formulario después de 3 segundos
        exit();
    }
}
?>

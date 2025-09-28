<?php
include "../db/db.php";

// 1. Obtener datos existentes para mostrar en el formulario
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_GET['prestamo_id'])) {
        die("Error: No se recibió el ID del préstamo.");
    }

    $prestamo_id = intval($_GET['prestamo_id']);
    $query = "SELECT * FROM prestamos WHERE prestamo_id = $prestamo_id";
    $resultado = mysqli_query($conexion, $query);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $prestamo = mysqli_fetch_assoc($resultado);
    } else {
        die("Error: Préstamo no encontrado.");
    }
}

// 2. Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['prestamo_id'])) {
        die("Error: No se recibió el ID del préstamo.");
    }

    $prestamo_id = intval($_POST['prestamo_id']);
    $usuario_id = intval($_POST['usuario_id']);
    $libro_id = intval($_POST['libro_id']);
    $fecha_prestamo = $_POST['fecha_prestamo'];
    $fecha_devolucion = $_POST['fecha_devolucion'];
    $estado = mysqli_real_escape_string($conexion, $_POST['estado']);

    $query = "
        UPDATE prestamos
        SET usuario_id = $usuario_id,
            libro_id = $libro_id,
            fecha_prestamo = '$fecha_prestamo',
            fecha_devolucion = '$fecha_devolucion',
            estado = '$estado'
        WHERE prestamo_id = $prestamo_id
    ";

    $resultado = mysqli_query($conexion, $query);

    if ($resultado) {
        echo "<script>alert('Préstamo actualizado correctamente.'); window.location.href='tabla_prestamos.php';</script>";
        exit;
    } else {
        die("Error al actualizar el préstamo: " . mysqli_error($conexion));
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <title>Prestamos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;700&display=swap" rel="stylesheet">

    <style>
        /* Estilo para la imagen de fondo */
        .hero {
            position: relative;
            background-image: url('../assets/images/fondo21.jpg'); /* Ruta de la imagen de fondo */
            background-size: cover;
            background-position: center;
            height: 150vh; /* Ajuste de altura para ocupar toda la ventana */
            text-align: center;
            padding: 50px 10px; /* Espaciado dentro del header */
        }

        /* Menú de navegación */
        .nav {
            position: relative;
            z-index: 10;
        }

        /* Estilo para el formulario */
        .form-container {
            background-color: rgba(185, 155, 155, 0.9); /* Fondo blanco semitransparente para el formulario */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 300px;
            margin: 0 auto;
            position: absolute;
            top: 70%; /* Centrado vertical */
            left: 50%; /* Centrado horizontal */
            transform: translate(-50%, -50%); /* Ajuste para centrar completamente */
            z-index: 20;
        }

        h2, h1 {
            text-align: center;
        }

        label {
            font-weight: bold;
            display: block;
            margin: 10px 0 5px;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<header class="hero">
    <nav class="nav container" id="nav">
        <h2 class="nav__logo">Prestamos</h2>

        <ul class="nav__links">
            <li class="nav__item"><a href="prestamos_inicio.php" class="nav__link">Prestamos</a></li>
            <li class="nav__item"><a href="tabla_prestamos.php" class="nav__link">Tabla</a></li>
            <li class="nav__item"><a href="menu.php" class="nav__link">Regresar</a></li>
        </ul>

        <a href="#nav" class="nav__hamburguer">
            <img src="./assets/images/menu.svg" class="nav__icon">
        </a>

        <a href="#" class="nav__close">
            <img src="./assets/images/close.svg" class="nav__icon">
        </a>
    </nav>

</header>

<div class="form-container">
    <h2>Actualizar Préstamo</h2>
    <form action="update_prestamos.php" method="POST">
        <input type="hidden" name="prestamo_id" value="<?php echo $prestamo['prestamo_id']; ?>">

        <label for="usuario_id">Usuario:</label>
        <select name="usuario_id" required>
            <?php
            $usuarios = mysqli_query($conexion, "SELECT usuario_id, nombre_completo FROM usuarios");
            while ($u = mysqli_fetch_assoc($usuarios)) {
                $selected = ($u['usuario_id'] == $prestamo['usuario_id']) ? 'selected' : '';
                echo "<option value='{$u['usuario_id']}' $selected>{$u['nombre_completo']}</option>";
            }
            ?>
        </select>

        <label for="libro_id">Libro:</label>
        <select name="libro_id" required>
            <?php
            $libros = mysqli_query($conexion, "SELECT libro_id, titulo FROM libros");
            while ($l = mysqli_fetch_assoc($libros)) {
                $selected = ($l['libro_id'] == $prestamo['libro_id']) ? 'selected' : '';
                echo "<option value='{$l['libro_id']}' $selected>{$l['titulo']}</option>";
            }
            ?>
        </select>

        <label for="fecha_prestamo">Fecha Préstamo:</label>
        <input type="date" name="fecha_prestamo" value="<?php echo $prestamo['fecha_prestamo']; ?>" required>

        <label for="fecha_devolucion">Fecha Devolución:</label>
        <input type="date" name="fecha_devolucion" value="<?php echo $prestamo['fecha_devolucion']; ?>" required>

        <label for="estado">Estado:</label>
        <select name="estado" required>
            <?php
            $estados = ['disponible', 'prestado', 'devuelto', 'retrasado', 'perdida'];
            foreach ($estados as $estado_op) {
                $selected = ($estado_op == $prestamo['estado']) ? 'selected' : '';
                echo "<option value='$estado_op' $selected>$estado_op</option>";
            }
            ?>
        </select>

        <button type="submit" class="btn btn-success">Actualizar</button>
    </form>
</div>

</body>
</html>

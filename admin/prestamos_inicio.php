<?php
// Incluir la conexión a la base de datos
include "../db/db.php";

// Procesar el formulario al ser enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar y recibir datos del formulario
    $usuario_id = isset($_POST['usuario_id']) ? intval($_POST['usuario_id']) : null;
    $libro_id = isset($_POST['libro_id']) ? intval($_POST['libro_id']) : null;
    $fecha_prestamo = isset($_POST['fecha_prestamo']) ? $_POST['fecha_prestamo'] : null;
    $fecha_devolucion = isset($_POST['fecha_devolucion']) ? $_POST['fecha_devolucion'] : null;
    $estado = isset($_POST['estado']) ? mysqli_real_escape_string($conexion, trim($_POST['estado'])) : null;

    // Verificar que todos los campos están llenos
    if (!$usuario_id || !$libro_id || !$fecha_prestamo || !$fecha_devolucion || !$estado) {
        die("Error: Todos los campos son obligatorios.");
    }

    // Insertar en la base de datos
    $query = "
        INSERT INTO prestamos (usuario_id, libro_id, fecha_prestamo, fecha_devolucion, estado) 
        VALUES ($usuario_id, $libro_id, '$fecha_prestamo', '$fecha_devolucion', '$estado')
    ";
    $result = mysqli_query($conexion, $query);

    if ($result) {
        echo "Préstamo insertado correctamente.";
    } else {
        die("Error al insertar el préstamo: " . mysqli_error($conexion));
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
            background-color: rgba(19, 13, 13, 0.9); /* Fondo blanco semitransparente para el formulario */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 300px;
            margin: 0 auto;
            position: absolute;
            top: 50%; /* Centrado vertical */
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

    <!-- Formulario centrado encima de la imagen -->
    <div class="form-container">
        <h1>Insertar Préstamo</h1>
        <form action="insertar_prestamos.php" method="POST">
             
             <label for="usuario_id">Usuario:</label>
            <select id="usuario_id" name="usuario_id" required>
                <option value="" disabled selected>Seleccione un usuario</option>
                <?php
                // Cargar usuarios desde la base de datos
                $query_usuarios = "SELECT usuario_id, nombre_completo FROM usuarios";
                $result_usuarios = mysqli_query($conexion, $query_usuarios);
                if ($result_usuarios) {
                    while ($usuario = mysqli_fetch_assoc($result_usuarios)) {
                        echo "<option value='" . $usuario['usuario_id'] . "'>" . $usuario['nombre_completo'] . "</option>";
                    }
                } else {
                    echo "<option value='' disabled>Error al cargar usuarios</option>";
                }
                ?>
            </select>

            <label for="libro_id">Libro:</label>
            <select id="libro_id" name="libro_id" required>
                <option value="" disabled selected>Seleccione un libro</option>
                <?php
                // Cargar libros desde la base de datos
                $query_libros = "SELECT libro_id, titulo FROM libros";
                $result_libros = mysqli_query($conexion, $query_libros);
                if ($result_libros) {
                    while ($libro = mysqli_fetch_assoc($result_libros)) {
                        echo "<option value='" . $libro['libro_id'] . "'>" . $libro['titulo'] . "</option>";
                    }
                } else {
                    echo "<option value='' disabled>Error al cargar libros</option>";
                }
                ?>
            </select>

            <label for="fecha_prestamo">Fecha de Préstamo:</label>
            <input type="date" id="fecha_prestamo" name="fecha_prestamo" required>

            <label for="fecha_devolucion">Fecha de Devolución:</label>
            <input type="date" id="fecha_devolucion" name="fecha_devolucion" required>

            <label for="estado">Estado:</label>
            <select id="estado" name="estado" required>
                <option value="" disabled selected>Seleccione el estado</option>
                <option value="disponible">Disponible</option>
                <option value="pendiente">Prestado</option>
                <option value="devuelto">Devuelto</option>
                <option value="retrasado">Retrasado</option>
                <option value="perdida">Perdida</option>
            </select>

            <button type="submit">Insertar Préstamo</button>
        </form>
    </div>
</header>

</body>
</html>
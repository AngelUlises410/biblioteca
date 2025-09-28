<?php
// Establece la conexión con la base de datos
$conexion = mysqli_connect("localhost", "ulises", "1234", "biblioteca");

// Verifica si la conexión fue exitosa
if (mysqli_connect_errno()) {
    die("Fallo la conexión a MySQL: " . mysqli_connect_error());
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <title>Reserva</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;700&display=swap" rel="stylesheet">

    <style>
        /* Estilo para la imagen de fondo */
        .hero {
            position: relative;
            background-image: url('../assets/images/fondo21.jpg'); /* Asegúrate de que la ruta sea correcta */
            background-size: cover;
            background-position: center;
            height: 170vh; /* La imagen ocupa toda la altura de la ventana */
            color: yellow;
            text-align: center;
            padding: 50px 10px; /* Espaciado dentro del header */
        }

        /* Menú de navegación */
        .nav {
            position: relative;
            z-index: 1;
        }

        /* Estilo para el formulario */
        .form-container {
            background-color: rgba(255, 255, 255, 0.8); /* Fondo blanco semitransparente para el formulario */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            max-width: 350px;
            margin: 0 auto;
            position: absolute;
            top: 100%; /* Centrado vertical */
            left: 50%; /* Centrado horizontal */
            transform: translate(-50%, -50%); /* Ajuste para centrar completamente */
            z-index: 20;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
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
        <h2 class="nav__logo">Bienvenidos</h2>

        <ul class="nav__links">
            <li class="nav__item"><a href="reserva_inicio.php" class="nav__link">Reserva</a></li>
            <li class="nav__item"><a href="tabla_reservas.php" class="nav__link">Tabla</a></li>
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

<!-- Formulario para agregar un libro -->
<div class="form-container">
    <h2>Actualizar Reservas </h2>
    <form action="update_reservas.php" method="POST">
       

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

    <label for="libro_id">Libro id:</label>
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

       
        <label for="num_paginas">Numero de paginas:</label>
        <input type="number" id="num_paginas" name="num_paginas" required>

        <label for="editorial">Editorial:</label>
        <input type="text" id="editorial" name="editorial" required>

        <label for="fecha_reserva">Fecha Reserva:</label>
        <input type="date" id="fecha_reserva" name="fecha_reserva" required>

        <label for="fecha_limite">Fecha Limite:</label>
        <input type="date" id="fecha_limite" name="fecha_limite" required>

         <!-- Botón para enviar el formulario -->
         <Button class="btn btn-primary" type="submit" value="Actualizar">Actualizar</Button>
    </form>
</div>

</body>
</html>
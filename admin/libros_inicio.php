<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <title>Libros</title>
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
            max-width: 500px;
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
            <li class="nav__item"><a href="libros_inicio.php" class="nav__link">Libros</a></li>
            <li class="nav__item"><a href="tabla_libros.php" class="nav__link">Tabla</a></li>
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
    <h2>Agregar Nuevo Libro</h2>
    <form action="insertar_libros.php" method="POST">
       

        <label for="titulo">Título del Libro:</label>
        <input type="text" id="titulo" name="titulo" required>

        <label for="autor_id">Autor:</label>
        <select id="autor_id" name="autor_id" required>
            <option value="" disabled selected>Seleccione un autor</option>
            <!-- Aquí puedes cargar los autores desde la base de datos -->
            <?php
            include "../db/db.php";
            $query_autores = "SELECT autor_id, nombre FROM autores";
            $result_autores = mysqli_query($conexion, $query_autores);
            while ($autor = mysqli_fetch_array($result_autores)) {
                echo "<option value='" . $autor['autor_id'] . "'>" . $autor['nombre'] . "</option>";
            }
            ?>
        </select>

        <label for="año_publicacion">Año de Publicación:</label>
        <input type="number" id="año_publicacion" name="año_publicacion" required>

        <label for="genero">Género:</label>
        <input type="text" id="genero" name="genero" required>

        <label for="idioma">Idioma:</label>
        <input type="text" id="idioma" name="idioma" required>

        <label for="cantidad">Cantidad:</label>
        <input type="number" id="cantidad" name="cantidad" required>

        <label for="descripcion">Descripción:</label>
        <textarea id="descripcion" name="descripcion" rows="4" required></textarea>

        <button type="submit">Guardar Libro</button>
    </form>
</div>

</body>
</html>
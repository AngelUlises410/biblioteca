<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <title>Categorías</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;700&display=swap" rel="stylesheet">

    <style>
        .hero {
            position: relative;
            background-image: url('../assets/images/fondo21.jpg');
            background-size: cover;
            background-position: center;
            height: 150vh;
            color: yellow;
            text-align: center;
            padding: 50px 10px;
        }

        .formm-container {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            margin: 0 auto;
            position: absolute;
            top: 70%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        h1 {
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
        <h2 class="nav__logo">Bienvenidos</h2>

        <ul class="nav__links">
            <li class="nav__item"><a href="categorias_inicio.php" class="nav__link">Categorías</a></li>
            <li class="nav__item"><a href="tabla_categorias.php" class="nav__link">Tabla</a></li>
            <li class="nav__item"><a href="menu.php" class="nav__link">Regresar</a></li>
        </ul>
    </nav>
</header>

<div class="formm-container">
    <h1>Insertar Categoría</h1>
    <form action="insertar_categorias.php" method="POST">
        

        <label for="libro_id">Libro:</label>
        <select id="libro_id" name="libro_id" required>
            <option value="" disabled selected>Seleccione un libro</option>
            <?php
            include "../db/db.php"; // Incluye tu archivo de conexión
            $query_libros = "SELECT libro_id, titulo FROM libros"; // Cambia "libros" por el nombre correcto de tu tabla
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

        <label for="nombre">Nombre de la Categoría:</label>
        <input type="text" id="nombre" name="nombre" required><br>

        <label for="descripcion">Descripción:</label>
        <textarea id="descripcion" name="descripcion" required></textarea><br>

        <button type="submit">Insertar Categoría</button>
    </form>
</div>

</body>
</html>
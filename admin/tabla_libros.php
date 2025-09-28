<?php
include("../db/db.php");
$libros ="SELECT * FROM libros";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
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
            height: 150vh; /* La imagen ocupa toda la altura de la ventana */
            color: yellow;
            text-align: center;
            padding: 50px 10px; /* Espaciado dentro del header */
            z-index: 1; /* La imagen está detrás de los elementos */
        }

        /* Menú de navegación */
        .nav {
            position: relative;
            z-index: 10; /* El menú de navegación está encima de la imagen */
        }

        .nav__links {
            display: flex;
            justify-content: flex-end; /* Alinea los elementos del menú a la derecha */
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        .nav__item {
            margin-left: 1px; /* Espaciado entre los ítems del menú */
            margin-top:-25px;
        }

        .nav__links {
            display: flex;
            justify-content: flex-end; /* Alinea los elementos del menú a la derecha */
            list-style-type: none;
            padding: 10;
            margin: 0;
            width: 100%; /* Asegura que el contenedor ocupe el ancho completo */
        }

        /* Contenedor para la tabla */
        .cajadetabla {
            position: relative;
            z-index: 20; /* La tabla debe aparecer encima de la imagen */
            background-color: rgba(255, 255, 255, 0.8); /* Fondo semi-transparente para mejorar la visibilidad */
            padding: 20px;
            margin-top: -600px; /* Para levantar la tabla sobre la imagen */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Sombra para la tabla */
            border-radius: 8px;
        }

        /* Estilo para el buscador */
        .centrado {
            text-align: center;
            margin-bottom: 20px;
        }

        .centrado input {
            width: 300px;
            padding: 10px;
            font-size: 16px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        /* Estilo para la tabla */
        .table {
            margin-top: 20px;
            width: 100%;
            border-radius: 8px;
        }

        /* Estilo para el encabezado de la tabla */
        .table-dark th {
            background-color: #343a40;
            color: white;
        }
    </style>
</head>
<body>

<header class="hero">
    <nav class="nav container" id="nav">
        <h2 class="nav__logo">Bienvenidos</h2>

        <ul class="nav__links">
            <li class="nav__item"><a href="autores_inicio.php" class="nav__link">Libros</a></li>
            <li class="nav__item"><a href="#" class="nav__link">Tabla</a></li>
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

<!-- Contenedor para la tabla -->
<div class="cajadetabla">
    <!-- Buscador -->
    <h5 style="text-align:center;">Ingrese el Nombre para Buscar</h5>
    <div class="centrado">
        <input type="text" id="searchInput" placeholder="Buscar...">
    </div>

    <!-- Tabla de autores -->
    <table class="table table-light table-bordered border-primary">
        <thead class="table-dark">
            <tr>
                <th>ID LIBRO</th>
                <th>titulo</th>
                <th>ID AUTOR</th>
                <th>año publicacion</th>
                <th>Genero</th>
                <th>Idioma</th>
                <th>Cantidad</th>
                <th>Descripcion</th>
                <th>Editar</th>
                <th>Eliminar</th>
                
            </tr>
        </thead>
        <tbody id="tableBody">
            <?php
            $i = 1;
            include "../db/db.php";
            $peticion = "SELECT * FROM libros";
            $resultado = mysqli_query($conexion, $peticion);
            while ($fila = mysqli_fetch_array($resultado)) {
            ?>
            <tr>
                <td><?php echo $i++; ?></td>
                
                <td><?php echo $fila['titulo'] ?></td>
                <td><?php echo $fila['autor_id'] ?></td>
                <td><?php echo $fila['año_publicacion'] ?></td>
                <td><?php echo $fila['genero'] ?></td>
                <td><?php echo $fila['idioma'] ?></td>
                <td><?php echo $fila['cantidad'] ?></td>
                <td><?php echo $fila['descripcion'] ?></td>
                <td><a class="btn btn-warning" name="libro_id" href="actualizar_libros.php?id=<?php echo $fila['libro_id']; ?>">Modificar</a></td>
                <td><a class="btn btn-danger" name="libro_id" href="eliminar_libros.php?id=<?php echo $fila['libro_id']; ?>">Eliminar</a></td>

            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
 <!--aquitenemos los direccionadores del buscador y sus complementos--->
                <script src="../assets/js/jquery.js"></script>
                <script src="../assets/js/buscador.js"></script>   

</body>
</html>

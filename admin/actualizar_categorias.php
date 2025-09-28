<?php
include "../db/db.php";

// Verificar si 'id' está presente en la URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<p>Error: ID de usuario no especificado.</p>";
    echo "<p><a href='tabla_usuarios.php'>Volver a la tabla de usuarios</a></p>";
    exit; // Detener la ejecución si no hay ID
}

// Obtener el ID del usuario y asegurarse de que sea un número entero
$dato = intval($_GET['id']);

// Preparar la consulta SQL con el nombre correcto de la columna
$peticion = $conexion->prepare("SELECT * FROM categorias WHERE categoria_id = ?");
$peticion->bind_param("i", $dato);

// Ejecutar la consulta
$peticion->execute();
$resultado = $peticion->get_result();

// Verificar si se encontró el usuario
if ($resultado->num_rows === 0) {
    echo "<p>Error: Usuario no encontrado.</p>";
    echo "<p><a href='tabla_categorias.php'>Volver a la tabla de usuarios</a></p>";
    exit;
}

// Obtener los datos del usuario
$fila = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <title>Actualizar Categorias</title>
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
            top: 70%; /* Centrado vertical */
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
            <li class="nav__item"><a href="categorias_inicio.php" class="nav__link">Categorias</a></li>
            <li class="nav__item"><a href="tabla_categorias.php" class="nav__link">Tabla</a></li>
            <li class="nav__item"><a href="tabla_categorias.php" class="nav__link">Regresar</a></li>
        </ul>

        <a href="#nav" class="nav__hamburguer">
            <img src="./assets/images/menu.svg" class="nav__icon">
        </a>

        <a href="#" class="nav__close">
            <img src="./assets/images/close.svg" class="nav__icon">
        </a>
    </nav>

</header>

<!-- Formulario para actualizar un usuario -->
<div class="form-container">
    <h2>Actualizar Categorias</h2>
    <form action="update_categorias.php" method="POST">
        <input type="hidden" name="categoria_id" class="form-control" value="<?php echo htmlspecialchars($fila['categoria_id'] ?? ''); ?>" required>
        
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
        <!-- Nombre Completo -->
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($fila['nombre'] ?? ''); ?>" required>

        
       
        <!-- Dirección -->
        <label for="descripcion">Descripcion:</label>
        <textarea id="descripcion" name="descripcion" rows="4" required><?php echo htmlspecialchars($fila['descripcion'] ?? ''); ?></textarea>

       
        <!-- Botón para enviar el formulario -->
        <Button class="btn btn-primary" type="submit" value="Actualizar">Actualizar</Button>
    </form>
</div>

</body>
</html>

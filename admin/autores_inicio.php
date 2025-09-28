<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <title>Menu</title>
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
            color: yellow
            text-align: center;
            padding: 50px 10px; /* Espaciado dentro del header */
        }

        /* Menú de navegación */
        .nav {
            position: relative;
            z-index: 10;
        }

        /* Estilo para el formulario */
        .formm-container {
            background-color: rgba(255, 255, 255, 0.8); /* Fondo blanco semitransparente para el formulario */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            margin: 0 auto;
            position: absolute;
            top: 80%; /* Centrado vertical */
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
            margin: 10px 0 5px;}

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        textarea {
            resize: vertical;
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
            <li class="nav__item"><a href="autores_inicio.php" class="nav__link">Autores</a></li>
            <li class="nav__item"><a href="tabla_autores.php" class="nav__link">Tabla</a></li>
          
           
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

<!-- Formulario -->
<div class="formm-container">
    <h2>Formulario de Autor</h2>
    <form action="insertar_autores.php" method="POST">
       

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="biografia">Biografía:</label>
        <textarea id="biografia" name="biografia" rows="4" required></textarea>

        <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>

        <label for="nacionalidad">Nacionalidad:</label>
        <select id="nacionalidad" name="nacionalidad" required>
            <option value="" disabled selected>Seleccione una opción</option>
            <option value="Argentina">Argentina</option>
            <option value="Brasil">Brasil</option>
            <option value="Chile">Chile</option>
            <option value="Colombia">Colombia</option>
            <option value="España">España</option>
            <option value="México">México</option>
            <option value="Perú">Perú</option>
            <option value="Uruguay">Uruguay</option>
            <option value="Portugal">Portugal</option>
            <option value="España">España</option>
            <option value="Estados Unidos">Estados Unidos</option>
            <option value="Reino Unido">Reino Unido</option>
            <option value="Ucrania">Ucrania</option>
            <option value="Alemania">Alemania</option>
            <option value="Rusia">Rusia</option>
            <option value="Japon">Japon</option>
            <option value="China">China</option>
            <option value="Africa">Africa</option>
            <option value="India">India</option>
            <option value="Noruega">Noruega</option>
            <option value="Belice">Belice</option>
            <option value="Costa Rica">Costa Rica</option>
            <option value="Venezuela">Venezuela</option>
            <option value="Bolivia">Bolivia</option>
            <option value="Egipto">Egipto</option>
            <option value="Irak">Irak</option>
            <option value="Korea del Norte">Korea del Norte</option>
            <option value="Korea del Sur">Korea del Sur</option>
            <option value="Panama">Panama</option>
            <option value="Paraguay">Paraguay</option>
            <option value="Ecuador">Ecuador</option>
            <option value="Cuba">Cuba</option>
            <option value="Haiti">Haiti</option>
            <option value="Iran">Iran</option>
            <option value="Syria">Syria</option>
            <option value="Grecia">Grecia</option>
            <option value="Italia">Italia</option>
            
        </select>

        <button type="submit">Guardar Autor</button>
    </form>
</div>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/contacto.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <title>Bienvenidos-menu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;700&display=swap" rel="stylesheet">
    
    <style>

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
      

        /* Contenedor que contiene la tarjeta centrada */
        .card-container {
            position: absolute;
            top: 85%;
            left: 50%;
            transform: translate(-50%, -50%); /* Centra la tarjeta en la pantalla */
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 100%;
        }

        /* Estilo de la tarjeta */
        .card {
            width: 20rem;
            background-color: rgba(255, 255, 255, 0.8); /* Fondo semi-transparente para mejorar la legibilidad */
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .card-img-top {
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }
    </style>

</head>
<body>
    <header class="hero">
        <nav class="nav container" id="nav">
            <h2 class="nav__logo">Bienvenido</h2>
            <ul class="nav__links">
                
           
                <li class="nav__item">
                    <a href="../menu_principal.php" class="nav__link">Regresar</a>
                </li>
            </ul>
            <a href="#nav" class="nav__hamburguer">
                <img src="./assets/images/menu.svg" class="nav__icon">
            </a>
            <a href="#" class="nav__close">
                <img src="./assets/images/close.svg" class="nav__icon">
            </a>
        </nav>
    </header>

    <!-- Contenedor de la tarjeta encima de la imagen de fondo -->
    <div class="card-container">
        <div class="card">
            <img src="../assets/images/ulises.jpg" class="card-img-top" alt="...">
            <div class="card-body">
                <h5 class="card-title">Tarjeta de contacto</h5>
                <p class="card-text">Trabajo elaborado con cariño en 2025 por el Ing. Angel Ulises Jimenez Carrales en PHP y mysql</p>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">Numero Celular: 55-18-11-11-10</li>
                <li class="list-group-item">Correo Electronico: oyiye_mexicano_gipo@hotmail.com</li>
                <li class="list-group-item">Pais del Norte de America</li>
                <li class="list-group-item">Dirección: La paz edo Mexico</li>
            </ul>
            <div class="card-body">
                <a href="#"  class="btn btn-primary" class="card-link">Redes</a>
                <a href="#" class="btn btn-primary" class="card-link">Biografia</a>
            </div>
        </div>
    </div>






</body>
</html>

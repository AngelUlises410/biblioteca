<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/menu_principal.css">
    <title>Bienvenidos-menu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;700&display=swap" rel="stylesheet">
 


    <style>
    .reproductor {
        position: fixed;        /* Se queda fijo en la pantalla al hacer scroll */
        bottom: 20px;           /* Distancia desde abajo */
        right: 20px;            /* Distancia desde la derecha */
        z-index: 1000;          /* Asegura que esté encima de otros elementos */
        
    }
</style>


</head>
<body>




        
   

    <header class="hero">

        <nav class="nav container" id="nav">
            <h2 class="nav__logo">Bienvenido
               <!--- <img src="./assets/images/log.png" width="90" height="50"> --> 
            </h2>

            <ul class="nav__links">

                <li class="nav__item">
                    <a href="busqueda/busqueda_inicio.php" class="nav__link">Busqueda</a>
                </li>

                <li class="nav__item">
                    <a href="historia/inicio_historia.php" class="nav__link">Historia</a>
                </li>

                <li class="nav__item">
                    <a href="musica/inicio_musica.php" class="nav__link">Musica</a>
                </li>

                <li class="nav__item">
                    <a href="BLOG/inicio_blog.php" class="nav__link">Blog</a>
                </li>

                <li class="nav__item">
                    <a href="contacto/inicio.php" class="nav__link">Contacto</a>
                </li>

                <li class="nav__item">
                    <a href="acerca de/inicio.php" class="nav__link">Acerca de</a>
                </li>
                <li class="nav__item">
                    <a href="admin/index.php" class="nav__link">Inicio de session</a>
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


    
    <div class="reproductor">
    <audio controls autoplay loop class="reproductor-audio">
        <source src="./audio/Prologue - John Williams.mp3" type="audio/mpeg">
        Tu navegador no soporta audio HTML5.
    </audio>
    </div>

</body>

</html>


            

    </header>




</body>
</html>
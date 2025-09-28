<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <title>Busquedas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;700&display=swap" rel="stylesheet">

    <style>
        
        .alphabet-menu {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;    /*para hacer mas se parados los cuadros*/
            background-color: rgba(10, 6, 6, 0.7); /* Fondo blanco semitransparente */
            padding: 50px; /*para agrandar caja*/
            border-radius: 20px; /*Para doblar esquinaz*/
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .alphabet-menu a {
            display: inline-block;
            text-decoration: none;
            padding: 15px 15px;
            border: 3px solid #007BFF;
            border-radius: 6px;
            color: #007BFF;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            transition: all 0.3s ease;
        }

        .alphabet-menu a:hover {
            background-color:rgb(72, 255, 0);
            color: #fff;
            transform: scale(1.1);
        }
        /*TODO ESTE CODIGO LO PODEMOS QUITAR SI DECEASMOS ES PARA EL MENU LA CAJA*/
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background-color:rgb(2, 3, 0);
            color: #fff;
        }

        .nav__links {
            list-style: none;
            display: flex;
            gap: 15px;
        }

        .nav__link {
            text-decoration: none;
            color: #fff;
            font-weight: bold;
        }

        .nav__link:hover {
            text-decoration: underline;
        }
    
    </style>
</head>
<body>
    <header class="hero">

        <nav class="nav container" id="nav">
            <h2 class="nav__logo">Bienvenidos lectores
               <!--- <img src="./assets/images/log.png" width="90" height="50"> --> 
            </h2>

            <ul class="nav__links">

            

                <li class="nav__item">
                    <a href="categorias_inicio.php" class="nav__link">categorias</a>
                </li>

                <li class="nav__item">
                    <a href="libros_inicio.php" class="nav__link">autores</a>
                </li>


                <li class="nav__item">
                    <a href="prestamos_inicio.php" class="nav__link">descargar PDF</a>
                </li>

               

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

</body>

</html>
   

    </header>



    
    
    <div class="alphabet-menu">
        <a href="libro_a.php">A</a>
        <a href="libro_b.php">B</a>
        <a href="libro_c.php">C</a>
        <a href="libro_d.php">D</a>
        <a href="libro_e.php">E</a>
        <a href="libro_f.php">F</a>
        <a href="libro_g.php">G</a>
        <a href="libro_h.php">H</a>
        <a href="libro_i.php">I</a>
        <a href="libro_j.php">J</a>
        <a href="libro_k.php">K</a>
        <a href="libro_l.php">L</a>
        <a href="libro_m.php">M</a>
        <a href="libro_n.php">N</a>
        <a href="libro_o.php">O</a>
        <a href="libro_p.php">P</a>
        <a href="libro_q.php">Q</a>
        <a href="libro_r.php">R</a>
        <a href="libro_s.php">S</a>
        <a href="libro_t.php">T</a>
        <a href="libro_u.php">U</a>
        <a href="libro_v.php">V</a>
        <a href="libro_w.php">W</a>
        <a href="libro_x.php">X</a>
        <a href="libro_y.php">Y</a>
        <a href="libro_z.php">Z</a>
    </div>
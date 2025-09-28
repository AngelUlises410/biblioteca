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

         /* Contenedor para la tabla */
         .cajadetabla {
            position: relative;
            z-index: 10; /* La tabla debe aparecer encima de la imagen */
            background-color: rgba(255, 255, 255, 0.8); /* Fondo semi-transparente para mejorar la visibilidad */
            padding: 100px;
            margin-top: -800px; /* Para levantar la tabla sobre la imagen */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Sombra para la tabla */
            border-radius: 9px;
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

  

    <div class="cajadetabla">

    <h1>Acerca de ...  </h1>
    <a>Una historia desde el corazón de la Ciudad de México

Mi nombre es Mateo Fernández, tengo 30 años, y aunque muchos me conocen por ser torero —un oficio cada vez más criticado y menos comprendido—, lo que pocos saben es que soy también un amante empedernido de los libros.

Nací en la colonia Doctores, en la Ciudad de México. Entre callejones polvorientos, el ruido de los mercados y las voces de mis vecinos, crecí escuchando historias de corridas de antaño, de gloria y tragedia, de valor y arte. Mi abuelo fue torero; mi padre, también. Así que, como es natural, heredé la pasión. Pero con ella, heredé también una sensibilidad que no todos ven: una necesidad de entender el porqué de las cosas. No solo de sentirlas, sino de pensarlas.

Mi primer encuentro con un libro no fue en una escuela, sino en una vieja casa abandonada del Centro Histórico. Estaba entrenando solo con el capote, cuando me refugié de la lluvia en un caserón olvidado. Allí encontré un estante cubierto de polvo y humedad, pero con títulos que me susurraban como si me conocieran: "La tauromaquia" de Goya, "El arte de torear" de Pepe Hillo, y una edición rota de "Cien años de soledad".

Desde ese día, algo cambió. Comencé a leer sin parar. Compraba libros usados en La Lagunilla, intercambiaba ejemplares en estaciones del Metro, y hasta convencí a mi cuadrilla de llevar libros a las plazas. Me di cuenta de algo: la tauromaquia, el arte, la filosofía, la literatura… no estaban tan lejos unas de otras. Todas trataban sobre lo mismo: la vida, la muerte y la belleza del instante.

📚 ¿Por qué crear una biblioteca?
Con el tiempo, me di cuenta de que los jóvenes en mi comunidad no leían. No porque no quisieran, sino porque no tenían dónde. Las bibliotecas públicas estaban lejos, cerradas, o eran frías, aburridas. Los libros parecían algo para “los de arriba”, no para nosotros, los de barrio, los de plaza, los de pasión y calle.

Así nació la idea: crear una biblioteca abierta, viva, cercana, donde los niños pudieran descubrir historias, los jóvenes encontraran preguntas, y los adultos recordaran que siempre se puede aprender.

Le llamé “Biblioteca El Capote”. No por la tauromaquia, sino por lo que simboliza: la protección, el arte en movimiento, el abrazo entre riesgo y gracia.

Hoy está en una vieja casona restaurada en la colonia Obrera. Tiene más de 2,000 libros donados, una estantería solo de autores mexicanos, otra de pensamiento crítico, y sí… una pequeña sección taurina, porque la historia también se preserva en papel, no solo en ruedo.

No sé si seré recordado como torero o como bibliotecario. Pero lo que sí sé es que, entre el rugido de la plaza y el susurro de las páginas, descubrí algo: no hay mayor valentía que la de compartir el conocimiento. </a>
    </div>




</body>
</html>

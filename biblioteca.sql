-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 28-09-2025 a las 00:37:02
-- Versión del servidor: 8.0.30
-- Versión de PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `biblioteca`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autores`
--

CREATE TABLE `autores` (
  `autor_id` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `biografia` text,
  `fecha_nacimiento` date DEFAULT NULL,
  `nacionalidad` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `autores`
--

INSERT INTO `autores` (`autor_id`, `nombre`, `biografia`, `fecha_nacimiento`, `nacionalidad`) VALUES
(1, 'william shakespeare', 'William Shakespeare (Stratford-upon-Avon, Inglaterra, bautizado el 26 de abril jul./6 de mayo greg. de 1564-Stratford-upon-Avon, Inglaterra, 23 de abril jul./3 de mayo greg. de 1616)1​ fue un dramaturgo, poeta y actor inglés. Conocido en ocasiones como el Bardo de Avon (o el Bardo), se le considera el escritor más importante en lengua inglesa y como uno de los más célebres de la literatura universal.2', '1564-04-26', 'Reino Unido'),
(2, 'Fernando António Nogueira Pessoa', 'Fernando António Nogueira Pessoa (Lisboa, 13 de junio de 1888-Lisboa, 30 de noviembre de 1935), conocido como Fernando Pessoa, fue un poeta, escritor, crítico literario, dramaturgo, ensayista, traductor, editor y filósofo portugués, descrito como una de las figuras literarias más importantes del siglo XX y uno de los grandes poetas en lengua portuguesa. También tradujo y escribió en inglés y francés.', '1888-06-13', 'Portugal'),
(3, 'Brian Weiss', 'Brian Weiss (Nueva York, 6 de noviembre de 1944) es un médico y psiquiatra estadounidense, conocido por sus investigaciones sobre: la reencarnación, la regresión de vidas pasadas,1​ la progresión en vidas futuras, y la supervivencia del alma humana después de la muerte.', '1944-11-06', 'Estados Unidos'),
(4, 'Salvador Borrego Escalante', 'Salvador Borrego Escalante (Ciudad de México, 24 de abril de 1915 - 8 de enero de 20181​) fue un periodista y escritor mexicano, exponente destacado de la ultraderecha mexicana, vinculado además con el Partido Demócrata Mexicano y el negacionismo del holocausto de la Alemania Nazi en su país.2​', '1915-04-24', 'México'),
(5, 'Joanne Rowling', 'Joanne Rowling1​ (Yate, 31 de julio de 1965), quien escribe bajo los seudónimos de J. K. Rowling2​ y Robert Galbraith, es una escritora, productora de cine y guionista británica, conocida por ser la autora de la serie de libros Harry Potter, que han superado los quinientos millones de ejemplares vendidos.', '1915-04-24', 'México'),
(6, 'Jorge Teillier Sandoval', 'Jorge Teillier Sandoval (Lautaro, 24 de junio de 1935-Viña del Mar, 22 de abril de 1996) fue un poeta chileno de la llamada «generación literaria de 1950»,1​ creador y exponente de la poesía lárica.\r\n\r\nA los 12 años se inició en la escritura, leyendo libros de aventuras de autores tales como Panait Istrati, Knut Hamsun y Julio Verne, así como cuentos de hadas. Posteriormente fue influenciado por los poetas del modernismo hispanoamericano, por el creacionista Vicente Huidobro y por poetas de la tradición universal como Jorge Manrique, Rainer María Rilke y Francois Villon. Se le vincula también con Friedrich Hölderlin y Georg Trakl.', '1935-06-24', 'Chile'),
(7, 'Adolf Hitler', '(20 de abril de 1889-30 de abril de 1945) fue el líder del Partido Nacionalsocialista Obrero Alemán y Führer del Tercer Reich Alemán desde 1933 hasta 1945.\r\n\r\nA lo largo de su vida y después de su muerte, Hitler ha sido referenciado y parodiado de varias maneras en todos los medios de comunicación y culturales', '1889-04-20', 'Alemania'),
(8, 'Peter Filardi', 'Fecha de nacimiento: 1962 (edad 63 años)\r\nProgramas: MacGyver, Chapelwaite, El misterio de Salem\'s Lot\r\nLibros: The Craft\r\nHermanos: Jason Filardi\r\nCónyuge: Claudia Grazioso', '1962-04-27', 'Estados Unidos'),
(9, 'John Ronald Reuel Tolkien', '(pronunciado /dʒɒn ˈɹʷɒnld ˈɹʷuːəl ˈtʰɒlkiːn/) (Bloemfontein, Estado Libre de Orange, 3 de enero de 1892-Bournemouth, Inglaterra, 2 de septiembre de 1973), a menudo citado como J. R. R. Tolkien o JRRT, fue un escritor, poeta, filólogo, lingüista y profesor universitario británico, nacido en el Estado Libre de Orange (hoy parte de Sudáfrica). Conocido principalmente por ser el autor de El hobbit y El Señor de los Anillos.', '1892-01-03', 'Reino Unido'),
(10, 'Reinosa Maldonado Muñoz Damiano Abrutsky', 'Reinosa, Enrique José Bases de Datos / Enrique José Reinosa ; Calixto Alejandro Maldonado ;Roberto Muñoz ; Luis Esteban Damiano ; Maximiliano Adrián Abrutsky. - 1a ed.- Buenos Aires : Alfaomega Grupo Editor Argentino, 2012. 384 p. ; 24x21 cm. ISBN 978-987-1609-31-4 1. Informática. 2. Base de datos. I. Maldonado, Calixto II. Muñoz, RobertoIII. Título CDD 005.3', '2000-03-20', 'Argentina'),
(11, 'Robert Lawrence Stine', 'Robert Lawrence Stine nació el 8 de octubre en el año 1943 en Estados Unidos, se graduó de la Universidad Estatal de Ohio en 1968. Luego se mudó a Nevada, comenzó a trabajar como escritor de libros humorísticos para niños y adolescentes.\r\n\r\nSe casó con Jane Waldhorn en 1969, con quien tuvo a su único hijo, Matthew Stine, en 1980.\r\n\r\nEn 1986, Stine comenzó a escribir novelas de terror. Su primera novela de este género fue Cita a ciegas. Continuó durante varios años escribiendo novelas de terror y suspenso, entre las cuales destacan Casa de playa, Golpea y corre, La novia, La calle del terror, La maldición de la momia, Unas chicas peligrosas, Gritos en el campo de juego y La niña y el monstruo, la mayoría publicadas en la serie Goosebumps, la cual logró vender cerca de 300 millones de libros en todo el mundo.[cita requerida]', '1943-10-08', 'Estados Unidos'),
(12, 'Leopoldo Enrique García-Alas y Ureña', 'Nació el 25 de abril de 1852 en Zamora, a donde se había trasladado su familia desde Oviedo al recibir su padre, Genaro García-Alas, el nombramiento como gobernador de la ciudad.[5]​ Leopoldo fue el tercer hijo del matrimonio. Uno de sus hermanos fue Genaro García-Alas y Ureña.[6]​', '1852-04-25', 'España');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `categoria_id` int NOT NULL,
  `libro_id` int NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`categoria_id`, `libro_id`, `nombre`, `descripcion`) VALUES
(1, 1, 'Romance', 'amor prohibido'),
(2, 2, 'Poetica', 'Personajes irreales llamados heteronimos para fingir al verdadero autor'),
(3, 3, 'Psicologia', 'Problemas actuales investigando haciendo entrar en transe para viajar en la mente humana sobre sus maestros que nos direccionan a otra vida'),
(4, 4, 'Historia', 'historia prohibida por parte de estados unidos al mundo'),
(5, 5, 'Magia', 'Fantasia en un mundo colectivo'),
(6, 6, 'Poetica', 'Buen tema para una ciudad abandonada para hacer el mundo poetico'),
(7, 8, 'Historia', 'elite universal escondida en rincones oscuros de todos los paises donde sean inoculado para debilitarlo y dejarlo incapaz de poder defenderse'),
(8, 9, 'Magia', 'ocultimos en las juventudes'),
(9, 13, 'Terror', 'Los cuentos de R. L. Stine cobran vida en esta serie que combina historias originales con adaptaciones extraídas de los populares libros.'),
(10, 14, 'Literario y ficción', 'historias y ficción');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleado`
--

CREATE TABLE `empleado` (
  `usuario_id` int NOT NULL,
  `email` varchar(255) NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `contraseña` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `empleado`
--

INSERT INTO `empleado` (`usuario_id`, `email`, `nombre_usuario`, `contraseña`) VALUES
(1, 'oyiye_mexicano_gipo@hotmail.com', 'angel ulises jimenez carrales', 'estudiante1234'),
(2, 'nick@hotmail.com', 'valensi', 'guitarra1234');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libros`
--

CREATE TABLE `libros` (
  `libro_id` int NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `autor_id` int DEFAULT NULL,
  `año_publicacion` varchar(255) DEFAULT NULL,
  `genero` varchar(50) DEFAULT NULL,
  `idioma` varchar(50) DEFAULT NULL,
  `cantidad` int DEFAULT NULL,
  `descripcion` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `libros`
--

INSERT INTO `libros` (`libro_id`, `titulo`, `autor_id`, `año_publicacion`, `genero`, `idioma`, `cantidad`, `descripcion`) VALUES
(1, 'Romeo y julieta', 1, '1965', 'Romance', 'Ingles', 1, 'Prohibido andar entre estas 2 casas'),
(2, 'Desasociego', 2, '1982', 'Poetico', 'Portugues', 1, 'Personajes irreales fingiendo no ser el autor verdadero \"'),
(3, 'Muchas vidas muchos maestros', 3, '1988', 'Psicologia', 'Ingles', 1, 'Problemas en la vida actual, averiguando el porque de los sintomas entrando en transe hipnosis'),
(4, 'Derrota Mundial', 4, '1974', 'Historia', 'Español', 1, 'hechos reales de la guerra oculta universal que debería ser contada\"'),
(5, 'Harry Potter y la piedra filosofal', 5, '1997', 'Magia', 'Ingles', 1, 'Harry Potter and the Philosopher\'s Stone (1997). Traducciones al castellano: Harry Potter y la piedra filosofal, 1999, (trad. Alicia Dellepiane), Editorial Salamandra. Harry Potter y la piedra filosofal, 2001, (trad. Alicia Dellepiane), Editorial Planeta (México, Argentina).'),
(6, 'Para un pueblo fantasma. Cartas para reinas de otras primaveras. El molino y la higuera', 6, '1978', 'Poetico', 'Español', 1, 'Si, es cierto, gasté mis codos en todos los mesones.\r\nMe amaron las doncellas y preferí a las putas.\r\nTal vez nunca debiera haber dejado\r\nEl país de techos de zinc y cercos de madera.\r\n\r\nEn medio del camino de la vida\r\nVago por las afueras del pueblo\r\nY ni siquiera aquí se oyen las carretas\r\nCuya música he amado desde niño.\r\n'),
(7, 'Mi Lucha', 7, '1925', 'Guerra', 'Aleman', 1, 'Los judios controlan todos los medios de poder teatro, dibujo, gastronomia, politica, musica, literatura, militar, economica, propaganda, religion, ideologias lgbt, feminismo, inmigracion, educacion, fronteras abiertas el joven bohemio descubrio sus planes para liberar al mundo de su yugo. \"'),
(8, 'America peligra', 4, '1965', 'Historia', 'Español', 1, 'Avisos sobre la la situacion actual de la ciudad de mexico sobre el marxismo hebreo ruso'),
(9, 'Jóvenes Brujas', 8, '1996', 'Magia', 'Ingles', 1, 'ocultismo en las juventudes estado unidenses '),
(10, 'El señor de los anillos - la comunidad del anillo', 9, '1954', 'Novela', 'Ingles', 1, 'El primer capítulo del libro comienza en un tono ligero, siguiendo la tónica de El hobbit. Bilbo Bolsón celebra su 111 cumpleaños el mismo día, 22 de septiembre, en que hace el anuncio relativo a que, su adoptado heredero, Frodo Bolsón celebra su mayoría de edad a los 33. En la fiesta de cumpleaños, Bilbo se aparta de la Comarca, la tierra de los hobbits, por lo que él llama un día de fiesta permanente. Deja a Frodo sus pertenencias restantes, incluyendo su casa, Bolsón Cerrado, y (después de la persuasión por el mago Gandalf) el anillo que había encontrado en sus aventuras (que solía hacerse invisible). Gandalf se va en su propio negocio, advirtiéndole a Frodo a mantener el Anillo en secreto.'),
(11, 'El señor de los anillos - las dos torres', 9, '1954', 'Novela', 'Ingles', 1, 'Debido a que Las Dos Torres es la parte principal de una novela más extensa, su estructura difiere de la de una novela común, comienza y termina abruptamente, sin introducción de personajes, explicaciones de los principales elementos de la trama, o un final concluyente.'),
(12, 'Bases de datos', 10, '2001', 'Informatico', 'Español', 1, 'Creacion de bases de datos'),
(13, 'Goosebumps', 11, '1992', 'Terror historias', 'Ingles', 1, 'Los cuentos de R. L. Stine cobran vida en esta serie que combina historias originales con adaptaciones extraídas de los populares libros.\"'),
(14, 'Zurita', 12, '1886', 'Literatura y ficción', 'Español', 1, 'Aparte del género periodístico, Clarín sintió la necesidad de cultivar otros géneros literarios. Félix Aramburu (poeta y notable escritor de derecho penal), amigo entrañable de Leopoldo, era el director y editor en Oviedo de una revista llamada Revista de Asturias. Este amigo no solo lo animó a escribir otro tipo de narraciones sino que le ofreció un lugar en su propia edición. En el verano de 1876, Clarín escribió sus primeros cuentos y algunas poesías que meses después se fueron editando en la Revista ovetense. Con estas colaboraciones el gran escritor fue dándose a conocer.[');

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_a`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_a` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_b`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_b` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_c`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_c` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_d`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_d` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_e`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_e` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_f`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_f` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_g`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_g` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_h`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_h` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_i`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_i` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_j`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_j` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_k`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_k` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_l`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_l` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_m`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_m` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_n`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_n` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_o`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_o` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_p`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_p` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_q`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_q` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_r`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_r` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_s`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_s` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_t`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_t` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_u`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_u` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_v`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_v` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_w`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_w` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_x`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_x` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_y`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_y` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `libro_z`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `libro_z` (
`Titulo` varchar(255)
,`Nombre` varchar(100)
,`Año_publicacion` varchar(255)
,`Genero` varchar(50)
,`Idioma` varchar(50)
,`Biografia` text
,`Fecha_nacimiento` date
,`Nacionalidad` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prestamos`
--

CREATE TABLE `prestamos` (
  `prestamo_id` int NOT NULL,
  `usuario_id` int DEFAULT NULL,
  `libro_id` int DEFAULT NULL,
  `fecha_prestamo` date NOT NULL,
  `fecha_devolucion` date DEFAULT NULL,
  `estado` varchar(50) DEFAULT 'Prestado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `prestamos`
--

INSERT INTO `prestamos` (`prestamo_id`, `usuario_id`, `libro_id`, `fecha_prestamo`, `fecha_devolucion`, `estado`) VALUES
(1, 1, 2, '2025-06-12', '2025-06-19', 'prestado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservas`
--

CREATE TABLE `reservas` (
  `reserva_id` int NOT NULL,
  `usuario_id` int DEFAULT NULL,
  `libro_id` int DEFAULT NULL,
  `num_paginas` varchar(1000) NOT NULL,
  `editorial` varchar(200) NOT NULL,
  `fecha_reserva` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_limite` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `reservas_usuarios_libros`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `reservas_usuarios_libros` (
`reserva_id` int
,`fecha_reserva` timestamp
,`fecha_limite` date
,`nombre_completo` varchar(100)
,`email` varchar(100)
,`carrera` varchar(255)
,`semestre` varchar(255)
,`turno` varchar(255)
,`direccion` varchar(255)
,`telefono` varchar(20)
,`fecha_registro` timestamp
,`titulo` varchar(255)
,`autor_id` int
,`año_publicacion` varchar(255)
,`genero` varchar(50)
,`idioma` varchar(50)
,`descripcion` varchar(1000)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `union_libros_autores`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `union_libros_autores` (
`autor_id` int
,`nombre` varchar(100)
,`biografia` text
,`fecha_nacimiento` date
,`nacionalidad` varchar(50)
,`libro_id` int
,`titulo` varchar(255)
,`año_publicacion` varchar(255)
,`genero` varchar(50)
,`idioma` varchar(50)
,`cantidad` int
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `union_prestamo_usuario_libro`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `union_prestamo_usuario_libro` (
`prestamo_id` int
,`usuario_id` int
,`nombre_completo` varchar(100)
,`email` varchar(100)
,`carrera` varchar(255)
,`semestre` varchar(255)
,`turno` varchar(255)
,`direccion` varchar(255)
,`telefono` varchar(20)
,`fecha_registro` timestamp
,`libro_id` int
,`titulo` varchar(255)
,`autor_id` int
,`año_publicacion` varchar(255)
,`genero` varchar(50)
,`idioma` varchar(50)
,`descripcion` varchar(1000)
,`fecha_prestamo` date
,`fecha_devolucion` date
,`estado` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `usuario_id` int NOT NULL,
  `nombre_completo` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `carrera` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `semestre` varchar(255) NOT NULL,
  `turno` varchar(255) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `fecha_registro` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`usuario_id`, `nombre_completo`, `email`, `carrera`, `semestre`, `turno`, `direccion`, `telefono`, `fecha_registro`) VALUES
(1, 'Angel Ulises Jimenez Carrales', 'oyiye_mexicano_gipo@hotmail.com', 'Ing Sistemas Computacionales', '8', 'matutino', 'la paz edo', '5518111110', '2025-01-02 06:00:00'),
(2, 'Claudia', 'pollo_caldo@hotmail.com', 'Ing Contabilidad Financiera', '8', 'matutino', 'Santa fe', '5512121212', '2025-01-20 06:00:00'),
(3, 'Ester ', 'abby@hotmail.com', 'Ing Contabilidad Financiera', '7', 'vespertino', 'Chimalhuacan', '5516161616', '2025-01-26 06:00:00'),
(4, 'Maria ', 'fernanda@hotmail.com', 'Ing Administracion de Empresas', '9', 'vespertino', 'sur 8 tepalcates', '5513141516', '2025-01-19 06:00:00'),
(5, 'Judy ', 'yudy@hotmail.com', 'Lic.Gastronomia', '7', 'vespertino', 'texcoco', '5513121213', '2025-01-21 06:00:00');

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_a`
--
DROP TABLE IF EXISTS `libro_a`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_a`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'A%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_b`
--
DROP TABLE IF EXISTS `libro_b`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_b`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'B%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_c`
--
DROP TABLE IF EXISTS `libro_c`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_c`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'C%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_d`
--
DROP TABLE IF EXISTS `libro_d`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_d`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'D%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_e`
--
DROP TABLE IF EXISTS `libro_e`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_e`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'E%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_f`
--
DROP TABLE IF EXISTS `libro_f`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_f`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'F%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_g`
--
DROP TABLE IF EXISTS `libro_g`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_g`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'G%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_h`
--
DROP TABLE IF EXISTS `libro_h`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_h`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'H%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_i`
--
DROP TABLE IF EXISTS `libro_i`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_i`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'I%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_j`
--
DROP TABLE IF EXISTS `libro_j`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_j`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like '%J%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_k`
--
DROP TABLE IF EXISTS `libro_k`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_k`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'K%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_l`
--
DROP TABLE IF EXISTS `libro_l`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_l`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'L%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_m`
--
DROP TABLE IF EXISTS `libro_m`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_m`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'M%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_n`
--
DROP TABLE IF EXISTS `libro_n`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_n`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'N%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_o`
--
DROP TABLE IF EXISTS `libro_o`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_o`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'O%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_p`
--
DROP TABLE IF EXISTS `libro_p`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_p`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'P%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_q`
--
DROP TABLE IF EXISTS `libro_q`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_q`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'Q%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_r`
--
DROP TABLE IF EXISTS `libro_r`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_r`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'R%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_s`
--
DROP TABLE IF EXISTS `libro_s`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_s`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'S%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_t`
--
DROP TABLE IF EXISTS `libro_t`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_t`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'T%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_u`
--
DROP TABLE IF EXISTS `libro_u`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_u`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'U%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_v`
--
DROP TABLE IF EXISTS `libro_v`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_v`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'V%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_w`
--
DROP TABLE IF EXISTS `libro_w`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_w`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'W%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_x`
--
DROP TABLE IF EXISTS `libro_x`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_x`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'X%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_y`
--
DROP TABLE IF EXISTS `libro_y`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_y`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'Y%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `libro_z`
--
DROP TABLE IF EXISTS `libro_z`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `libro_z`  AS SELECT `libros`.`titulo` AS `Titulo`, `autores`.`nombre` AS `Nombre`, `libros`.`año_publicacion` AS `Año_publicacion`, `libros`.`genero` AS `Genero`, `libros`.`idioma` AS `Idioma`, `autores`.`biografia` AS `Biografia`, `autores`.`fecha_nacimiento` AS `Fecha_nacimiento`, `autores`.`nacionalidad` AS `Nacionalidad` FROM (`libros` left join `autores` on((`libros`.`autor_id` = `autores`.`autor_id`))) WHERE (`libros`.`titulo` like 'Z%') ;

-- --------------------------------------------------------

--
-- Estructura para la vista `reservas_usuarios_libros`
--
DROP TABLE IF EXISTS `reservas_usuarios_libros`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `reservas_usuarios_libros`  AS SELECT `r`.`reserva_id` AS `reserva_id`, `r`.`fecha_reserva` AS `fecha_reserva`, `r`.`fecha_limite` AS `fecha_limite`, `u`.`nombre_completo` AS `nombre_completo`, `u`.`email` AS `email`, `u`.`carrera` AS `carrera`, `u`.`semestre` AS `semestre`, `u`.`turno` AS `turno`, `u`.`direccion` AS `direccion`, `u`.`telefono` AS `telefono`, `u`.`fecha_registro` AS `fecha_registro`, `l`.`titulo` AS `titulo`, `l`.`autor_id` AS `autor_id`, `l`.`año_publicacion` AS `año_publicacion`, `l`.`genero` AS `genero`, `l`.`idioma` AS `idioma`, `l`.`descripcion` AS `descripcion` FROM ((`reservas` `r` join `usuarios` `u` on((`r`.`usuario_id` = `u`.`usuario_id`))) join `libros` `l` on((`r`.`libro_id` = `l`.`libro_id`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `union_libros_autores`
--
DROP TABLE IF EXISTS `union_libros_autores`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `union_libros_autores`  AS SELECT `autores`.`autor_id` AS `autor_id`, `autores`.`nombre` AS `nombre`, `autores`.`biografia` AS `biografia`, `autores`.`fecha_nacimiento` AS `fecha_nacimiento`, `autores`.`nacionalidad` AS `nacionalidad`, `libros`.`libro_id` AS `libro_id`, `libros`.`titulo` AS `titulo`, `libros`.`año_publicacion` AS `año_publicacion`, `libros`.`genero` AS `genero`, `libros`.`idioma` AS `idioma`, `libros`.`cantidad` AS `cantidad` FROM (`autores` left join `libros` on((`libros`.`autor_id` = `autores`.`autor_id`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `union_prestamo_usuario_libro`
--
DROP TABLE IF EXISTS `union_prestamo_usuario_libro`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `union_prestamo_usuario_libro`  AS SELECT `prestamos`.`prestamo_id` AS `prestamo_id`, `usuarios`.`usuario_id` AS `usuario_id`, `usuarios`.`nombre_completo` AS `nombre_completo`, `usuarios`.`email` AS `email`, `usuarios`.`carrera` AS `carrera`, `usuarios`.`semestre` AS `semestre`, `usuarios`.`turno` AS `turno`, `usuarios`.`direccion` AS `direccion`, `usuarios`.`telefono` AS `telefono`, `usuarios`.`fecha_registro` AS `fecha_registro`, `libros`.`libro_id` AS `libro_id`, `libros`.`titulo` AS `titulo`, `libros`.`autor_id` AS `autor_id`, `libros`.`año_publicacion` AS `año_publicacion`, `libros`.`genero` AS `genero`, `libros`.`idioma` AS `idioma`, `libros`.`descripcion` AS `descripcion`, `prestamos`.`fecha_prestamo` AS `fecha_prestamo`, `prestamos`.`fecha_devolucion` AS `fecha_devolucion`, `prestamos`.`estado` AS `estado` FROM ((`prestamos` join `usuarios` on((`prestamos`.`usuario_id` = `usuarios`.`usuario_id`))) join `libros` on((`prestamos`.`libro_id` = `libros`.`libro_id`))) ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `autores`
--
ALTER TABLE `autores`
  ADD PRIMARY KEY (`autor_id`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`categoria_id`),
  ADD KEY `libro_id` (`libro_id`);

--
-- Indices de la tabla `empleado`
--
ALTER TABLE `empleado`
  ADD PRIMARY KEY (`usuario_id`);

--
-- Indices de la tabla `libros`
--
ALTER TABLE `libros`
  ADD PRIMARY KEY (`libro_id`),
  ADD KEY `libros_idfk2` (`autor_id`);

--
-- Indices de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD PRIMARY KEY (`prestamo_id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `libro_id` (`libro_id`);

--
-- Indices de la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`reserva_id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `libro_id` (`libro_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`usuario_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `autores`
--
ALTER TABLE `autores`
  MODIFY `autor_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `categoria_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `empleado`
--
ALTER TABLE `empleado`
  MODIFY `usuario_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `libros`
--
ALTER TABLE `libros`
  MODIFY `libro_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  MODIFY `prestamo_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `reservas`
--
ALTER TABLE `reservas`
  MODIFY `reserva_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `usuario_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD CONSTRAINT `categorias_ibfk_1` FOREIGN KEY (`libro_id`) REFERENCES `libros` (`libro_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `libros`
--
ALTER TABLE `libros`
  ADD CONSTRAINT `libros_ibfk1` FOREIGN KEY (`autor_id`) REFERENCES `autores` (`autor_id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  ADD CONSTRAINT `libros_idfk2` FOREIGN KEY (`autor_id`) REFERENCES `autores` (`autor_id`) ON DELETE CASCADE ON UPDATE RESTRICT;

--
-- Filtros para la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD CONSTRAINT `prestamos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `prestamos_ibfk_2` FOREIGN KEY (`libro_id`) REFERENCES `libros` (`libro_id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `reservas_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservas_ibfk_2` FOREIGN KEY (`libro_id`) REFERENCES `libros` (`libro_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

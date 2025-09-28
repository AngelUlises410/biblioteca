<?php
// Incluir la conexión a la base de datos
include "../db/db.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Préstamos</title>
    <link rel="stylesheet" href="../assets/css/menu.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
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
            z-index: 1;
        }

        .nav {
            position: relative;
            z-index: 10;
        }

        .nav__links {
            display: flex;
            justify-content: flex-end;
            list-style-type: none;
            padding: 0;
            margin: 0;
            width: 100%;
        }

        .nav__item {
            margin-left: 10px;
        }

        .cajadetabla {
            position: relative;
            z-index: 20;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 20px;
            margin-top: -600px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
        }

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

        .table {
            margin-top: 20px;
            width: 100%;
            border-radius: 8px;
        }

        .table-dark th {
            background-color: #343a40;
            color: white;
        }
    </style>
</head>
<body>

<header class="hero">
    <nav class="nav container" id="nav">
        <h2 class="nav__logo">Préstamos</h2>
        <ul class="nav__links">
            <li class="nav__item"><a href="prestamos_inicio.php" class="nav__link">Inicio</a></li>
            <li class="nav__item"><a href="tabla_prestamos.php" class="nav__link">Tabla</a></li>
            <li class="nav__item"><a href="menu.php" class="nav__link">Regresar</a></li>
        </ul>
    </nav>
</header>

<div class="cajadetabla">
    <h5 style="text-align:center;">Ingrese el Nombre para Buscar</h5>
    <div class="centrado">
        <input type="text" id="searchInput" placeholder="Buscar...">
    </div>

    <table class="table table-light table-bordered border-primary">
        <thead class="table-dark">
            <tr>
                <th>ID Préstamo</th>
                <th>Usuario</th>
                <th>Título</th>
                <th>Fecha Préstamo</th>
                <th>Fecha Devolución</th>
                <th>Estado</th>
                <th>Editar</th>
                <th>Eliminar</th>
            </tr>
        </thead>
        <tbody id="tableBody">
       <!----aqui es para agregar 3 tablas--->     
        <?php
$consulta = "
    SELECT prestamos.prestamo_id,
           usuarios.nombre_completo,
           libros.titulo,
           prestamos.fecha_prestamo,
           prestamos.fecha_devolucion,
           prestamos.estado
    FROM prestamos
    JOIN usuarios ON prestamos.usuario_id = usuarios.usuario_id
    JOIN libros ON prestamos.libro_id = libros.libro_id
";

$resultado = mysqli_query($conexion, $consulta);

if (!$resultado) {
    echo "<tr><td colspan='8'>Error en la consulta: " . mysqli_error($conexion) . "</td></tr>";
} else {
    $i = 1; // Contador de filas
    while ($fila = mysqli_fetch_assoc($resultado)) {
        echo "<tr>";
        echo "<td>" . $i++ . "</td>"; // Número de fila incremental sin que se vea el de la tabla de sql
        echo "<td>" . htmlspecialchars($fila['nombre_completo']) . "</td>";
        echo "<td>" . htmlspecialchars($fila['titulo']) . "</td>";
        echo "<td>" . htmlspecialchars($fila['fecha_prestamo']) . "</td>";
        echo "<td>" . htmlspecialchars($fila['fecha_devolucion']) . "</td>";
        echo "<td>" . htmlspecialchars($fila['estado']) . "</td>";
        echo "<td><a class='btn btn-warning' href='actualizar_prestamos.php?prestamo_id=" . $fila['prestamo_id'] . "'>Modificar</a></td>";
        echo "<td><a class='btn btn-danger' href='eliminar_prestamos.php?prestamo_id=" . $fila['prestamo_id'] . "' onclick=\"return confirm('¿Seguro que deseas eliminar este préstamo?')\">Eliminar</a></td>";
        echo "</tr>";
    }
}
?>

        </tbody>
    </table>
</div>

<script src="../assets/js/jquery.js"></script>
<script src="../assets/js/buscador.js"></script>
</body>
</html>

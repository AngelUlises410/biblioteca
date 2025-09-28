<?php
// Configuración de la conexión a la base de datos
$servername = "localhost";  // Cambia a tu servidor si es necesario
$username = "ulises";      // Cambia si tu usuario no es root
$password = "1234";        // Cambia si tienes una contraseña
$dbname = "biblioteca";    // Nombre de tu base de datos

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Comprobar si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos del formulario
    $nombre = $_POST['nombre'];
    $biografia = $_POST['biografia'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $nacionalidad = $_POST['nacionalidad'];

    // Validar los datos (se pueden agregar más validaciones si es necesario)
    if (empty($nombre) || empty($biografia) || empty($fecha_nacimiento) || empty($nacionalidad)) {
        echo "Por favor, complete todos los campos.";
    } else {
        // Preparar la consulta SQL para insertar los datos
        // OMITIMOS autor_id, ya que MySQL lo gestionará automáticamente
        $stmt = $conn->prepare("INSERT INTO autores (nombre, biografia, fecha_nacimiento, nacionalidad) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $biografia, $fecha_nacimiento, $nacionalidad);

        // Ejecutar la consulta
        if ($stmt->execute()) {
            // Redirigir al formulario después de una inserción exitosa
            header("Location: menu.php");  // Cambia 'formulario.php' por la ruta correcta
            exit();  // Asegúrate de detener la ejecución del script
        } else {
            echo "Error al insertar el autor: " . $stmt->error;
        }

        // Cerrar la consulta
        $stmt->close();
    }
}

// Cerrar la conexión
$conn->close();
?>
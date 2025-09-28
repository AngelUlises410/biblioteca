<?php
session_start();

// Conexión a la base de datos
$host = 'localhost';
$dbname = 'biblioteca';
$username = 'ulises';
$password = '1234';
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}

// Verificar si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $nombre_usuario = trim($_POST['nombre_usuario'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $errors = [];

    // Validación del correo
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Por favor, ingresa un correo electrónico válido.';
    } else {
        $sql = "SELECT COUNT(*) FROM empleado WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        if ($stmt->fetchColumn() > 0) {
            $errors[] = 'El correo electrónico ya está registrado.';
        }
    }

    // Validación del nombre de usuario
    if (empty($nombre_usuario) || strlen($nombre_usuario) < 4) {
        $errors[] = 'El nombre de usuario debe tener al menos 4 caracteres.';
    }

    // Validación de la contraseña
    if (empty($password) || strlen($password) < 6) {
        $errors[] = 'La contraseña debe tener al menos 6 caracteres.';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'Las contraseñas no coinciden.';
    }

    // Si hay errores, redirigir con los mensajes
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: registro.php');
        exit();
    }

    // Insertar datos en la base de datos sin hashear la contraseña
    $sql = "INSERT INTO empleado (email, nombre_usuario, contraseña) VALUES (:email, :nombre_usuario, :password)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':nombre_usuario', $nombre_usuario, PDO::PARAM_STR);
    $stmt->bindParam(':password', $password, PDO::PARAM_STR); // Contraseña en texto plano

    try {
        if ($stmt->execute()) {
            echo "Registro insertado correctamente.";
            // Opcionalmente, redirige después de confirmar la inserción
            header('Location: index.php');
        } else {
            echo "Error: La consulta no se ejecutó correctamente.<br>";
            var_dump($stmt->errorInfo());
        }
    } catch (PDOException $e) {
        echo "Error al ejecutar la consulta: " . $e->getMessage();
    }
} else {
    // Si no se envió el formulario, redirigir al registro
    header('Location: registro.php');
    exit();
}
?>

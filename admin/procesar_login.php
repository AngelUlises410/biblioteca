<?php
// Iniciar sesión
session_start();

// Conexión a la base de datos (cambia estos datos según tu configuración)
$host = 'localhost';
$dbname = 'biblioteca';
$username = 'ulises';
$password = '1234';
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8";

try {
    // Crear la conexión a la base de datos
    $pdo = new PDO($dsn, $username, $password);
    // Configurar el manejo de errores
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Verificar si el formulario ha sido enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los valores del formulario
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    // Validación básica del formulario
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = 'Por favor, complete todos los campos.';
        header('Location: index.php'); // Redirigir al formulario de inicio de sesión
        exit();
    }

    // Consulta para obtener el usuario basado en el correo electrónico
    $sql = "SELECT * FROM empleado WHERE email = :email LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    // Verificar si se encontró el usuario
    if ($stmt->rowCount() > 0) {
        // Obtener los datos del empleado
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verificar si la contraseña es correcta (compara el hash)
        if (password_verify($password, $user['contraseña'])) {
            // Iniciar la sesión y guardar los datos del usuario
            $_SESSION['usuario_id'] = $user['usuario_id'];
            $_SESSION['nombre_usuario'] = $user['nombre_completo'];
            
            // Redirigir al usuario a la página de inicio (o dashboard)
            header('Location: menu.php');
            exit();
        } else {
            // Si la contraseña es incorrecta
            $_SESSION['error'] = 'Contraseña incorrecta.';
            header('Location: menu.php');
            exit();
        }
    } else {
        // Si no se encuentra el usuario
        $_SESSION['error'] = 'El correo electrónico no está registrado.';
        header('Location: menu.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <style>
        /* Estilos generales para la página */
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* Estilos del formulario */
        .register-container {
            background-color: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            font-size: 14px;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-group input:focus {
            border-color: #4CAF50;
            outline: none;
        }

        .form-group .error {
            color: red;
            font-size: 12px;
        }

        .form-group .success {
            color: green;
            font-size: 12px;
        }

        .register-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            width: 100%;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .register-btn:hover {
            background-color: #45a049;
        }

        .login-link {
            text-align: center;
            margin-top: 15px;
        }

        .login-link a {
            color: #4CAF50;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Registrarse</h2>
        <form action="procesar_registro.php" method="POST" id="registerForm">
            <div class="form-group">
                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email" required placeholder="Introduce tu correo electrónico">
                <div class="error" id="emailError"></div>
            </div>
            <div class="form-group">
                <label for="nombre_usuario">Nombre de Usuario:</label>
                <input type="text" id="nombre_usuario" name="nombre_usuario" required placeholder="Elige tu nombre de usuario">
                <div class="error" id="nombreUsuarioError"></div>
            </div>
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required placeholder="Introduce tu contraseña">
                <div class="error" id="passwordError"></div>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirmar Contraseña:</label>
                <input type="password" id="confirm_password" name="confirm_password" required placeholder="Confirma tu contraseña">
                <div class="error" id="confirmPasswordError"></div>
            </div>
            <button type="submit" class="register-btn">Registrarse</button>
        </form>
        <div class="login-link">
            ¿Ya tienes cuenta? <a href="index.php">Inicia sesión aquí</a>
        </div>
    </div>

    <!-- Validación con JavaScript -->
    <script>
        const form = document.getElementById('registerForm');
        const emailInput = document.getElementById('email');
        const nombreUsuarioInput = document.getElementById('nombre_usuario');
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm_password');

        form.addEventListener('submit', function(event) {
            let valid = true;

            // Limpiar mensajes de error previos
            document.getElementById('emailError').textContent = '';
            document.getElementById('nombreUsuarioError').textContent = '';
            document.getElementById('passwordError').textContent = '';
            document.getElementById('confirmPasswordError').textContent = '';

            // Validación del correo electrónico
            const email = emailInput.value;
            const emailRegex = /\S+@\S+\.\S+/;
            if (!email || !emailRegex.test(email)) {
                document.getElementById('emailError').textContent = 'Por favor, ingresa un correo electrónico válido.';
                valid = false;
            }

            // Validación del nombre de usuario
            const nombreUsuario = nombreUsuarioInput.value;
            if (!nombreUsuario || nombreUsuario.length < 4) {
                document.getElementById('nombreUsuarioError').textContent = 'El nombre de usuario debe tener al menos 4 caracteres.';
                valid = false;
            }

            // Validación de la contraseña
            const password = passwordInput.value;
            if (!password || password.length < 6) {
                document.getElementById('passwordError').textContent = 'La contraseña debe tener al menos 6 caracteres.';
                valid = false;
            }

            // Validación de la confirmación de contraseña
            const confirmPassword = confirmPasswordInput.value;
            if (password !== confirmPassword) {
                document.getElementById('confirmPasswordError').textContent = 'Las contraseñas no coinciden.';
                valid = false;
            }

            // Si hay un error, prevenimos el envío del formulario
            if (!valid) {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>

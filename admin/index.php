

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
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
        .login-container {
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

        .login-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            width: 100%;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .login-btn:hover {
            background-color: #45a049;
        }

        .register-link {
            text-align: center;
            margin-top: 15px;
        }

        .register-link a {
            color: #4CAF50;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <form action="procesar_login.php" method="POST">
            <div class="form-group">
                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email" required placeholder="Introduce tu correo electrónico">
                <div class="error" id="emailError"></div>
            </div>
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required placeholder="Introduce tu contraseña">
                <div class="error" id="passwordError"></div>
            </div>
            <button type="submit" class="login-btn">Iniciar Sesión</button>
        </form>
        <div class="register-link">
            ¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a>
        </div>
    </div>

    <!-- Validación de formulario con JavaScript -->
    <script>
        const form = document.querySelector("form");
        const emailInput = document.getElementById("email");
        const passwordInput = document.getElementById("password");

        form.addEventListener("submit", function(event) {
            let valid = true;
            
            // Limpiar errores anteriores
            document.getElementById("emailError").textContent = "";
            document.getElementById("passwordError").textContent = "";

            // Validación del correo electrónico
            const email = emailInput.value;
            if (!email || !/\S+@\S+\.\S+/.test(email)) {
                document.getElementById("emailError").textContent = "Por favor, ingresa un correo electrónico válido.";
                valid = false;
            }

            // Validación de la contraseña
            const password = passwordInput.value;
            if (!password || password.length < 6) {
                document.getElementById("passwordError").textContent = "La contraseña debe tener al menos 6 caracteres.";
                valid = false;
            }

            // Si algún campo es inválido, prevenimos el envío del formulario
            if (!valid) {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>

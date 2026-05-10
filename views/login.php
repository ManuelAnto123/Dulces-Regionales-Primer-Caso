<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Doña Solina</title>
    <link rel="stylesheet" href="../assetes/css/style.css">
    <link rel="icon" href="../imagenes/icono.ico">
</head>
<body>
   <div class="login-wrapper">
    <div class="login-container">
        <div class="login-image-section">
            <img src="../imagenes/logo.png" alt="Doña Solina Logo" class="main-logo">
        </div>

        <div class="login-form-section">
            <div class="form-content">
                <h1>HELLO!</h1>
                <div class="h1-line"></div>
                <p class="subtitle">Lorem ipsum dolor sit amet, consectetur adipiscing elite.</p>

                <form action="login_process.php" method="POST">
                    <div class="input-group">
                        <img src="../imagenes/usuario.ico" alt="user" class="input-icon">
                        <input type="text" name="username" placeholder="email or username" required>
                    </div>

                    <div class="input-group">
                        <img src="../imagenes/clave.ico" alt="pass" class="input-icon">
                        <input type="password" name="password" placeholder="password" required>
                    </div>

                    <div class="form-options">
                        <label>
                            <input type="checkbox" name="remember"> Remember
                        </label>
                        <a href="#" class="forgot-pass">Forgot your password?</a>
                    </div>

                    <button type="submit" class="btn-next">NEXT &rarr;</button>
                </form>

                <a href="#" class="create-account">Create account</a>
            </div>
        </div>
    </div>

    <footer class="freepik-credit">
        designed by <strong>freepik</strong>
    </footer>
</div>
<?php 
    session_start();

    $errors =  [
        'login' => $_SESSION['login_error'] ?? '',
        'register' => $_SESSION['register_error'] ?? ''
    ];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class ="container">
        <div class="form-box active" id = "login-form">
            <form action="login_register.php" method= "POST">
                <h2>Login</h2>
                <input type="email" name="email" id="email" placeholder="Email"  required>
                <input type="password" name="password" id="password" placeholder="Password"  required>
                <button type="submit" name = "Login">Login</button>
                <p>¿No tienes una cuenta? <a href="#" onclick="showForm('register-form')">Registrate</a></p>
            </form>
        </div>

        <div class="form-box" id = "register-form">
            <form action="login_register.php" method= "POST">
                <h2>Registrate</h2>
                <input type="text" name="name" id="name" placeholder="Name"  required>
                <input type="email" name="email" id="email" placeholder="Email"  required>
                <input type="password" name="password" id="password" placeholder="Password"  required>
                <select name="rol" id="rol" required>
                    <option value="">--Seleciona un rol--</option>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
                <button type="submit" name = "Register">Registrate</button>
                <p>¿Ya tienes una cuenta? <a href="#" onclick="showForm('login-form')">Inicia Sesion</a></p>
            </form>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
<?php 
    session_start();

    $errors =  [
        'login' => $_SESSION['login_error'] ?? '',
        'register' => $_SESSION['register_error'] ?? ''
    ];

    $activeForm = $_SESSION['active_form'] ?? 'login';

    session_unset();

    function showError($error){

        return !empty($error) ? "<p class = 'error-message'>$error</p>" : '';
    }

    function isActiveForm($formName, $activeForm){
        return $formName === $activeForm ? 'active' : '';
    }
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
        <div class="form-box active <?= isActiveForm('login', $activeForm);?>" id = "login-form">
            <form action="login_register.php" method= "POST">
                <h2>Login</h2>
                <?=  showError($errors['login']);?>
                <input type="email" name="email" id="email" placeholder="Email"  required>
                <input type="password" name="password" id="password" placeholder="Password"  required>
                <button type="submit" name = "login">Login</button>
                <p>¿No tienes una cuenta? <a href="#" onclick="showForm('register-form')">Registrate</a></p>
            </form>
        </div>

        <div class="form-box <?= isActiveForm('register', $activeForm);?>" id = "register-form">
            <form action="login_register.php" method= "POST">
                <h2>Registrate</h2>
                <?= showError($errors['register']);?>
                <input type="text" name="name" id="name" placeholder="Name"  required>
                <input type="email" name="email" id="email" placeholder="Email"  required>
                <input type="password" name="password" id="password" placeholder="Password"  required>
                <select name="rol" id="rol" required>
                    <option value="">--Seleciona un rol--</option>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
                <button type="submit" name = "register">Registrate</button>
                <p>¿Ya tienes una cuenta? <a href="#" onclick="showForm('login-form')">Inicia Sesion</a></p>
            </form>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
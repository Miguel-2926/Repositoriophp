<?php
session_start();

if (isset($_SESSION['usuario'])) {
    header("Location: inicio.php");
    exit();
} elseif (isset($_COOKIE['usuario'])) {
    $_SESSION['usuario'] = $_COOKIE['usuario'];
    header("Location: inicio.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    if ($usuario === 'Eddie y Miguel' && $contrasena === '1234') {
        $_SESSION['usuario'] = $usuario;

        if (isset($_POST['recordar'])) {
            setcookie('usuario', $usuario, time() + 3600 * 24 * 30, "/");
        }

        header("Location: inicio.php");
        exit();
    } else {
        header("Location: error.php?error=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h1>Iniciar sesión. </h1>
  <style>
        h1 {
            margin-bottom: 10px;
        }
        form {
            margin-top: 10px;
        }
        label {
            display: inline-block;
            margin-top: 5px;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="password"] {
            margin-bottom: 10px;
        }
        button {
            margin-top: 15px;
        }
        p {
            margin-bottom: 10px;
        }
    </style>

    <?php if (isset($_GET['error'])): ?>
        <p style="color:red;">Usuario o contraseña incorrectos. Intenta de nuevo.</p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <label>Usuario:</label>
        <input type="text" name="usuario" required><br>
        
        <label>Contraseña:</label>
        <input type="password" name="contrasena" required><br>
        
        <label><input type="checkbox" name="recordar"> Recordar Contraseña.</label><br>
        
        <button type="submit">Ingresar </button>
    </form>
</body>
</html>
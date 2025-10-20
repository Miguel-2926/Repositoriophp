<?php
session_start();

if (isset($_POST['cerrar_sesion'])) {
    session_unset();
    session_destroy();

    if (isset($_COOKIE['usuario'])) {
        setcookie('usuario', '', time() - 3600, "/");
    }

    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['usuario']) && !isset($_COOKIE['usuario'])) {
    header("Location: login.php");
    exit();
}

if (isset($_COOKIE['usuario']) && !isset($_SESSION['usuario'])) {
    $_SESSION['usuario'] = $_COOKIE['usuario'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio</title>
</head>
<body>
    <h1>Bienvenidos Eddie y Miguel. </h1>
    <form method="POST" action="inicio.php">
        <button type="submit" name="cerrar_sesion">Cerrar sesión</button>
    </form>
</body>
</html>

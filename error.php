<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error - Acceso no autorizado</title>
</head>
<body>

    <h1>Acceso no autorizado. </h1>

    <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
        <div class="error">
            <p>Usuario o contraseña incorrectos. Por favor, intentalo de nuevo.</p>
        </div>
    <?php endif; ?>

    <p><a href="login.php">Volver a la página principal. </a></p>

</body>
</html>
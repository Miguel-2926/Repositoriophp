<?php
$alumnos = ["Juan","Maria","Pedri","Ponce","Andrea","Sayuri","Valeria","Ramiro","Tiko","Adriano"];
$califs = ["0","1","2","3","4","5","6","7","8","9","10","NP"];
?>

<html>
<head>
<meta charset="utf-8">
<title>Lista de Calificaciones</title>
</head>
<body>
<h1>Lista de Calificaciones</h1>

<form action="calif.php" method="post">
<table border="1" cellpadding="5">
    <tr>
        <th>Alumno</th>
        <th>Calificación</th>
    </tr>
    <select name="calif[<?=$alumnos ?>]">
    <?php
    foreach ($alumnos as $nombre) {
        echo "<tr>";
        echo "<td>$nombre</td>";
        echo "<td>";
        echo "<select name='$nombre'>";
        foreach ($califs as $c) {
            echo "<option value='$c'>$c</option>";
        }
        echo "</select>";
        echo "</td>";
        echo "</tr>";
    }
    ?>
</table>

<br>
<input type="submit" value="Calcular estadísticas">
</form>

</body>
</html>

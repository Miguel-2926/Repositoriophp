<?php
if (count($_POST) > 0) {
    $total = 0;
    $suma = 0;
    $aprobados = 0;
    $reprobados = 0;
    $np = 0;
    $mejor = -1;
    $peor = 11;

    foreach($_POST as $alumno => $valor){
        if ($valor == "NP"){
            $np++;
        } else {
            $valor = (int)$valor;
            $suma = $suma + $valor;
            $total = $total + 1;

            if ($valor >= 6){
                $aprobados = $aprobados + 1;
            } else {
                $reprobados = $reprobados + 1;
            }

            if ($valor > $mejor) {
                $mejor = $valor;
            }
            if ($valor < $peor) {
                $peor = $valor;
            }
        }
    }

    if ($total > 0){
        $promedio = $suma / $total;
        $porcAprob = ($aprobados / $total) * 100;
        $porcReprob = ($reprobados / $total) * 100;
    } else {
        $promedio = 0;
        $porcAprob = 0;
        $porcReprob = 0;
    }
    ?>

    <html>
    <head>
    <meta charset="utf-8">
    <title>Resultados de Estadísticas</title>
    </head>
    <body>
    <h1>Estadísticas de Calificaciones</h1>
    <p>Total de alumnos: <?php echo count($_POST); ?></p>
    <p>Aprobados: <?php echo $aprobados; ?> (<?php echo (int)$porcAprob; ?>%)</p>
    <p>Reprobados: <?php echo $reprobados; ?> (<?php echo (int)$porcReprob; ?>%)</p>
    <p>NP (No presentados): <?php echo $np; ?></p>
    <p>Promedio general: <?php echo (int)$promedio; ?></p>
    <p>Mejor calificación: <?php echo ($mejor == -1 ? "N/A" : $mejor); ?></p>
    <p>Peor calificación: <?php echo ($peor == 11 ? "N/A" : $peor); ?></p>

    </body>
    </html>

    <?php
} else {
    echo "Acceso no válido";
}
?>

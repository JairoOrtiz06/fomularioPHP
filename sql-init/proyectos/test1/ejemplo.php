<?php
    $nombre_alumno="Jairo";
    $edad_alumno= 19;

    $arreglo =["item 1","item 2"];

    print_r($arreglo);
    echo "<br><hr>";
    var_dump($arreglo);
    echo "<br><hr>";
    var_dump($edad_alumno);
    echo "<br><hr>";

    $precio_matricula=58.1515158;


    echo "<br><hr>";
    printf("Valor de matricula %.2f",$precio_matricula);
    echo "<br><hr>";
    echo "\"$$precio_matricula\"";

    echo <<<HTML
        <p>Alumno: $nombre_alumno</p>
    HTML;

?>
<h1><?= $nombre_alumno ?></h1>

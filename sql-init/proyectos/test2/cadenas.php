<?php

$cadena_prueba = "Hola Mundo";

echo "<br><hr>";
echo "Longitud de la cadena ",strlen($cadena_prueba);

echo "<br><hr>";
echo "Comparacion si existe si existe la palabra hola ", str_contains($cadena_prueba,"Hola")? "si se cumple ":"no se encuentra";

$vector_cadena = explode(" ",$cadena_prueba);

echo "<br><hr>";
var_dump($vector_cadena);

echo "<br><hr>";
echo $vector_cadena[0];

echo "<br><hr>";
$arreglo_letras= ["A", "B", "C"];
echo "Arreglo convertido", implode(",", $arreglo_letras); 
echo "<br><hr>";
var_dump(implode(",", $arreglo_letras));

echo "<br><hr>";
var_dump($arreglo_letras);


$arregloNumeros = array(1,2,3,4);
$arregloNumeros[]=100;
array_push($arregloNumeros,101,102,103);

echo "<br><hr>";
var_dump($arregloNumeros);


echo "<br><hr>";
$arreglo_filtrado = array_filter($arregloNumeros, fn($value)=> $value%2==0);
print_r($arreglo_filtrado);

echo "<br><hr>";
$arreglo_map = array_map(function($item) {return strtolower($item);},$arreglo_letras);
print_r($arreglo_map);

echo "<br><hr>";
$union_arreglos= array_merge($arreglo_letras,$arregloNumeros);
print_r($union_arreglos);


?>

<h1>Numeros</h1>
<ul>
    <?php
    foreach($arregloNumeros as $item){
        ?>

        <li>
            <p style="display:block; background: brown; color: white"><?= $item?></p>
        </li>

    <?php
    }
    ?>
</ul>

<p>Numero de elementos en el arreglo: <?= count($arregloNumeros) ?></p>

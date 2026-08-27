<?php

$listaAlumnos=[
    "TPI"=>[
        ["Nombre"=> "Dayna","carnet"=>"MS21017"],
        ["Nombre"=>"Jairo","Carnet"=>"AA23027"]
        ],
    "SO"=>["Vilma 1","Vilma 2"]
];
?>


<h1>Listado de Estudiantes por materia </h1>
<?php
foreach($listaAlumnos as $clave => $itemList){

    echo "<h2>$clave</h2>";

    foreach($itemList as $valorItem){
        ?>
        <p><?= $valorItem["Nombre"] ?></p>
        <?php
    }
    
}

?>
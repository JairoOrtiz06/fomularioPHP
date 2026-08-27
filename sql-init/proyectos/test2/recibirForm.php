<?php

if($_SERVER["REQUEST_METHOD"]==="POST"){
    echo "Datos post";
    $nombreEstudiantes = $_POST["nombre_estudiante"];
}
else{
    echo "Datos por get";
}

?>



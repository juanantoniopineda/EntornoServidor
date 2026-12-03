<?php 

function obtenerArrNum(String $ruta):array{
    $array = [];
    $fp = fopen($ruta, "r");
    while (!feof($fp)) {
        $linea = fgets($fp);
        $array[] = $linea;
    }
    fclose($fp);
    return $array;
}

$array= obtenerArrNum("/var/www/html/EntornoServidor/files/datosEjercicio.txt");

    foreach ($array as $key) {
        echo $key;
    }

?>
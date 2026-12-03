<?php 

function escribirTresNumeros($num1,$num2,$num3){
    $fp = fopen("/var/www/html/EntornoServidor/files/datosEjercicio.txt", "w");
    fwrite($fp, $num1 .PHP_EOL);
    fwrite($fp, $num2 .PHP_EOL);
    fwrite($fp, $num3 .PHP_EOL);
    fclose($fp);
}

escribirTresNumeros(2,8,14);

function obtenerSuma(String $ruta): int
{
    $cont = 0;
    $fp = fopen($ruta, "r");
    while (!feof($fp)) {
        $linea = fgets($fp);
        $cont += $linea;
    }
    fclose($fp);
    return $cont;
}

echo obtenerSuma("/var/www/html/EntornoServidor/files/datosEjercicio.txt") ."<br>";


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
        echo $key. "<br>";
    }


?>
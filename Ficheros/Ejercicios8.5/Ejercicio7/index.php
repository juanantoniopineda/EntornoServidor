<?php 

function escribirNumerosMod(array $arrayInt, String $cadena)
{
    if ($cadena == "sobreescribir") {
        $fp = fopen("/var/www/html/EntornoServidor/files/datosEjercicio.txt", "w");
        foreach ($arrayInt as $key) {
            fwrite($fp, $key . " ");
        }
    } else {
        $fp = fopen("/var/www/html/EntornoServidor/files/datosEjercicio.txt", "a");
        foreach ($arrayInt as $key) {
            fwrite($fp, $key . " ");
        }
    }
}

$array = [2,8,14];

escribirNumerosMod($array, "sobreescribir");

function leerContenidoFichero(String $ruta)
{
    $fp = fopen($ruta, "r");
    while (!feof($fp)) {
        $linea = fgets($fp);
        echo $linea;
    }
    fclose($fp);
}

leerContenidoFichero("/var/www/html/EntornoServidor/files/datosEjercicio.txt");

$array2 = [33,11,16];

escribirNumerosMod($array2, "ampliar");

echo  "<br>";

leerContenidoFichero("/var/www/html/EntornoServidor/files/datosEjercicio.txt");

$array3 = [4,99,12];

escribirNumerosMod($array3, "sobreescribir");

echo  "<br>";

leerContenidoFichero("/var/www/html/EntornoServidor/files/datosEjercicio.txt");


?>
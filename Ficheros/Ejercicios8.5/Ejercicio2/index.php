<?php 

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

echo obtenerSuma("/var/www/html/EntornoServidor/files/datosEjercicio.txt");

?>
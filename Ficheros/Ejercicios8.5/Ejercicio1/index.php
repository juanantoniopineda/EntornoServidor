<?php 

function escribirTresNumeros($num1,$num2,$num3){
    $fp = fopen("/var/www/html/EntornoServidor/files/datosEjercicio.txt", "w");
    fwrite($fp, $num1 .PHP_EOL);
    fwrite($fp, $num2 .PHP_EOL);
    fwrite($fp, $num3 .PHP_EOL);
    fclose($fp);
}

escribirTresNumeros(1,2,3);

?>
<?php 

function escribirNumerosMod(array $arrayInt, String $cadena){
    if($cadena == "sobreescribir"){
        $fp= fopen("/var/www/html/EntornoServidor/files/datosEjercicio.txt", "w");
        foreach ($arrayInt as $key) {
            fwrite($fp,$key . " ");
        }
    }else{
        $fp= fopen("/var/www/html/EntornoServidor/files/datosEjercicio.txt", "a");
        foreach ($arrayInt as $key) {
            fwrite($fp,$key . " ");
        }
    }
}

$numeros = array(5, 9, 3, 22);

escribirNumerosMod($numeros, "sobreescribir");

?>
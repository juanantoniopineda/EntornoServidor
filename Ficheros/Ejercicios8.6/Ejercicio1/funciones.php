<?php 

#02-03-2019#

$fecha = "#".date("d-m-Y",strtotime("now"))."#";
echo $fecha ."<br>";


function existeFecha(string $fecha): bool{
    $fp = fopen("/var/www/html/EntornoServidor/files/mascotas.txt", "r");
    while (!feof($fp)) {
        $linea = fgets($fp);
        if($linea == $fecha){
            fclose($fp);
            return true;
        }
    }
    fclose($fp);

    return false;
}

$mascotas = [
    "pepe" => ["canario", 2],
    "luna" => ["perro", 4],
    "duque" => ["gato", 6]
];

function anadir(array $array,string $fecha){
    $existe = existeFecha($fecha);
    $fp = fopen("/var/www/html/EntornoServidor/files/mascotas.txt", "a+");
    if($existe){
        foreach ($array as $key => $value) {
            
        }
    }
}


?>
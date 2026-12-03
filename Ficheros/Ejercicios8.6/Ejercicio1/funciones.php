<?php

#02-03-2019#

$fecha = "#" . date("d-m-Y", strtotime("now")) . "#";
echo $fecha . "<br>";

function existeFecha(string $fecha): bool
{
    $fp = fopen("C:/Users/Juane/EntornoServidor/files/mascotas.txt", "r");
    while (!feof($fp)) {
        $linea = fgets($fp);
        if (trim($linea) == $fecha) {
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


function anadir(array $array, string $fecha)
{
    $existe = existeFecha($fecha);

    if ($existe) {

        $lectura = fopen("C:/Users/Juane/EntornoServidor/files/mascotas.txt", "r");
        $fp = fopen("C:/Users/Juane/EntornoServidor/files/mascotas.txt", "a");

        $bandera = true;

        while (!feof($lectura) && $bandera) {

            $linea = fgets($lectura);

            if ($linea !== false && trim($linea) == $fecha) {

                foreach ($array as $key => $value) {
                    fwrite($fp, $key . "-" . $value[0] . "-" . $value[1] . PHP_EOL);
                }

                $bandera = false;
            }
        }

        fclose($lectura);
        fclose($fp);

    } else {

        $fp = fopen("C:/Users/Juane/EntornoServidor/files/mascotas.txt", "a");

        fwrite($fp, $fecha . PHP_EOL);

        foreach ($array as $key => $value) {
            fwrite($fp, $key . "-" . $value[0] . "-" . $value[1] . PHP_EOL);
        }

        fclose($fp);
    }
}
anadir($mascotas, $fecha);

anadir($mascotas, "#03-12-2027#");
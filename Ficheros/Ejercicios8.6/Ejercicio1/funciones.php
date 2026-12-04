<?php

function existeFecha(string $fecha): bool
{
    $fp = fopen("/var/www/html/EntornoServidor/files/mascotas.txt", "r");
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

function anadir(array $array, string $fecha)
{
    $existe = existeFecha($fecha);

    if ($existe) {

        $lectura = fopen("/var/www/html/EntornoServidor/files/mascotas.txt", "r");
        $fp = fopen("/var/www/html/EntornoServidor/files/mascotas.txt", "a");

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

        $fp = fopen("/var/www/html/EntornoServidor/files/mascotas.txt", "a");

        fwrite($fp, $fecha . PHP_EOL);

        foreach ($array as $key => $value) {
            fwrite($fp, $key . "-" . $value[0] . "-" . $value[1] . PHP_EOL);
        }

        fclose($fp);
    }
}

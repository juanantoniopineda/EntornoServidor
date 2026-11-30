<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    // Iremos leyendo línea a línea del fichero.txt hasta llegar al fin (feof($fp))
    // fichero.txt tienen que estar en la misma carpeta que el fichero php
    // fichero.txt es un archivo de texto normal creado con notepad, por ejemplo.
    $fp = fopen("fichero.txt", "r");
    while (!feof($fp)) {
        $linea = fgets($fp);
        echo $linea . "<br />";
    }
    fclose($fp);
    ?>

</body>

</html>
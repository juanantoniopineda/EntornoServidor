<?php
require_once("Empleado.php");
session_start();

if (!isset($_SESSION["empleados"])) {
    $_SESSION["empleados"] = [];
}

if (isset($_REQUEST["enviar"])) {
    $empleado = new Empleado($_REQUEST["nombre"], $_REQUEST["sueldo"]);

    $_SESSION["empleados"][] = $empleado;
}

if (isset($_REQUEST["guardar"])) {
    $file = fopen("C:/Users/Juane/EntornoServidor/files/empleados.txt", "a");
    foreach ($_SESSION["empleados"] as $elto) {
        fwrite($file, $elto->getNombre() . ";" . $elto->getSueldo() . PHP_EOL);
    }
    fclose($file);
    $_SESSION["empleados"] = [];

    header("Location: index.php");
    exit;
}

if (isset($_REQUEST["cargar"])) {
    $file = fopen("C:/Users/Juane/EntornoServidor/files/empleados.txt", "r");
    
    while (!feof($file)) {
        $linea = fgets($file);

        if ($linea !== false) {
            $obj = explode(';', $linea);
            $e = new Empleado(trim($obj[0]), trim($obj[1]));
            $_SESSION["empleados"][] = $e;
        }
    }
    fclose($file);

    header("Location: index.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <form action="" method="post">
        Nombre: <input type="text" name="nombre" required><br>
        Sueldo: <input type="number" name="sueldo" required> <br><br>
        <input type="submit" name="enviar"> <br> <br>
    </form>

    <hr>
    <a href="listado.php">Listado de empleados</a>
    <hr>
    <form action="" method="post">
        <input type="submit" name="guardar" value="Guardar en txt"> <br>
        <input type="submit" name="cargar" value="Cargar en txt"> <br>
    </form>

</body>

</html>
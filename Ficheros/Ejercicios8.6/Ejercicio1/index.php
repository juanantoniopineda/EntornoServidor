<?php
session_start();
require_once("funciones.php");

if (!isset($_SESSION["mascotas"])) {
    $_SESSION["mascotas"] = [];
}

if (isset($_REQUEST["enviar"])) {
    $_SESSION["mascotas"][$_REQUEST["nombre"]] = [$_REQUEST["tipo"], $_REQUEST["edad"]];
}

if(isset($_REQUEST["grabar"])){
    $fecha = "#" . date("d-m-Y", strtotime("now")) . "#";
    anadir($_SESSION["mascotas"],$fecha);
    $_SESSION["mascotas"] = [];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<style>
    table {
        border-collapse: collapse;
        width: 400px;
    }

    th,
    td {
        border: 1px solid black;
        padding: 8px;
        text-align: center;
    }

    th {
        background-color: lightgray;
    }
</style>

<body>
    <h1>Añadir nueva mascota</h1>
    <form action="" method="post">
        <label for="nombre">Nombre de la mascota</label>
        <input type="text" name="nombre" required> <br>
        <label for="tipo">Tipo animal</label>
        <input type="text" name="tipo" required> <br>
        <label for="edad">Edad</label>
        <input type="number" name="edad" required> <br><br>
        <input type="submit" name="enviar" value="Agregar">
    </form>

    <?php if (count($_SESSION["mascotas"]) > 0) { ?>
        <h2>Mascotas añadidas</h2>
        <table>
            <tr>
                <th>Nombre</th>
                <th>Animal</th>
                <th>Edad</th>
            </tr>
            <?php foreach ($_SESSION["mascotas"] as $key => $value) { ?>
                <tr>
                    <td><?php echo $key; ?></td>
                    <td><?php echo $value[0] ?></td>
                    <td><?php echo $value[1] ?></td>
                </tr>
            <?php } ?>
        </table><br>
        <form action="" method="post">
            <input type="submit" name="grabar" value="Grabar">
        </form>
    <?php } else { ?>
        <h2>No hay mascotas añadidas</h2>
    <?php } ?>

</body>

</html>
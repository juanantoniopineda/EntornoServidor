<?php
require_once("Cubo.php");
session_start();

if (!isset($_SESSION["cubos"])) {
    $_SESSION["cubos"] = [];
}

if (isset($_REQUEST["crear"])) {
    $_SESSION["cubos"][] = new Cubo($_REQUEST["capacidad"], $_REQUEST["contenido"]);
    header("Location: index.php");
    exit;
}

if (isset($_REQUEST["verter"])) {
    
    $_SESSION["cubos"][$_REQUEST["origen"]]->verter($_SESSION["cubos"][$_REQUEST["destino"]]);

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

<style>
    table {
        border-collapse: collapse;
    }

    tr,
    th,
    td {
        border: 1px black solid;
        text-align: center;
    }
</style>

<body>
    <h1>Gestión de cubos</h1>
    <p>Crea cubos y transfiere su contenido entre ellos.</p>

    <h2>1. Crear un cubo</h2>
    <form action="" method="post">
        Capacidad (litros) <input type="number" name="capacidad" required> <br>
        Contenido inicial (litros) <input type="number" name="contenido" required> <br>
        <input type="submit" name="crear" value="Crear cubo">
    </form>

    <hr>

    <h2>2. Cubos creados</h2>
    <table>
        <tr>
            <th>Cubo</th>
            <th>Capacidad</th>
            <th>Contenido</th>
        </tr>
        <?php foreach ($_SESSION["cubos"] as $key => $value) { ?>
            <tr>
                <td>Cubo <?php echo $key + 1; ?></td>
                <td><?php echo $value->getCapacidad(); ?> L</td>
                <td><?php echo $value->getContenido(); ?> L</td>
            </tr>
        <?php } ?>
    </table>

    <h2>3. Verter contenido</h2>
    <form action="" method="POST">

        <label for="origen">Cubo origen:</label>
        <select name="origen" required>
            <option value="">Selecciona un cubo</option>
            <?php foreach ($_SESSION["cubos"] as $key => $value) { ?>
                <option value="<?php echo $key;?>">Cubo <?php  echo $key + 1;?></option>
            <?php } ?>
        </select>

        <br><br>

        <label for="destino">Cubo destino:</label>
        <select name="destino" required>
            <option value="">Selecciona un cubo</option>
            <?php foreach ($_SESSION["cubos"] as $key => $value) { ?>
                <option value="<?php echo $key;?>">Cubo <?php  echo $key + 1;?></option>
            <?php } ?>
        </select>

        <br><br>

        <input type="submit" name="verter" value="Verter contenido">

    </form>

</body>

</html>
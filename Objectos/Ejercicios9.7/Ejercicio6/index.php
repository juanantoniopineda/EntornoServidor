<?php
require_once("Vehiculo.php");
require_once("Bicicleta.php");
require_once("Coche.php");
session_start();
// session_destroy();

if (!isset($_SESSION["vehiculos"])) {
    $_SESSION["vehiculos"] = [];
}

if (isset($_REQUEST["crearBicicleta"])) {
    $_SESSION["vehiculos"][] = new Bicicleta($_REQUEST["tipo"]);

    header("Location: index.php");
    exit;
}

if (isset($_REQUEST["crearCoche"])) {
    $_SESSION["vehiculos"][] = new Coche($_REQUEST["marca"], $_REQUEST["modelo"]);

    header("Location: index.php");
    exit;
}

if(isset($_REQUEST["anadir"])){

    $_SESSION["vehiculos"][$_REQUEST["id"]]->recorre($_REQUEST["cantidad"]);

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
    <h1>Gestión de vehiculos</h1>
    <p>Vehiculos creado <?php echo Vehiculo::getVehiculosCreados() ?></p>
    <p>kilometros totales <?php echo Vehiculo::getKmTotales() ?></p>
    <hr>

    <h2>Crear bicicleta</h2>

    <form action="" method="post">

        <label for="tipo">Tipo:</label>
        <input type="text" name="tipo" required>

        <input type="submit" name="crearBicicleta" value="Crear bicicleta">

    </form>

    <hr>

    <h2>Crear coche</h2>

    <form action="" method="post">

        <label for="marca">Marca:</label>
        <input type="text" name="marca" required>

        <label for="modelo">Modelo:</label>
        <input type="text" name="modelo" required>

        <input type="submit" name="crearCoche" value="Crear coche">

    </form>

    <hr>

    <h1>Vehículos</h1>

    <table border="1">
        <tr>
            <th>Vehículo</th>
            <th>Km recorridos</th>
            <th>Añadir km</th>
        </tr>

        <?php foreach ($_SESSION["vehiculos"] as $key => $vehiculo) { ?>

            <tr>
                <?php if ($vehiculo instanceof Bicicleta) { ?>
                    <td>Bicicleta - <?php echo $vehiculo->getTipo(); ?></td>
                <?php } else if ($vehiculo instanceof Coche) { ?>
                    <td>Coche - <?php echo $vehiculo->getMarca() . " " . $vehiculo->getModelo(); ?></td>
                <?php } ?>

                <td><?php echo $vehiculo->getKmRecorridos(); ?> km</td>
                <td>
                    <form action="" method="post">
                        <input type="number" name="cantidad">
                        <input type="hidden" name="id" value="<?php echo $key;?>">
                        <input type="submit" name="anadir" value="Enviar">
                    </form>
                </td>
            </tr>

        <?php } ?>

    </table>

    <hr>
</body>

</html>
<?php
require_once("Empleado.php");
session_start();

if (isset($_REQUEST["subir"])) {
    $nombre = $_REQUEST["nombre"];

    foreach ($_SESSION["empleados"] as $elto) {
        if ($elto->getNombre() == $nombre) {
            $elto->asigna($nombre, 100);
        }
    }

    header("Location: listado.php");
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

</style>

<body>

    <table>
        <tr>
            <th>Nombre</th>
            <th>Sueldo</th>
            <th>Añadir</th>
        </tr>
        <?php foreach ($_SESSION["empleados"] as $elto) { ?>
            <tr>
                <td><?php echo $elto->getNombre(); ?></td>
                <td><?php echo $elto->getSueldo(); ?></td>
                <td>
                    <form action="" method="post">
                        <input type="hidden" name="nombre" value="<?php echo $elto->getNombre(); ?>">
                        <input type="submit" value="Añadir 100€" name="subir">
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
    <a href="index.php">Volver</a>
</body>

</html>
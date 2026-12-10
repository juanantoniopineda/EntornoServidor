
<?php
require_once("Menu.php");
session_start();

if (!isset($_SESSION["menus"])) {
    $_SESSION["menus"] = [];
}

if (isset($_REQUEST["crear"])) {

    $nombre = $_REQUEST["nombre"];

    $menu = new Menu($nombre);

    $_SESSION["menus"][] = $menu;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de menús</title>
</head>

<body>

    <h1>Gestor de menús</h1>

    <h2>Crear menú</h2>

    <form action="index.php" method="post">

        Nombre:
        <input type="text" name="nombre" required>

        <input type="submit" name="crear" value="Crear menú">

    </form>

    <hr>

    <h2>Seleccionar menú</h2>

    <form action="index.php" method="post">

        <select name="menu" required>

            <?php
            foreach ($_SESSION["menus"] as $posicion => $elto) {
                echo "<option value='$posicion'>";
                echo $elto->getNombre();
                echo "</option>";
            }
            ?>

        </select>

        <input type="submit" name="seleccionar" value="Seleccionar">

    </form>

</body>

</html>

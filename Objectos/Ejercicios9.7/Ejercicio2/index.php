<?php
require_once("Menu.php");
session_start();

if (!isset($_SESSION["menus"])) {
    $_SESSION["menus"] = [];
}

if (!isset($_SESSION["menuSeleccionado"])) {
    $_SESSION["menuSeleccionado"] = null;
}

if (isset($_REQUEST["seleccionar"])) {
    $_SESSION["menuSeleccionado"] = $_REQUEST["menu"];
}

if (isset($_REQUEST["crear"])) {

    $nombre = $_REQUEST["nombre"];

    $menu = new Menu($nombre);

    $_SESSION["menus"][] = $menu;
}

if (isset($_REQUEST["guardar"])) {
    $_SESSION["menus"][$_SESSION["menuSeleccionado"]]->anadirElemento($_REQUEST["titulo"], $_REQUEST["enlace"]);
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

    <?php if ($_SESSION["menuSeleccionado"] != null) { ?>

        <h2>
            Añade información para
            <?php echo $_SESSION["menus"][$_SESSION["menuSeleccionado"]]->getNombre(); ?>
        </h2>

        <form action="" method="post">
            Titulo: <input type="text" name="titulo" required> <br>
            Enlace: <input type="text" name="enlace" required> <br>
            <input type="submit" name="guardar" value="Enviar">
        </form>

        <form action="" method="post">
            <input type="submit" name="horizontal" value="horizontal">
            <input type="submit" name="vertical" value="vertical">
        </form>

        <?php
        if (isset($_REQUEST["horizontal"])) {
            echo $_SESSION["menus"][$_SESSION["menuSeleccionado"]]->mostrarHorizontal();
        }

        if (isset($_REQUEST["vertical"])) {
            echo $_SESSION["menus"][$_SESSION["menuSeleccionado"]]->mostrarVertical();
        }
        ?>

    <?php } ?>

</body>

</html>
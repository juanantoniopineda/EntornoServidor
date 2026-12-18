<?php
session_start();


if (isset($_SESSION["logueado"])) {
    $_SESSION["logueado"] = "";
}

$error = true;

if (isset($_REQUEST["aceptar"])) {

    if (isset($_REQUEST["recordar"])) {
        $datos = $_REQUEST["usuario"] . ";" . $_REQUEST["contra"];
        setcookie("guardar", $datos, time() + 30 * 24 * 3600);
    } else {
        setcookie("guardar", "", time() - 3600);
    }

    //Acceso al login
    $econtrado = false;
    $fp = fopen("usuarios.dat", "r");
    while (!feof($fp) && !($econtrado)) {
        $linea = fgets($fp);
        $array = explode(";", trim($linea));
        if ($array[0] == $_REQUEST["usuario"] && $array[1] == $_REQUEST["contra"]) {
            $econtrado = true;
            $_SESSION["logueado"] = $array[0];
        }
    }
    fclose($fp);

    if ($econtrado) {
        header("Location:principal.php");
    } else {
        $error = false;
    }
}

$checked = false;

if (isset($_COOKIE["guardar"])) {
    $checked = true;
    $datosCookie = explode(";", $_COOKIE["guardar"]);
}else{
    $checked = false;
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
    body {
        text-align: center;
    }
</style>

<body>
    <h1>MASQUENOTAS</h1>
    <h2>Tus notas siempre accesibles en cualquier lugar</h2>
    <hr>
    <h1>Inicie sesion para acceder a su panel de notas</h1>

    <form action="" method="post">
        USUARIO:<input type="text" name="usuario" required value="<?= $datosCookie[0] ?? '' ?>"><br>

        CONTRASEÑA:<input type="password" name="contra" required value="<?= $datosCookie[1] ?? '' ?>"><br>

        Recordar contraseña <input type="checkbox" <?= $checked ? 'checked' : '' ?> name="recordar"><br>

        <input type="submit" name="aceptar" value="ACEPTAR">
    </form>

    <?php if (!$error) { ?>
        <p style="color: red;">usuario o contraseña incorrectos!!!</p>
    <?php } ?>
    <hr>

    <form action="registrar.php" method="post">
        <h2>¿Todavia no tienes cuenta? Registrate, es gratis</h2>
        <input type="submit" value="REGISTRAR">
    </form>
    <hr>
</body>

</html>
<?php 

if(isset($_REQUEST["registrar"])){
    $fp = fopen("usuarios.dat", "a");
    fputs($fp, $_REQUEST["usuarioReg"] . ";". $_REQUEST["contraReg"]. PHP_EOL);
    fclose($fp);
    header("Location:index.php");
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
    <h1>REGISTRO DE UNA NUEVA CUENTA DE USUARIO</h1>
    <h2>Introduzca los datos para registrar la cuenta</h2>
    <form action="" method="post">
        USUARIO: <input type="text" name="usuarioReg" required> <br>
        CONTRASEÑA: <input type="password" name="contraReg" required> <br>
        <input type="submit" name="registrar" value="ACEPTAR">
    </form>
</body>
</html>
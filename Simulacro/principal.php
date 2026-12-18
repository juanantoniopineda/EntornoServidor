<?php 
include_once("Nota.php");
session_start();
// unset($_SESSION["notas"]);
if(!isset($_SESSION["logueado"])){
    header("Location:index.php");
}

if(isset($_REQUEST["cerrar"])){
    unset($_SESSION["logueado"]);
    header("Location:index.php");
}

if(!isset($_SESSION["notas"])){
    $_SESSION["notas"] = [];
}


if(isset($_REQUEST["enviar"])){
    $_SESSION["notas"][$_SESSION["logueado"]][] = new Nota($_REQUEST["titulo"],$_REQUEST["texto"]);
    $_SESSION["ultima"] = Nota::getUltima();
    $_SESSION["fecha"] = Nota::getFecha();
    header("Location:principal.php");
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
    <h1>Panel de notas del usuario <?php echo $_SESSION["logueado"];?></h1>
    <p>Ultima nota creada <?= $_SESSION["ultima"] ?? "" ?></p>
    <p>Fecha <?= isset($_SESSION["fecha"]) ? date("d/m/Y H:i:s", $_SESSION["fecha"]) : "" ?></p>

    <table border="1">
        <tr>
            <th>Titulo</th>
            <th>Fecha</th>
            <th>Hora</th>
        </tr>
        <?php foreach ($_SESSION["notas"] as $usuario => $notas) {?>
            <?php if($usuario == $_SESSION["logueado"]){?>
                <?php for ($i=0; $i < count($notas); $i++) { ?>
                    <tr>
                    <td><a href="principal.php?numNota=<?php echo $i;?>"><?php echo $notas[$i]->getTitulo()?></a></td>
                    <td><?php echo date("d/m/Y",$notas[$i]->getCreacion())?></td>
                    <td><?php echo date("H:i:s",$notas[$i]->getCreacion())?></td>
                    </tr>
                <?php }?>
            <?php }?>
        <?php }?>
    </table>

    <?php if(isset($_REQUEST["numNota"])){?>
        <?php foreach ($_SESSION["notas"] as $usuario => $notas) {?>
            <?php if($usuario == $_SESSION["logueado"]){?>
                <p><?php echo $notas[$_REQUEST["numNota"]]->getTexto();?></p>
            <?php }?>
        <?php }?>
    <?php }?>

    <h2>Añadir nota nueva</h2>

    <form action="" method="post">
        TITULO: <input type="text" name="titulo" required> <br>
        TEXTO: <textarea name="texto" required></textarea> <br>
        <input type="submit" name="enviar" value="AÑADIR"> <br> <br>
    </form>

    <form action="" method="post">
        <input type="submit" value="CERRAR SESION" name="cerrar">
    </form>
</body>
</html>
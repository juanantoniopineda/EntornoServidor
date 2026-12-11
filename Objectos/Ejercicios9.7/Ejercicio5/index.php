<?php

require_once("Gato.php");
require_once("Perro.php");
require_once("Canario.php");
require_once("Pinguino.php");
require_once("Lagarto.php");

$gato = new Gato("Michi", 3);
$perro = new Perro("Toby", 5);
$canario = new Canario("Piolin", 1);
$pinguino = new Pinguino("Pingu", 4);
$lagarto = new Lagarto("Dino", 2);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Animales</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eeeeee;
        }

        h1 {
            text-align: center;
        }

        h2 {
            color: #2878c8;
        }

        .contenedor {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .animal {
            background-color: white;
            border: 1px solid #cccccc;
            border-radius: 10px;
            padding: 15px;
            width: 250px;
        }
    </style>
</head>

<body>

    <h1>Mis animales</h1>

    <div class="contenedor">

        <div class="animal">
            <h2>Gato</h2>

            <p><?php echo $gato->mostrarInformacion(); ?></p>
            <p><?php echo $gato->comer(); ?></p>
            <p><?php echo $gato->dormir(); ?></p>
            <p><?php echo $gato->amamantar(); ?></p>
            <p><?php echo $gato->maullar(); ?></p>
            <p><?php echo $gato->ronronear(); ?></p>
            <p><?php echo $gato->arañar(); ?></p>
        </div>

        <div class="animal">
            <h2>Perro</h2>

            <p><?php echo $perro->mostrarInformacion(); ?></p>
            <p><?php echo $perro->comer(); ?></p>
            <p><?php echo $perro->dormir(); ?></p>
            <p><?php echo $perro->caminar(); ?></p>
            <p><?php echo $perro->ladrar(); ?></p>
            <p><?php echo $perro->moverCola(); ?></p>
            <p><?php echo $perro->buscarPelota(); ?></p>
        </div>

        <div class="animal">
            <h2>Canario</h2>

            <p><?php echo $canario->mostrarInformacion(); ?></p>
            <p><?php echo $canario->comer(); ?></p>
            <p><?php echo $canario->dormir(); ?></p>
            <p><?php echo $canario->volar(); ?></p>
            <p><?php echo $canario->cantar(); ?></p>
            <p><?php echo $canario->ponerHuevos(); ?></p>
        </div>

        <div class="animal">
            <h2>Pingüino</h2>

            <p><?php echo $pinguino->mostrarInformacion(); ?></p>
            <p><?php echo $pinguino->comer(); ?></p>
            <p><?php echo $pinguino->dormir(); ?></p>
            <p><?php echo $pinguino->volar(); ?></p>
            <p><?php echo $pinguino->nadar(); ?></p>
            <p><?php echo $pinguino->pescar(); ?></p>
        </div>

        <div class="animal">
            <h2>Lagarto</h2>

            <p><?php echo $lagarto->mostrarInformacion(); ?></p>
            <p><?php echo $lagarto->comer(); ?></p>
            <p><?php echo $lagarto->dormir(); ?></p>
            <p><?php echo $lagarto->tomarSol(); ?></p>
            <p><?php echo $lagarto->mudarPiel(); ?></p>
            <p><?php echo $lagarto->arrastrarse(); ?></p>
        </div>

    </div>

</body>
</html>
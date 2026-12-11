<?php

require_once("Mamifero.php");

class Gato extends Mamifero {

    public function maullar() {
        return $this->getNombre() . " está maullando: ¡Miau!";
    }

    public function ronronear() {
        return $this->getNombre() . " está ronroneando.";
    }

    public function arañar() {
        return $this->getNombre() . " está arañando.";
    }
}
?>
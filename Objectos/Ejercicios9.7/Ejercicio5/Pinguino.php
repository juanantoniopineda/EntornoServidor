<?php

require_once("Ave.php");

class Pinguino extends Ave {

    public function volar() {
        return $this->getNombre() . " no puede volar.";
    }

    public function nadar() {
        return $this->getNombre() . " está nadando.";
    }

    public function deslizarse() {
        return $this->getNombre() . " está deslizándose por el hielo.";
    }

    public function pescar() {
        return $this->getNombre() . " está pescando.";
    }
}
?>
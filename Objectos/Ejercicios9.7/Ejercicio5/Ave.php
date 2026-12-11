<?php

require_once("Animal.php");

class Ave extends Animal {

    public function volar() {
        return $this->getNombre() . " está volando.";
    }

    public function ponerHuevos() {
        return $this->getNombre() . " ha puesto un huevo.";
    }

    public function extenderAlas() {
        return $this->getNombre() . " está extendiendo sus alas.";
    }
}
?>
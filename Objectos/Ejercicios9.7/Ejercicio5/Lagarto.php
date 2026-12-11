<?php

require_once("Animal.php");

class Lagarto extends Animal {

    public function tomarSol() {
        return $this->getNombre() . " está tomando el sol.";
    }

    public function mudarPiel() {
        return $this->getNombre() . " está mudando la piel.";
    }

    public function arrastrarse() {
        return $this->getNombre() . " se está arrastrando.";
    }
}
?>
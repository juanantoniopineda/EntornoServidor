<?php

require_once("Ave.php");

class Canario extends Ave {

    public function cantar() {
        return $this->getNombre() . " está cantando.";
    }

    public function saltar() {
        return $this->getNombre() . " está saltando.";
    }

    public function picotear() {
        return $this->getNombre() . " está picoteando.";
    }
}
?>
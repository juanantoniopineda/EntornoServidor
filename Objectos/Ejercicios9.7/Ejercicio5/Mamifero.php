<?php

require_once("Animal.php");

class Mamifero extends Animal {

    public function amamantar() {
        return $this->getNombre() . " está amamantando a sus crías.";
    }

    public function caminar() {
        return $this->getNombre() . " está caminando.";
    }

    public function tenerPelo() {
        return $this->getNombre() . " tiene pelo.";
    }
}
?>
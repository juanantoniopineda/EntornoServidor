<?php

require_once("Mamifero.php");

class Perro extends Mamifero {

    public function ladrar() {
        return $this->getNombre() . " está ladrando: ¡Guau!";
    }

    public function moverCola() {
        return $this->getNombre() . " está moviendo la cola.";
    }

    public function buscarPelota() {
        return $this->getNombre() . " está buscando la pelota.";
    }
}
?>
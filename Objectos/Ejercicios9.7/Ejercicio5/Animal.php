<?php

class Animal {
    private $nombre;
    private $edad;

    public function __construct($nombre, $edad) {
        $this->nombre = $nombre;
        $this->edad = $edad;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getEdad() {
        return $this->edad;
    }

    public function comer() {
        return $this->nombre . " está comiendo.";
    }

    public function dormir() {
        return $this->nombre . " está durmiendo.";
    }

    public function mostrarInformacion() {
        return "Nombre: " . $this->nombre . " - Edad: " . $this->edad . " años.";
    }
}
?>
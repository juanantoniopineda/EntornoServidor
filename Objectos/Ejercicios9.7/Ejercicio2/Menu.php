
<?php

class Menu {

    private $nombre;
    private $titulo = [];
    private $enlace = [];

    public function __construct($nombre) {
        $this->nombre = $nombre;
    }

    public function getNombre() {
        return $this->nombre;
    }

}

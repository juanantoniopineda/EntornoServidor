<?php 
require_once("Vehiculo.php");
class Coche extends Vehiculo{
    
    private $marca;
    private $modelo;

    public function __construct($marca, $modelo) {
        parent::__construct();
        $this->marca = $marca;
        $this->modelo = $modelo;
    }

    public function quemarRueda(){
        return "Estoy quemando rueda";
    }

    public function getMarca(){
        return $this->marca;
    }

    public function getModelo(){
        return $this->modelo;
    }

}

?>
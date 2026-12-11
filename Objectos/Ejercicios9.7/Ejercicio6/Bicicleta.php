<?php 
require_once("Vehiculo.php");
class Bicicleta extends Vehiculo{
    private $tipo;

    public function __construct($tipo) {
        parent::__construct();
        $this->tipo = $tipo;
    }

    public function hacerCaballito(){
        return "Hago un caballito";
    }

    public function getTipo(){
        return $this->tipo;
    }

}

?>
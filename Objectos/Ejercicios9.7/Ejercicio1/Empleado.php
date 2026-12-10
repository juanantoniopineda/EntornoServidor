<?php 

class Empleado{
    private $nombre;
    private $sueldo;

    public function __construct($nom,$suel){
        $this->nombre = $nom;
        $this->sueldo = $suel;
    }

    public function asigna($nombre, $sueldo){
        if($nombre == $this->nombre){
            $this->sueldo += $sueldo;
        }
    }

    public function mostrarSueldo(){
        if($this->sueldo >= 3000){
            echo $this->nombre. " tiene que pagar impuestos";
        }else{
            echo $this->nombre. " no tiene que pagar impuestos";
        }
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getSueldo() {
        return $this->sueldo;
    }

}



?>
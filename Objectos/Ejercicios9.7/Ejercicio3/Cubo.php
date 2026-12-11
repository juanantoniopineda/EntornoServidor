<?php 
class Cubo{
    private $capacidad;
    private $contenido;

    public function __construct($cap,$cont){
        $this->capacidad = $cap;
        $this->contenido = $cont;
    }

    public function getCapacidad() {
        return $this->capacidad;
    }

    public function getContenido() {
        return $this->contenido;
    }

    public function setCapacidad($capacidad) {
        $this->capacidad = $capacidad;
    }

    public function setContenido($contenido) {
        $this->contenido = $contenido;
    }

    public function verter($destino) {
        if($this->getContenido() !=0){
            $libre = $destino->getCapacidad()-$destino->getContenido();
            if($this->getContenido()>= $libre){
                $origenFinal = $this->getContenido()-$libre;
                $destino->setContenido($libre+$destino->getContenido());
                $this->setContenido($origenFinal);
            }else{
                $destino->setContenido($this->getContenido() + $destino->getContenido());
                $this->setContenido(0);
            }
        }
    }
}

?>
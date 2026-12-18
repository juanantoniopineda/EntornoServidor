<?php

class Nota
{
    private $titulo;
    private $texto;
    private $creacion;

    private static $ultima = "";
    private static $fecha = 0;

    public function __construct($ti, $tex)
    {
        $this->titulo = $ti;
        $this->texto = $tex;
        $this->creacion = time();

        self::$ultima = $this->titulo;
        self::$fecha = $this->creacion;
    }

    public function getTitulo() {
        return $this->titulo;
    }

    public function getTexto() {
        return $this->texto;
    }

    public function getCreacion() {
        return $this->creacion;
    }

    public static function getUltima() {
        return self::$ultima;
    }

    public static function getFecha() {
        return self::$fecha;
    }

}

?>

<?php

class Menu
{

    private $nombre;
    private $titulo = [];
    private $enlace = [];

    public function __construct($nombre)
    {
        $this->nombre = $nombre;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function anadirElemento($ti, $en)
    {
        $this->titulo[] = $ti;
        $this->enlace[] = $en;
    }

    public function mostrarHorizontal()
    {
        $cadena = "";

        for ($i = 0; $i < count($this->titulo); $i++) {
            $cadena .= "<a href='" . $this->enlace[$i] . "'>" . $this->titulo[$i] . "</a> | ";
        }

        return $cadena;
    }

    public function mostrarVertical()
    {
        $cadena = "";

        for ($i = 0; $i < count($this->titulo); $i++) {
            $cadena .= "<a href='" . $this->enlace[$i] . "'>" . $this->titulo[$i] . "</a><br>";
        }

        return $cadena;
    }

    public function __toString()
    {
        $cadena = "Menu: " . $this->nombre . "\n";

        for ($i = 0; $i < count($this->titulo); $i++) {
            $cadena .= "Titulo: " . $this->titulo[$i] . "\n";
            $cadena .= "Enlace: " . $this->enlace[$i] . "\n";
        }

        return $cadena;
    }
}
?>
<?php
class Factura
{
    const IVA = 0.21;

    private $importeBase;
    private $fecha;
    private $estado;
    private $productos = [];

    public function __construct($fecha, $estado)
    {
        $this->fecha = $fecha;
        $this->estado = $estado;
        $this->importeBase = 0;
        $this->productos = [];
    }

    public function getFecha()
    {
        return $this->fecha;
    }

    public function setFechad($fecha)
    {
        $this->fecha = $fecha;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    public function getImporteBase()
    {
        return $this->importeBase;
    }

    public function anadeProducto($nombre, $precio, $cantidad)
    {
        $this->productos[] = ["nombre" => $nombre, "precio" => $precio, "cantidad" => $cantidad];
        $this->importeBase += ($precio * $cantidad);
    }

    public function imprimeFactura()
    {   

        $iva= $this->getImporteBase()*self::IVA;

        $cadena = "<h1>Factura</h1>";
        $cadena .= "<p>Fecha: " . $this->getFecha() . "</p>";
        $cadena .= "<hr>";
        $cadena .= "<table>";
        $cadena .= "<tr><th>Producto</th><th>Precio</th><th>Cantidad</th></tr>";
        foreach ($this->productos as $key => $value) {
            $cadena .= "<tr><td>". $value["nombre"] ."</td> <td>". $value["precio"] ."</td> <td>". $value["cantidad"] ."</td></tr>";
        }
        $cadena .= "</table>";
        $cadena .= "<hr>";
        $cadena .= "<p>Importe base ". $this->getImporteBase() ."€</p>";
        $cadena .= "<p>IVA (21%) ". $iva ."€</p>";
        $cadena .= "<hr>";
        $cadena .= "<p>TOTAL ". ($this->getImporteBase()+$iva) ."€</p>";

        return $cadena;

    }
}
?>

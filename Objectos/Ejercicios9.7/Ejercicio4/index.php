
<?php
require_once("Factura.php");

// Crear una factura
$factura = new Factura("11/12/2026", "pendiente");

// Añadir productos
$factura->anadeProducto("Teclado", 25, 2);
$factura->anadeProducto("Ratón", 15, 3);
$factura->anadeProducto("Monitor", 100, 1);
$factura->anadeProducto("Alfombrilla", 10, 2);

// Imprimir factura
echo $factura->imprimeFactura();

?>

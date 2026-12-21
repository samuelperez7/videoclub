<?php
class Soporte {
    public $titulo;
    protected $numero;
    private $precio;

    // IVA del 21 %
    private static $IVA = 0.21;

    // Constructor
    public function __construct($titulo, $numero, $precio) {
        $this->titulo = $titulo;
        $this->numero = $numero;
        $this->precio = $precio;
    }

    // Devuelve el precio sin IVA
    public function getPrecio() {
        return $this->precio;
    }

    // Devuelve el precio con IVA
    public function getPrecioConIVA() {
        return $this->precio * (1 + self::$IVA);
    }

    // Devuelve el número
    public function getNumero() {
        return $this->numero;
    }

    // Muestra un resumen del soporte
    public function muestraResumen() {
        echo "<br>Título: " . $this->titulo;
        echo "<br>Número: " . $this->numero;
        echo "<br>Precio: " . $this->getPrecio() . " euros";
    }
}
?>

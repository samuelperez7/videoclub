<?php

require_once "Resumible.php";

class Soporte implements Resumible{
    public string $titulo;
    protected int $numero;
    private float $precio;

    // IVA del 21 %
    private static float $IVA = 0.21;

    // Constructor
    public function __construct(string $titulo, int $numero, float $precio) {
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
    public function muestraResumen():void {
        echo "<br>Título: " . $this->titulo;
        echo "<br>Número: " . $this->numero;
        echo "<br>Precio: " . $this->getPrecio() . " euros";
    }
}
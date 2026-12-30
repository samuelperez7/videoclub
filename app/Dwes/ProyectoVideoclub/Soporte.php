<?php
namespace Dwes\ProyectoVideoclub;

// Es abstracta porque un "soporte" genérico no existe en el videoclub: solo existen
// cintas, dvds y juegos. Así PHP impide hacer new Soporte(...) y la clase solo sirve
// como base común para sus hijos.
// Los hijos no necesitan poner "implements Resumible": lo heredan de Soporte.
abstract class Soporte implements Resumible{
    public string $titulo;
    public bool $alquilado = false; // true mientras lo tenga alquilado algún cliente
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
        echo "<br>" . $this->titulo;
        echo "<br>" . $this->getPrecio() . " € (IVA no incluido)";
    }
}
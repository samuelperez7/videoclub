<?php
namespace Dwes\ProyectoVideoclub;

include_once "Soporte.php";
include_once "CintaVideo.php";
include_once "Dvd.php";
include_once "Juego.php";
include_once "Cliente.php";

class Videoclub
{
    private string $nombre;
    private array $productos = [];
    private int $numProductos = 0;
    private array $socios = [];
    private int $numSocios = 0;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    private function incluirProducto(Soporte $producto): void
    {
        $this->productos[] = $producto;
        $this->numProductos++;
        echo "<br>Incluido soporte {$producto->getNumero()}";
    }

    public function incluirCintaVideo(string $titulo, float $precio, int $duracion): void
    {
        $numero = $this->numProductos;
        $this->incluirProducto(new CintaVideo($titulo, $numero, $precio, $duracion));
    }

    public function incluirDvd(string $titulo, float $precio, string $idiomas, string $formatoPantalla): void
    {
        $numero = $this->numProductos;
        $this->incluirProducto(new Dvd($titulo, $numero, $precio, $idiomas, $formatoPantalla));
    }

    public function incluirJuego(
        string $titulo,
        float $precio,
        string $consola,
        int $minNumJugadores,
        int $maxNumJugadores
    ): void {
        $numero = $this->numProductos;
        $this->incluirProducto(new Juego($titulo, $numero, $precio, $consola, $minNumJugadores, $maxNumJugadores));
    }

    public function incluirSocio(string $nombre, int $maxAlquilerConcurrente = 3): void
    {
        $numero = $this->numSocios;
        $this->socios[] = new Cliente($nombre, $numero, $maxAlquilerConcurrente);
        $this->numSocios++;
        echo "<br>Incluido socio {$numero}";
    }

    public function listarProductos(): void
    {
        echo "<br><h3>Productos en {$this->nombre} ({$this->numProductos})</h3>";
        foreach ($this->productos as $i => $producto) {
            echo "<br><br>" . ($i + 1) . ".-";
            $producto->muestraResumen();
        }
    }

    public function listarSocios(): void
    {
        echo "<br><h3>Socios en {$this->nombre} ({$this->numSocios})</h3>";
        foreach ($this->socios as $i => $socio) {
            echo "<br><br>" . ($i + 1) . ".-";
            $socio->muestraResumen();
        }
    }

    // Devuelve el propio videoclub ($this) para poder encadenar llamadas
    public function alquilaSocioProducto(int $numeroCliente, int $numeroSoporte): self
    {
        $socio = $this->buscarSocio($numeroCliente);
        $producto = $this->buscarProducto($numeroSoporte);

        if ($socio === null || $producto === null) {
            echo "<br>No se ha podido realizar el alquiler: socio o producto inexistente.";
            return $this;
        }

        $socio->alquilar($producto);
        return $this;
    }

    private function buscarSocio(int $numeroCliente): ?Cliente
    {
        foreach ($this->socios as $socio) {
            if ($socio->getNumero() === $numeroCliente) {
                return $socio;
            }
        }
        return null;
    }

    private function buscarProducto(int $numeroSoporte): ?Soporte
    {
        foreach ($this->productos as $producto) {
            if ($producto->getNumero() === $numeroSoporte) {
                return $producto;
            }
        }
        return null;
    }
}
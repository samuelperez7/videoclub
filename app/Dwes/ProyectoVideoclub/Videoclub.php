<?php
namespace Dwes\ProyectoVideoclub;

use Dwes\ProyectoVideoclub\Util\ClienteNoEncontradoException;
use Dwes\ProyectoVideoclub\Util\CupoSuperadoException;
use Dwes\ProyectoVideoclub\Util\SoporteNoEncontradoException;
use Dwes\ProyectoVideoclub\Util\SoporteYaAlquiladoException;
use Dwes\ProyectoVideoclub\Util\VideoclubException;

class Videoclub
{
    private string $nombre;
    private array $productos = [];
    private int $numProductos = 0;
    private array $socios = [];
    private int $numSocios = 0;
    private int $numProductosAlquilados = 0; // alquilados ahora mismo: sube al alquilar y baja al devolver
    private int $numTotalAlquileres = 0;     // todos los alquileres realizados: nunca baja

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    // Getters
    public function getNumProductosAlquilados(): int
    {
        return $this->numProductosAlquilados;
    }

    public function getNumTotalAlquileres(): int
    {
        return $this->numTotalAlquileres;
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
        try {
            $socio = $this->buscarSocio($numeroCliente);
            $producto = $this->buscarProducto($numeroSoporte);
            $this->registrarAlquiler($socio, $producto);
        } catch (VideoclubException $e) {
            // Al ser la clase madre, captura cualquiera de las excepciones de la aplicación
            echo "<br><br>" . $e->getMessage();
        }

        return $this;
    }

    // Alquila varios productos a un socio: o se alquilan todos o no se alquila ninguno
    public function alquilarSocioProductos(int $numSocio, array $numerosProductos): self
    {
        try {
            $socio = $this->buscarSocio($numSocio);

            // Primero comprobamos todo, sin alquilar nada todavía
            $productos = [];
            foreach (array_unique($numerosProductos) as $numeroProducto) {
                $producto = $this->buscarProducto($numeroProducto);
                if ($producto->alquilado) {
                    throw new SoporteYaAlquiladoException("El soporte {$producto->titulo} no está disponible. No se ha alquilado ninguno");
                }
                $productos[] = $producto;
            }

            if (count($productos) > $socio->getCupoDisponible()) {
                throw new CupoSuperadoException("El socio {$socio->nombre} solo puede alquilar {$socio->getCupoDisponible()} más. No se ha alquilado ninguno");
            }

            // Si hemos llegado hasta aquí, se pueden alquilar todos
            foreach ($productos as $producto) {
                $this->registrarAlquiler($socio, $producto);
            }
        } catch (VideoclubException $e) {
            echo "<br><br>" . $e->getMessage();
        }

        return $this;
    }

    public function devolverSocioProducto(int $numSocio, int $numeroProducto): self
    {
        try {
            $this->buscarSocio($numSocio)->devolver($numeroProducto);
            $this->numProductosAlquilados--;
        } catch (VideoclubException $e) {
            echo "<br><br>" . $e->getMessage();
        }

        return $this;
    }

    // Devuelve varios productos. Si uno falla, se informa y se sigue con los demás
    public function devolverSocioProductos(int $numSocio, array $numerosProductos): self
    {
        foreach ($numerosProductos as $numeroProducto) {
            $this->devolverSocioProducto($numSocio, $numeroProducto);
        }

        return $this;
    }

    // Alquila y actualiza los contadores. Si alquilar() lanza una excepción, no se cuenta
    private function registrarAlquiler(Cliente $socio, Soporte $producto): void
    {
        $socio->alquilar($producto);
        $this->numProductosAlquilados++;
        $this->numTotalAlquileres++;
    }

    private function buscarSocio(int $numeroCliente): Cliente
    {
        foreach ($this->socios as $socio) {
            if ($socio->getNumero() === $numeroCliente) {
                return $socio;
            }
        }
        throw new ClienteNoEncontradoException("No existe el socio {$numeroCliente} en el videoclub");
    }

    private function buscarProducto(int $numeroSoporte): Soporte
    {
        foreach ($this->productos as $producto) {
            if ($producto->getNumero() === $numeroSoporte) {
                return $producto;
            }
        }
        throw new SoporteNoEncontradoException("No existe el soporte {$numeroSoporte} en el videoclub");
    }
}
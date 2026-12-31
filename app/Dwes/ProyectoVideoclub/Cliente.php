<?php
namespace Dwes\ProyectoVideoclub;

use Dwes\ProyectoVideoclub\Util\CupoSuperadoException;
use Dwes\ProyectoVideoclub\Util\SoporteNoEncontradoException;
use Dwes\ProyectoVideoclub\Util\SoporteYaAlquiladoException;

class Cliente
{
    public string $nombre;
    private int $numero;
    private array $soportesAlquilados = [];
    private int $numSoportesAlquilados = 0;
    private int $maxAlquilerConcurrente;

    public function __construct(string $nombre, int $numero, int $maxAlquilerConcurrente = 3)
    {
        $this->nombre = $nombre;
        $this->numero = $numero;
        $this->maxAlquilerConcurrente = $maxAlquilerConcurrente;
    }

    // Getters y setters
    public function getNumero(): int
    {
        return $this->numero;
    }
    public function setNumero(int $numero): void
    {
        $this->numero = $numero;
    }
    public function getNumSoportesAlquilados(): int
    {
        return $this->numSoportesAlquilados;
    }

    // Cuántos soportes más puede alquilar ahora mismo
    public function getCupoDisponible(): int
    {
        return $this->maxAlquilerConcurrente - count($this->soportesAlquilados);
    }

    // Metodos
    // Devuelve el propio cliente ($this) para poder encadenar llamadas.
    // Si no se puede alquilar lanza una excepción, que captura quien llame al método
    public function alquilar(Soporte $s): self
    {
        if ($this->tieneAlquilado($s)) {
            throw new SoporteYaAlquiladoException("El cliente ya tiene alquilado el soporte {$s->titulo}");
        }

        if ($s->alquilado) {
            throw new SoporteYaAlquiladoException("El soporte {$s->titulo} ya está alquilado por otro cliente");
        }

        $total = count($this->soportesAlquilados);
        if ($total >= $this->maxAlquilerConcurrente) {
            throw new CupoSuperadoException("Este cliente tiene {$total} elementos alquilados. No puede alquilar más en este videoclub hasta que no devuelva algo");
        }

        $this->soportesAlquilados[] = $s;
        $this->numSoportesAlquilados++;
        $s->alquilado = true;
        echo "<br><br>Alquilado soporte a: {$this->nombre}";
        $s->muestraResumen();

        return $this;
    }

    public function tieneAlquilado(Soporte $s): bool
    {
        foreach ($this->soportesAlquilados as $soporteAlquilado) {
            if ($s === $soporteAlquilado) {
                return true;
            }
        }
        return false;
    }

    // Igual que alquilar: devuelve $this o lanza una excepción
    public function devolver(int $numSoporte): self
    {
        if (count($this->soportesAlquilados) === 0) {
            throw new SoporteNoEncontradoException("Este cliente no tiene alquilado ningún elemento");
        }

        foreach ($this->soportesAlquilados as $i => $soporte) {
            if ($soporte->getNumero() === $numSoporte) {
                array_splice($this->soportesAlquilados, $i, 1);
                $this->numSoportesAlquilados = max(0, $this->numSoportesAlquilados - 1);
                $soporte->alquilado = false;
                echo "<br><br>Soporte devuelto correctamente: {$soporte->titulo}";
                return $this;
            }
        }

        throw new SoporteNoEncontradoException("No se ha podido encontrar el soporte en los alquileres de este cliente.");
    }

    public function listaAlquileres(): void
    {
        $total = count($this->soportesAlquilados);
        echo "<br><br>El cliente {$this->nombre} tiene {$total} soportes alquilados";

        if ($total === 0) {
            return;
        }

        foreach ($this->soportesAlquilados as $soporte) {
            echo "<br>";
            $soporte->muestraResumen();
        }
    }

    public function muestraResumen(): void
    {
        echo "<br>Cliente {$this->numero}: {$this->nombre}<br>Alquileres actuales: " . count($this->soportesAlquilados);
    }

}
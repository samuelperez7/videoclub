<?php
include_once __DIR__ . "/../vendor/autoload.php"; // No incluimos nada más

use Dwes\ProyectoVideoclub\Videoclub;

function mostrarContadores(Videoclub $vc): void
{
    echo "<br><br><strong>Alquilados ahora: {$vc->getNumProductosAlquilados()}"
        . " | Total de alquileres: {$vc->getNumTotalAlquileres()}</strong>";
}

$vc = new Videoclub("Severo 8A");

$vc->incluirJuego("God of War", 19.99, "PS4", 1, 1);           // 0
$vc->incluirDvd("Torrente", 4.5, "es", "16:9");                // 1
$vc->incluirDvd("Origen", 4.5, "es,en,fr", "16:9");            // 2
$vc->incluirCintaVideo("Los cazafantasmas", 3.5, 107);         // 3
$vc->incluirCintaVideo("El nombre de la Rosa", 1.5, 140);      // 4

$vc->incluirSocio("Amancio Ortega");   // 0, máximo 3
$vc->incluirSocio("Pablo Picasso", 2); // 1, máximo 2

echo "<h3>1. Amancio alquila el 0 y el 1</h3>";
$vc->alquilarSocioProductos(0, [0, 1]);
mostrarContadores($vc); // 2 y 2

echo "<h3>2. Pablo pide el 2 y el 1, pero el 1 lo tiene Amancio: no se alquila ninguno</h3>";
$vc->alquilarSocioProductos(1, [2, 1]);
mostrarContadores($vc); // 2 y 2

echo "<h3>3. Pablo pide tres y su máximo es 2: no se alquila ninguno</h3>";
$vc->alquilarSocioProductos(1, [2, 3, 4]);
mostrarContadores($vc); // 2 y 2

echo "<h3>4. Amancio devuelve el 1 y ahora Pablo sí puede alquilarlo</h3>";
$vc->devolverSocioProducto(0, 1)
    ->alquilaSocioProducto(1, 1);
mostrarContadores($vc); // 2 y 3

echo "<h3>5. Amancio devuelve el 0 y el 4 (el 4 no lo tiene), y Pablo el 1</h3>";
$vc->devolverSocioProductos(0, [0, 4])
    ->devolverSocioProducto(1, 1);
mostrarContadores($vc); // 0 y 3

$vc->listarSocios();

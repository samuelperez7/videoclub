<?php
include_once __DIR__ . "/../vendor/autoload.php"; // No incluimos nada más

use Dwes\ProyectoVideoclub\CintaVideo;
use Dwes\ProyectoVideoclub\Dvd;
use Dwes\ProyectoVideoclub\Juego;
use Dwes\ProyectoVideoclub\Cliente;
use Dwes\ProyectoVideoclub\Util\VideoclubException;

//instanciamos un par de objetos cliente
$cliente1 = new Cliente("Bruce Wayne", 23);
$cliente2 = new Cliente("Clark Kent", 33);

//mostramos el número de cada cliente creado 
echo "<br>El identificador del cliente 1 es: " . $cliente1->getNumero();
echo "<br>El identificador del cliente 2 es: " . $cliente2->getNumero();

//instancio algunos soportes 
$soporte1 = new CintaVideo("Los cazafantasmas", 23, 3.5, 107);
$soporte2 = new Juego("The Last of Us Part II", 26, 49.99, "PS4", 1, 1);  
$soporte3 = new Dvd("Origen", 24, 15, "es,en,fr", "16:9");
$soporte4 = new Dvd("El Imperio Contraataca", 4, 3, "es,en","16:9");

//alquilo algunos soportes encadenando los métodos
$cliente1->alquilar($soporte1)
    ->alquilar($soporte2)
    ->alquilar($soporte3);

//Cliente lanza excepciones, así que cada operación que puede fallar va en su propio try/catch:
//si fueran todas en el mismo, al primer fallo no se ejecutarían las siguientes

//voy a intentar alquilar de nuevo un soporte que ya tiene alquilado
try {
    $cliente1->alquilar($soporte1);
} catch (VideoclubException $e) {
    echo "<br><br>" . $e->getMessage();
}
//el cliente tiene 3 soportes en alquiler como máximo
//este soporte no lo va a poder alquilar
try {
    $cliente1->alquilar($soporte4);
} catch (VideoclubException $e) {
    echo "<br><br>" . $e->getMessage();
}
//este soporte no lo tiene alquilado
try {
    $cliente1->devolver(4);
} catch (VideoclubException $e) {
    echo "<br><br>" . $e->getMessage();
}
//devuelvo un soporte que sí que tiene alquilado
try {
    $cliente1->devolver(23);
} catch (VideoclubException $e) {
    echo "<br><br>" . $e->getMessage();
}
//alquilo otro soporte
try {
    $cliente1->alquilar($soporte4);
} catch (VideoclubException $e) {
    echo "<br><br>" . $e->getMessage();
}
//listo los elementos alquilados
$cliente1->listaAlquileres();
//este cliente no tiene alquileres
try {
    $cliente2->devolver(2);
} catch (VideoclubException $e) {
    echo "<br><br>" . $e->getMessage();
}
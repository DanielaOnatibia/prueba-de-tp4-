<?php

/*3. Modificar un auto
Este script (ModificarAuto.php) recibiría los datos de un formulario y actualizaría un registro existente.
*/

// Incluimos la clase del modelo
include_once '../Modelo/Auto.php';

// Asumimos que la patente del auto a modificar se recibe por el método GET o POST
$patenteAModificar = $_POST['patente'];

// 1. Creamos un objeto de la clase Auto
$autoModificado = new Auto();

// 2. Usamos el método Cargar() para obtener los datos actuales del auto
$respCarga = $autoModificado->Cargar($patenteAModificar);

if ($respCarga) {
    // 3. Asignamos los nuevos valores recibidos del formulario
    $autoModificado->setMarca($_POST['nuevaMarca']);
    $autoModificado->setModelo($_POST['nuevoModelo']);
    $autoModificado->setDniDuenio($_POST['nuevoDniDuenio']);

    // 4. Llamamos al método Modificar()
    $respModificacion = $autoModificado->Modificar();

    // 5. Mostramos el resultado de la operación
    if ($respModificacion) {
        echo "<h1>¡Éxito!</h1>";
        echo "<p>El auto con patente " . $autoModificado->getPatente() . " fue modificado correctamente.</p>";
    } else {
        echo "<h1>Error</h1>";
        echo "<p>No fue posible modificar el auto.</p>";
        echo "<p>Mensaje de error: " . $autoModificado->getMensajeOperacion() . "</p>";
    }
} else {
    echo "<h1>Error</h1>";
    echo "<p>No se encontró un auto con la patente " . $patenteAModificar . " para modificar.</p>";
}
?>
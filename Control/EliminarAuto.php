<?php

/*
* 4. Eliminar un auto
*Este script (EliminarAuto.php) se encargaría de borrar un registro de la base de datos.
*/

// Incluimos la clase del modelo
include_once '../Modelo/Auto.php';

// Asumimos que la patente a eliminar se recibe por el método GET o POST
$patenteAEliminar = $_POST['patente'];

// 1. Creamos un nuevo objeto de la clase Auto
$autoEliminar = new Auto();

// 2. Asignamos la patente al objeto para que el método Eliminar sepa qué registro borrar
$autoEliminar->setPatente($patenteAEliminar);

// 3. Llamamos al método Eliminar()
$resp = $autoEliminar->Eliminar();

// 4. Mostramos el resultado de la operación
if ($resp) {
    echo "<h1>¡Éxito!</h1>";
    echo "<p>El auto con patente " . $autoEliminar->getPatente() . " fue eliminado correctamente.</p>";
} else {
    echo "<h1>Error</h1>";
    echo "<p>No fue posible eliminar el auto.</p>";
    echo "<p>Mensaje de error: " . $autoEliminar->getMensajeOperacion() . "</p>";
}
?>
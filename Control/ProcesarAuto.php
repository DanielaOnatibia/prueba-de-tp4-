<?php

/** 1. Insertar un nuevo auto (Procesar un formulario) 
 * Este script (ProcesarAuto.php) recibiría los datos 
 * de un formulario para crear un nuevo registro de auto. **/

// Incluimos las clases del modelo
include_once '../Modelo/Auto.php';

// Verificamos que se hayan enviado los datos del formulario (generalmente por método POST)
if ($_POST) {
    // 1. Crear un nuevo objeto de la clase Auto
    $nuevoAuto = new Auto();
    
    // 2. Usar setValores() para cargar los datos del formulario en el objeto
    $nuevoAuto->setValores(
        $_POST['patente'], 
        $_POST['marca'], 
        $_POST['modelo'], 
        $_POST['dniDuenio']
    );
    
    // 3. Llamar al método Insertar() del objeto
    $resp = $nuevoAuto->Insertar();
    
    // 4. Mostrar el resultado de la operación
    if ($resp) {
        echo "<h1>¡Éxito!</h1>";
        echo "<p>El auto con patente " . $nuevoAuto->getPatente() . " fue insertado correctamente.</p>";
    } else {
        echo "<h1>Error</h1>";
        echo "<p>No fue posible insertar el auto.</p>";
        // Opcional: mostrar un mensaje de error más detallado si la operación falló
        echo "<p>Mensaje de error: " . $nuevoAuto->getMensajeOperacion() . "</p>";
    }
}
?>
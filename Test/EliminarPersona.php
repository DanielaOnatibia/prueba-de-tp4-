<?php
// Incluimos la clase del modelo
include_once '../Modelo/Persona.php';

// Verificamos que se haya enviado el DNI por POST
if ($_POST && isset($_POST['nroDni'])) {
    // Creamos un objeto y le asignamos el DNI a eliminar
    $persona = new Persona();
    $persona->setNroDni($_POST['nroDni']);

    // Llamamos al método Eliminar()
    $resp = $persona->Eliminar();

    if ($resp) {
        echo "<h1>¡Éxito!</h1>";
        echo "<p>La persona con DNI " . $persona->getNroDni() . " fue eliminada correctamente.</p>";
    } else {
        echo "<h1>Error</h1>";
        echo "<p>No fue posible eliminar la persona.</p>";
        echo "<p>Mensaje de error: " . $persona->getMensajeOperacion() . "</p>";
    }
} else {
    echo "<h1>Error</h1>";
    echo "<p>No se recibió el DNI para eliminar la persona.</p>";
}
?>
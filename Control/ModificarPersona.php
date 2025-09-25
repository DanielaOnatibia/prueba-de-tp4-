<?php
// Incluimos la clase del modelo
include_once '../Modelo/Persona.php';

// Verificamos si los datos han sido enviados por POST
if ($_POST) {
    // Creamos un objeto y le asignamos el DNI para poder cargarlo
    $persona = new Persona();
    $persona->setNroDni($_POST['nroDni']);
    
    // Cargar los datos de la persona para asegurar que existe
    if($persona->Cargar($persona->getNroDni())){
        // Asignar los nuevos valores a los atributos
        $persona->setApellido($_POST['apellido']);
        $persona->setNombre($_POST['nombre']);
        $persona->setFechaNac($_POST['fechaNac']);
        $persona->setTelefono($_POST['telefono']);
        $persona->setDomicilio($_POST['domicilio']);

        // Llamar al método Modificar()
        $resp = $persona->Modificar();

        if ($resp) {
            echo "<h1>¡Éxito!</h1>";
            echo "<p>La persona con DNI " . $persona->getNroDni() . " ha sido modificada correctamente.</p>";
        } else {
            echo "<h1>Error</h1>";
            echo "<p>No fue posible modificar la persona.</p>";
            echo "<p>Mensaje de error: " . $persona->getMensajeOperacion() . "</p>";
        }
    } else {
        echo "<h1>Error</h1>";
        echo "<p>No se encontró una persona con el DNI " . $persona->getNroDni() . " para modificar.</p>";
    }
} else {
    echo "<h1>Error</h1>";
    echo "<p>No se recibieron datos para modificar la persona.</p>";
}
?>
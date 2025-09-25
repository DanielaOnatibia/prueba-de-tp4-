<?php
// Incluimos las clases del modelo (ORM)
include_once '../Modelo/Auto.php';
include_once '../Modelo/Persona.php';

// Verificamos si la solicitud es de tipo POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Obtenemos los datos del formulario
    $patente = $_POST['patente'];
    $dniNuevoDuenio = $_POST['dni_duenio_nuevo'];

    // 1. Validar la existencia del auto y de la persona
    $auto = new Auto();
    $autoExiste = $auto->Cargar($patente);

    $persona = new Persona();
    $personaExiste = $persona->Cargar($dniNuevoDuenio);

    // 2. Lógica de negocio para realizar el cambio
    if ($autoExiste && $personaExiste) {
        // Tanto el auto como la persona existen, procedemos con la actualización
        
        // Obtenemos los datos actuales del auto para reasignar los valores no modificados
        // (marca y modelo)
        $marcaActual = $auto->getMarca();
        $modeloActual = $auto->getModelo();

        // Establecemos los nuevos valores en el objeto Auto
        $auto->setValores($patente, $marcaActual, $modeloActual, $dniNuevoDuenio);
        
        // Llamamos al método Modificar() para actualizar en la base de datos
        $respuesta = $auto->Modificar();

        if ($respuesta) {
            echo "<h1>¡Cambio Realizado!</h1>";
            echo "<p>El dueño del auto con patente **" . htmlspecialchars($patente) . "** ha sido cambiado exitosamente al DNI **" . htmlspecialchars($dniNuevoDuenio) . "**.</p>";
        } else {
            echo "<h1>Error</h1>";
            echo "<p>No fue posible actualizar el dueño del auto.</p>";
            echo "<p>Detalles: " . $auto->getMensajeOperacion() . "</p>";
        }

    } else {
        // Al menos uno de los dos no existe, mostramos el error específico
        echo "<h1>Error</h1>";
        if (!$autoExiste) {
            echo "<p>El auto con patente **" . htmlspecialchars($patente) . "** no se encuentra registrado.</p>";
        }
        if (!$personaExiste) {
            echo "<p>La persona con DNI **" . htmlspecialchars($dniNuevoDuenio) . "** no se encuentra registrada en la base de datos.</p>";
            echo "<p><a href='NuevaPersona.php'>Haga clic aquí para registrar a la persona primero.</a></p>";
        }
    }

} else {
    // Si la solicitud no es POST, redirigimos al formulario
    header("Location: CambioDuenio.php");
    exit();
}
?>

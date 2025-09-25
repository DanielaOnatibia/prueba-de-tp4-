<?php
// Incluimos la clase del modelo Persona
include_once '../Modelo/Persona.php';

// Verificamos si la solicitud es de tipo POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Obtenemos el DNI del formulario
    $dni = $_POST['NroDni'];

    // Creamos un objeto Persona para la búsqueda
    $persona = new Persona();
    

    if ($persona->Cargar($dni)) {
        // La persona existe, redirigimos a la página de actualización
        // Se pasan todos los datos en la URL
        $urlRedireccion = "ActualizarDatosPersona.php?";
        $urlRedireccion .= "&NroDni=" . urlencode($persona->getNroDni());
        $urlRedireccion .= "&Apellido=" . urlencode($persona->getApellido());
        $urlRedireccion .= "&FechaNac=" . urlencode($persona->getFechaNac());
        $urlRedireccion .= "&Telefono=" . urlencode($persona->getTelefono());
        $urlRedireccion .= "&Domicilio=" . urlencode($persona->getDomicilio());

        header("Location: " . $urlRedireccion);
        exit();

    } else {
        // La persona NO existe, mostramos un mensaje de error
        echo "<h1>Error</h1>";
        echo "<p>La persona con DNI **" . htmlspecialchars($dni) . "** no se encuentra registrada.</p>";
        echo "<p><a href='BuscarPersona.html'>Volver al formulario de búsqueda.</a></p>";
    }
} else {
    // Si la solicitud no es POST, redirigimos al formulario de búsqueda
    header("Location: BuscarPersona.html");
    exit();
}
?>

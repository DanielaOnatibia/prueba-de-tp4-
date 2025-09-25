<?php
// Incluimos las clases del modelo necesarias
include_once '../Modelo/Auto.php';
include_once '../Modelo/Persona.php';

// Verificamos si la solicitud es de tipo POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Obtenemos el DNI del dueño del formulario
    $dniDuenio = $_POST['dni_duenio'];

    // 1. Verificamos si la persona ya existe en la base de datos
    // Creamos un objeto Persona para la validación
    $duenio = new Persona();
    // Intentamos cargar la persona con el DNI proporcionado
    $personaEncontrada = $duenio->Cargar($dniDuenio);

    // 2. Lógica condicional: si la persona existe, procedemos con la inserción del auto
    if ($personaEncontrada) {
        // La persona existe, procedemos a insertar el auto
        $auto = new Auto();
        $auto->setValores(
            $_POST['patente'],
            $_POST['marca'],
            $_POST['modelo'],
            $dniDuenio
        );
        
        $respuesta = $auto->Insertar();

        if ($respuesta) {
            echo "<h1>¡Éxito!</h1>";
            echo "<p>El auto con patente **" . htmlspecialchars($_POST['patente']) . "** ha sido registrado correctamente y asignado a la persona con DNI **" . htmlspecialchars($dniDuenio) . "**.</p>";
        } else {
            echo "<h1>Error</h1>";
            echo "<p>No fue posible registrar el auto.</p>";
            echo "<p>Detalles: " . $auto->getMensajeOperacion() . "</p>";
        }
    } else {
        // La persona NO existe, mostramos un mensaje de error y un enlace para crearla
        echo "<h1>Error</h1>";
        echo "<p>No se puede registrar el auto porque la persona con DNI **" . htmlspecialchars($dniDuenio) . "** no se encuentra registrada en la base de datos.</p>";
        echo "<p><a href='NuevaPersona.php'>Haga clic aquí para registrar a la persona primero.</a></p>";
    }
} else {
    // Manejo de errores: redirigir al formulario si no se accedió correctamente
    header("Location: NuevoAuto.php");
    exit();
}
?>

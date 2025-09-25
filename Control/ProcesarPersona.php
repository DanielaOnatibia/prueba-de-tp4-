<?php
// 1. Incluimos la clase del modelo 'Persona' para poder usarla
include_once '../Modelo/Persona.php';

// 2. Verificamos si los datos han sido enviados a través del método POST
if ($_POST) {
    // 3. Crear un nuevo objeto de la clase Persona
    $persona = new Persona();

    // 4. Asignar los valores del formulario a los atributos del objeto.
    //    $_POST es un arreglo que contiene todos los datos enviados por el formulario.
    //    setValores() es el método que te propuse para simplificar este proceso.
    $persona->setValores(
        $_POST['nroDni'],
        $_POST['apellido'],
        $_POST['nombre'],
        $_POST['fechaNac'],
        $_POST['telefono'],
        $_POST['domicilio']
    );

    // 5. Llamar al método Insertar() de la clase Persona para guardar los datos en la base de datos
    $respuesta = $persona->Insertar();

    // 6. Mostrar un mensaje al usuario dependiendo del resultado de la operación
    if ($respuesta) {
        echo "<h1>¡Éxito!</h1>";
        echo "<p>La persona con DNI " . $persona->getNroDni() . " ha sido registrada correctamente.</p>";
    } else {
        echo "<h1>Error</h1>";
        echo "<p>No fue posible registrar a la persona.</p>";
        // Opcional: mostrar el mensaje de error de la base de datos para depuración
        echo "<p>Mensaje de error: " . $persona->getMensajeOperacion() . "</p>";
    }
} else {
    // Si no se recibieron datos por POST, redirigimos al formulario
    header("Location: FormularioPersona.php");
    exit();
}
?>
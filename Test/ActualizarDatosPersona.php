<?php
// Incluimos la clase del modelo Persona
include_once '../Modelo/Persona.php';


// Lógica para manejar el envío del formulario de actualización (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accion']) && $_POST['accion'] == 'actualizar') {
    $persona = new Persona();
    
    // Asignamos los nuevos valores al objeto Persona
    $persona->setValores(
        $_POST['NroDni'],
        $_POST['Apellido'],
        $_POST['Nombre'],
        $_POST['FechaNac'],
        $_POST['Telefono'],
        $_POST['Domicilio']
    );

    // Llamamos al método Modificar() del modelo
    $respuesta = $persona->Modificar();

    if ($respuesta) {
        $mensaje = "<h1>¡Actualización Exitosa!</h1>";
        $mensaje .= "<p>Los datos de la persona con DNI **" . htmlspecialchars($_POST['dni']) . "** han sido actualizados.</p>";
    } else {
        $mensaje = "<h1>Error</h1>";
        $mensaje .= "<p>No fue posible actualizar los datos.</p>";
        $mensaje .= "<p>Detalles: " . $persona->getMensajeOperacion() . "</p>";
    }
    
} else if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['dni'])) {
    // Lógica para manejar la solicitud de visualización del formulario (GET)
    $dni = $_GET['dni'];
    $nombre = $_GET['nombre'];
    $apellido = $_GET['apellido'];
} else {
    // Si se accede sin datos, redirigimos al formulario de búsqueda
    header("Location: BuscarPersona.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Datos de Persona</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .formulario-container { background-color: #ffffff; padding: 40px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); width: 100%; max-width: 500px; box-sizing: border-box; }
        h1 { text-align: center; color: #333; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; color: #555; }
        input[type="text"] { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; font-size: 16px; }
        input[type="submit"] { width: 100%; padding: 12px; background-color: #28a745; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: background-color 0.3s ease; }
        input[type="submit"]:hover { background-color: #218838; }
        input[disabled] { background-color: #e9ecef; cursor: not-allowed; }
        .mensaje-info, .mensaje-exito, .mensaje-error { text-align: center; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .mensaje-exito { background-color: #d4edda; color: #155724; }
        .mensaje-error { background-color: #fcebeb; color: #d9534f; }
    </style>
</head>
<body>
    <div class="formulario-container">
        <?php
        // Si hay un mensaje de resultado de la actualización, lo mostramos
        if (isset($mensaje)) {
            echo $mensaje;
        }
        ?>
        <h1>Actualizar Datos de Persona</h1>
        <form action="ActualizarDatosPersona.php" method="POST">
            <input type="hidden" name="accion" value="actualizar">
            
            <div class="form-group">
                <label for="dni">Número de Documento (DNI):</label>
                <!-- El campo del DNI es de solo lectura, no se puede modificar -->
                <input type="text" id="dni" name="dni" value="<?php echo htmlspecialchars($dni ?? ''); ?>" disabled>
                <!-- Se necesita un campo oculto para enviar el DNI al controlador -->
                <input type="hidden" name="dni" value="<?php echo htmlspecialchars($dni ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="apellido">Apellido:</label>
                <input type="text" id="apellido" name="apellido" value="<?php echo htmlspecialchars($apellido ?? ''); ?>" required>
            </div>
            
            <input type="submit" value="Actualizar Datos">
        </form>
    </div>
</body>
</html>
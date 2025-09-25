<?php
// Incluimos la clase del modelo Auto
include_once '../Modelo/Auto.php';

// Verificamos si la solicitud es de tipo POST y si se envió el campo 'patente'
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['patente'])) {
    
    // 1. Crear un nuevo objeto de la clase Auto (capa de control)
    $auto = new Auto();
    
    // 2. Obtener la patente del formulario
    $patenteABuscar = $_POST['patente'];
    
    // 3. Llamar al método Cargar() del modelo con la patente recibida
    //    Si Cargar() devuelve true, significa que se encontró el auto
    $encontrado = $auto->Cargar($patenteABuscar);

    echo "<h1>Resultado de la Búsqueda</h1>";

    // 4. Lógica para mostrar los resultados en una tabla
    if ($encontrado) {
        ?>
        <table border="1" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th style="padding: 10px;">Patente</th>
                    <th style="padding: 10px;">Marca</th>
                    <th style="padding: 10px;">Modelo</th>
                    <th style="padding: 10px;">DNI Dueño</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 10px;"><?php echo $auto->getPatente(); ?></td>
                    <td style="padding: 10px;"><?php echo $auto->getMarca(); ?></td>
                    <td style="padding: 10px;"><?php echo $auto->getModelo(); ?></td>
                    <td style="padding: 10px;"><?php echo $auto->getDniDuenio(); ?></td>
                </tr>
            </tbody>
        </table>
        <?php
    } else {
        // 5. Mostrar un mensaje si el auto no fue encontrado
        echo "<p>No se encontró ningún auto con la patente: **" . htmlspecialchars($patenteABuscar) . "**</p>";
        echo "<p>Por favor, verifique el número de patente e intente de nuevo.</p>";
    }
} else {
    // 6. Manejo de errores: redirigir al formulario si no se accedió correctamente
    header("Location: buscarAuto.php");
    exit();
}
?>

<?php
// Paso 2: Incluir las clases del modelo (Capa de Datos)
include_once '../Modelo/Auto.php';
include_once '../Modelo/Persona.php';

// Paso 3: Obtener el listado de todos los autos usando el método estático de la clase Auto
$listadoAutos = Auto::Listar();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Autos y Dueños</title>
    <style>
        body { font-family: sans-serif; }
        .auto-card { border: 1px solid #ccc; padding: 15px; margin: 10px 0; border-radius: 8px; }
        .auto-card h2 { margin-top: 0; }
    </style>
</head>
<body>

    <h1>Listado de Autos</h1>

    <?php
    // Paso 4: Verificar si el listado de autos está vacío
    if (count($listadoAutos) > 0) {
        // Si hay autos, comenzar a mostrarlos
        
        // Paso 5: Recorrer el arreglo de objetos para mostrar los datos de cada auto y su dueño
        foreach ($listadoAutos as $auto) {
            
            // Creamos un nuevo objeto Persona para obtener los datos del dueño
            $duenio = new Persona();
            // Usamos el método Cargar() para buscar los datos del dueño en la base de datos
            $duenio->Cargar($auto->getDniDuenio());
            
            // Mostramos la información del auto y del dueño
            echo "<div class='auto-card'>";
            echo "<h2>Patente: " . $auto->getPatente() . "</h2>";
            echo "<p><strong>Marca:</strong> " . $auto->getMarca() . "</p>";
            echo "<p><strong>Modelo:</strong> " . $auto->getModelo() . "</p>";
            echo "<p><strong>Dueño:</strong> " . $duenio->getNombre() . " " . $duenio->getApellido() . " (DNI: " . $auto->getDniDuenio() . ")</p>";
            echo "</div>";
        }
    } else {
        // Si no hay autos, mostramos un mensaje
        echo "<p>No hay autos cargados en la base de datos.</p>";
    }
    ?>

</body>
</html>
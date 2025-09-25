<?php
// Incluimos la clase del modelo
include_once '../Modelo/Persona.php';

// Llamamos al método estático Listar()
$listadoPersonas = Persona::Listar();

if (count($listadoPersonas) > 0) {
    echo "<h1>Listado de Personas</h1>";
    echo "<ul>";
    // Recorremos el arreglo de objetos para mostrar los datos
    foreach ($listadoPersonas as $persona) {
        echo "<li>";
        echo "<strong>DNI:</strong> " . $persona->getNroDni() . "<br>";
        echo "<strong>Apellido y Nombre:</strong> " . $persona->getApellido() . ", " . $persona->getNombre() . "<br>";
        echo "<strong>Fecha de Nacimiento:</strong> " . $persona->getFechaNac() . "<br>";
        echo "<strong>Teléfono:</strong> " . $persona->getTelefono() . "<br>";
        echo "<strong>Domicilio:</strong> " . $persona->getDomicilio() . "<br>";
        echo "</li>";
    }
    echo "</ul>";
} else {
    echo "<p>No se encontraron personas en la base de datos.</p>";
}
?>
<?php

/**
 * 2. Listar todos los autos
 * Este script (ListarAutos.php) te mostrará todos los registros de la tabla auto.
**/

// Incluimos la clase del modelo
include_once '../Modelo/Auto.php';

// 1. Llamamos al método estático Listar() para obtener todos los autos
$listadoAutos = Auto::Listar();

// 2. Verificamos si la lista contiene autos
if (count($listadoAutos) > 0) {
    echo "<h1>Listado de Autos</h1>";
    echo "<ul>";
    // 3. Recorremos el arreglo de objetos para mostrar los datos de cada auto
    foreach ($listadoAutos as $auto) {
        // En cada iteración, $auto es un objeto de la clase Auto
        echo "<li>";
        echo "<strong>Patente:</strong> " . $auto->getPatente() . "<br>";
        echo "<strong>Marca:</strong> " . $auto->getMarca() . "<br>";
        echo "<strong>Modelo:</strong> " . $auto->getModelo() . "<br>";
        echo "<strong>DNI Dueño:</strong> " . $auto->getDniDuenio() . "<br>";
        echo "</li>";
    }
    echo "</ul>";
} else {
    echo "<p>No se encontraron autos en la base de datos.</p>";
}
?>
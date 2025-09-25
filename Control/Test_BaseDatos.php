<?php 
// Incluye la clase BaseDatos para poder usarla en este archivo
include_once '../Modelo/conector/BaseDatos.php';

// Crea un nuevo objeto de la clase BaseDatos, lo que inicia la conexión con la base de datos
$objBd = new BaseDatos();
echo "<br>----------------------------------------------------------------------------------<br>";
echo "<br>----------------------------------------------------------------------------------<br>";

///////////////////////////////
///    PROBANDO INSERTAR   ///
/////////////////////////////

// Define una consulta para insertar un nuevo registro en la tabla 'tabla' (con autoincremento)
$sql = "INSERT INTO tabla(descrip)  VALUES('dato de prueba');";
// Ejecuta la consulta usando el método Ejecutar() de nuestra clase. El resultado ($res) será el ID insertado.
$res = $objBd->Ejecutar($sql);

// Comprueba si la operación fue exitosa
if($res){
    echo "<br> El Registro se inserto.";
    // Comprueba si se insertó un registro con un ID autoincremental
    if($res>0){
        echo "<br> El id del campo autoincrement insertado es:".$res;
        $id = $res; // Guarda el ID para usarlo mas tarde
    } else {
        echo " <br>La tabla no tiene un campo autoincrement.";
    }
} else {
    echo "<br>No fue posible realizar la operacion.";
}
echo "<br>----------------------------------------------------------------------------------<br>";

// Repite el proceso, pero con la tabla 'tablasinsecuencia'
$sql = "INSERT INTO tablasinsecuencia(descrip)  VALUES('dato de prueba sin secuencia');";
$res = $objBd->Ejecutar($sql);
if($res){
    echo "<br> El Registro se inserto.";
    if($res>0){
        echo "<br> El id del campo autoincrement insertado es:".$res;
    }else{
        echo "<br> La tabla no tiene un campo autoincrement.";
    }
} else {
    echo "No fue posible realizar la operacion.";
}
echo "<br>----------------------------------------------------------------------------------<br>";

///////////////////////////////
/// PROBANDO ACTUALIZAR  ///
/////////////////////////////
// Define una consulta para actualizar el registro que insertamos antes, usando su ID
$sql = "update tabla set descrip = 'campo modificado88' WHERE id=".$id;
// Ejecuta la consulta. El resultado ($res) sera el numero de registros afectados.
$res = $objBd->Ejecutar($sql);
if($res>-1){
    if($res>0){
        echo "<br> La cantidad de registros afectados por la operacion fueron :".$res;
    }else{
        echo "<br> No han sido afectados registros en la actualizacion.";
    }
} else {
    echo "<br>No fue posible realizar la operacion.";
}

echo "<br>----------------------------------------------------------------------------------<br>";

///////////////////////////////
/// PROBANDO ELIMINAR  ///
/////////////////////////////
// Define una consulta para eliminar el registro que insertamos
$sql = "DELETE FROM tabla WHERE id=".$id;
// Ejecuta la consulta. El resultado ($res) será el número de registros eliminados.
$res = $objBd->Ejecutar($sql);
if($res>-1){
    if($res>0){
        echo "<br> La cantidad de registros afectados por la operacion fueron :".$res;
    }else{
        echo "<br> No han sido afectados registros en la actualizacion.";
    }
} else {
    echo "<br>No fue posible realizar la operacion.";
}

echo "<br>----------------------------------------------------------------------------------<br>";
echo "<br>----------------------------------------------------------------------------------<br>";

///////////////////////////////
///    PROBANDO Select   ///
/////////////////////////////
// Define una consulta para seleccionar todos los registros de la tabla 'tabla'
$sql = "SELECT * FROM tabla ";
// Ejecuta la consulta. El resultado ($res) será el número de registros encontrados.
$res = $objBd->Ejecutar($sql);
if($res>-1){
    if($res>0){
        echo "<br> La cantidad de registros encontrados por la operacion fueron :".$res;
        // Usa un bucle while para recorrer todos los resultados, obteniendo uno por uno
        while ($reg = $objBd->Registro()){
            echo "<pre>";
            print_r($reg); // Muestra el contenido del registro actual
            echo "</pre>";
        }
    }else{
        echo "<br> No han encontrado registros.";
    }
} else {
    echo "<br>No fue posible realizar la operacion.";
}

echo "<br>----------------------------------------------------------------------------------<br>";
echo "<br>----------------------------------------------------------------------------------<br>";
?>
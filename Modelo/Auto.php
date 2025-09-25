<?php 
include_once 'conector/BaseDatos.php';

/*auto (Patente, Marca, Modelo, DniDuenio). */
class Auto {

    private $Patente;
    private $Marca;
    private $Modelo;
    private $DniDuenio;
    private $mensajeOperacion;


    public function __construct(){
        $this->Patente=null; 
        $this->Marca=null;
        $this->Modelo=null;
        $this->DniDuenio=null;
    }

    public function getPatente (){
        return $this->Patente;
    }

    public function setPatente($valor){
        $this->Patente = $valor;
    }

    public function getMarca (){
        return $this->Marca;
    }

    public function setMarca($valor){
        $this->Marca = $valor;
    }

    public function getModelo (){
        return $this->Modelo;
    }

    public function setModelo($valor){
        $this->Modelo = $valor;
    }

    public function getDniDuenio (){
        return $this->DniDuenio;
    }

    public function setDniDuenio($valor){
        $this->DniDuenio = $valor;
    }

    /**
     * Setea el mensaje de la última operación.
     * @param string $mensaje
     */
    public function setMensajeOperacion($mensaje){
        $this->mensajeOperacion = $mensaje;
    }

    /**
     * Retorna el mensaje de la última operación.
     * @return string
     */
    public function getMensajeOperacion(){
        return $this->mensajeOperacion;
    }    


    /*auto (Patente, Marca, Modelo, DniDuenio). */

/**
     * Setea todos los valores de un objeto Persona.
     * @param string $Patente
     * @param string $Marca
     * @param string $Modelo
     * @param string $DniDuenio
     */
    public function setValores($Patente, $Marca, $Modelo, $DniDuenio) {
        $this->setPatente($Patente);
        $this->setMarca($Marca);
        $this->setModelo($Modelo);
        $this->setDniDuenio($DniDuenio);
    }


// --- MÉTODOS DE LA BASE DE DATOS ---

    /**
     * Carga un registro de la tabla 'auto' por su Patente.
     * @param string $patente
     * @return boolean
     */
    public function Cargar($patente){
        $base = new BaseDatos();
        $resp = false;
        $consulta = "SELECT * FROM auto WHERE Patente = '$patente'";
        if($base->Ejecutar($consulta) > 0){
            $reg = $base->Registro();
            $this->setValores($reg['Patente'], $reg['Marca'], $reg['Modelo'], $reg['DniDuenio']);
            $resp = true;
        }
        return $resp;
    }

    /**
     * Inserta un nuevo registro en la tabla 'auto' con los valores del objeto.
     * @return boolean
     */
    public function Insertar(){
        $base = new BaseDatos();
        $resp = false;
        $consulta = "INSERT INTO auto (Patente, Marca, Modelo, DniDuenio) 
                    VALUES ('" . $this->getPatente() . "', '" . $this->getMarca() . "', " . $this->getModelo() . ", '" . $this->getDniDuenio() . "')";
        if($base->Ejecutar($consulta) > -1){
            $resp = true;
        } else {
            $this->setMensajeOperacion("Auto->insertar: ".$base->getError());
        }
        return $resp;
    }
    
    /**
     * Modifica los datos de un registro existente en la tabla 'auto'.
     * @return boolean
     */
    public function Modificar(){
        $base = new BaseDatos();
        $resp = false;
        $consulta = "UPDATE auto SET Marca = '" . $this->getMarca() . "', Modelo = " . $this->getModelo() . ", DniDuenio = '" . $this->getDniDuenio() . "' WHERE Patente = '" . $this->getPatente() . "'";
        if($base->Ejecutar($consulta) > -1){
            $resp = true;
        } else {
            $this->setMensajeOperacion("Auto->modificar: ".$base->getError());
        }
        return $resp;
    }

    /**
     * Elimina un registro de la tabla 'auto' por su Patente.
     * @return boolean
     */
    public function Eliminar(){
        $base = new BaseDatos();
        $resp = false;
        $consulta = "DELETE FROM auto WHERE Patente = '" . $this->getPatente() . "'";
        if($base->Ejecutar($consulta) > -1){
            $resp = true;
        } else {
            $this->setMensajeOperacion("Auto->eliminar: ".$base->getError());
        }
        return $resp;
    }

    /**
     * Retorna una lista de objetos Auto que cumplen con una condición.
     * @param string $parametro
     * @return array
     */
    public static function Listar($parametro=""){
        $arreglo = array();
        $base = new BaseDatos();
        $consulta = "SELECT * FROM auto ";
        if($parametro != ""){
            $consulta .= 'WHERE ' . $parametro;
        }
        $consulta .= " ORDER BY Marca";
        
        if($base->Ejecutar($consulta) > 0){
            while($reg = $base->Registro()){
                $obj = new Auto();
                $obj->setValores($reg['Patente'], $reg['Marca'], $reg['Modelo'], $reg['DniDuenio']);
                array_push($arreglo, $obj);
            }
        }
        return $arreglo;
    }
}
?>
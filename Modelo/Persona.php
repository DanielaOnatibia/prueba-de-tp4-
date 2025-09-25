<?php 
include_once 'conector/BaseDatos.php';

class Persona {
    private $NroDni;
    private $Apellido;
    private $Nombre;
    private $FechaNac;
    private $Telefono;
    private $Domicilio;
    private $mensajeOperacion;
    

    public function __construct(){
        $this->NroDni=" "; 
        $this->Apellido=null;
        $this->Nombre=null;
        $this->FechaNac=null;
        $this->Telefono=null;
        $this->Domicilio=null;
    }

    public function getNroDni (){
        return $this->NroDni;
    }

    public function setNroDni($valor){
        $this->NroDni = $valor;
    }

    public function getApellido (){
        return $this->Apellido;
    }

    public function setApellido($valor){
        $this->Apellido = $valor;
    }

    public function getNombre (){
        return $this->Nombre;
    }

    public function setNombre($valor){
        $this->Nombre = $valor;
    }


    public function getFechaNac (){
        return $this->FechaNac;
    }

    public function setFechaNac($valor){
        $this->FechaNac = $valor;
    }

    public function getTelefono (){
        return $this->Telefono;
    }

    public function setTelefono($valor){
        $this->Telefono = $valor;
    }

    public function getDomicilio (){
        return $this->Domicilio;
    }

    public function setDomicilio($valor){
        $this->Domicilio = $valor;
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

/**
     * Setea todos los valores de un objeto Persona.
     * @param string $NroDni
     * @param string $Apellido
     * @param string $Nombre
     * @param string $fechaNac
     * @param string $Telefono
     * @param string $Domicilio
     */
    public function setValores($NroDni, $Apellido, $Nombre, $fechaNac, $Telefono, $Domicilio) {
        $this->setNroDni($NroDni);
        $this->setApellido($Apellido);
        $this->setNombre($Nombre);
        $this->setfechaNac($fechaNac);
        $this->setTelefono($Telefono);
        $this->setDomicilio($Domicilio);
    }


    /**
     * Cargar los datos de un registro de la tabla Persona
     * @param string $dni
     * @return boolean
     */
    public function Cargar($dni){

        $base = new BaseDatos();
        $resp = false;
        $consulta = "SELECT * FROM Persona WHERE NroDni = '$dni' ";

        if ($base->Ejecutar($consulta)>0){

            $reg = $base->Registro();

            $this->setNroDni($reg['NroDni']);
            $this->setApellido($reg['Apellido']);
            $this->setNombre($reg['Nombre']);
            $this->setFechaNac($reg['FechaNac']);
            $this->setTelefono($reg['Telefono']);
            $this->setDomicilio($reg['Domicilio']);
            
            $resp = true;
        }
        return $resp;
    }

     // --- INSERTAR ---
    /**
     * Inserta un nuevo registro en la tabla 'persona' con los valores del objeto.
     * @return boolean
     */
    public function Insertar(){
        $base = new BaseDatos();
        $resp = false;
        $consulta = "INSERT INTO persona (NroDni, Apellido, Nombre, fechaNac, Telefono, Domicilio) 
                    VALUES ('" . $this->getNroDni() . "', '" . $this->getApellido() . "', '" . $this->getNombre() . "', '" . $this->getfechaNac() . "', '" . $this->getTelefono() . "', '" . $this->getDomicilio() . "')";

        if($base->Ejecutar($consulta) > -1){
            $resp = true;
        }else{
            $this->setMensajeOperacion("Persona->insertar: ".$base->getError());
        }
        return $resp;
    }

    /**
     * Modificar los datos de n registro existente en la tabla Persona
     * @return boolean
     */
    public function Modificar(){
        $base = new BaseDatos();
        $resp = false;
        $consulta = "UPDATE Persona SET Apellido='" . $this->getApellido() . "', Nombre='" . $this->getNombre() . "', FechaNac='" . $this->getFechaNac() . "', Telefono='" . $this->getTelefono() . "', Domicilio='" . $this->getDomicilio() . "' WHERE NroDni='" . $this->getNroDni() . "'";

        if($base->Ejecutar($consulta)>-1){
            $resp = true;
        }else{
            $this->setMensajeOperacion("Persona->modificar:".$base->getError());
        }
        return $resp;
    }

    // --- ELIMINAR ---
    /**
     * Elimina un registro de la tabla 'persona' por su DNI.
     * @return boolean
     */
    public function Eliminar(){
        $base = new BaseDatos();
        $resp = false;
        $consulta = "DELETE FROM persona WHERE NroDni = '" . $this->getNroDni() . "'";
        if($base->Ejecutar($consulta) > -1){
            $resp = true;
        }else{
            $this->setMensajeOperacion("Persona->eliminar: ".$base->getError());
        }
        return $resp;
    }
    
    // --- LISTAR ---
    /**
     * Retorna una lista de objetos Persona que cumplen con una condición.
     * @param string $parametro
     * @return array
     */
    public static function Listar($parametro=""){
        $arreglo = array();
        $base = new BaseDatos();
        $consulta = "SELECT * FROM persona ";
        if($parametro!=""){
            $consulta.='WHERE '.$parametro;
        }
        $consulta.=" ORDER BY Apellido ";
        
        if($base->Ejecutar($consulta) > 0){
            while($reg = $base->Registro()){
                $obj = new Persona();
                $obj->setValores($reg['NroDni'], $reg['Apellido'], $reg['Nombre'], $reg['fechaNac'], $reg['Telefono'], $reg['Domicilio']);
                array_push($arreglo, $obj);
            }
        }
        return $arreglo;
    }

}
?>
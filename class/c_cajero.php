<?php 
include_once 'basedatos.php';

class cajero extends basedatos {

    //Propiedades y atributos
   public $id;
    public $nombre;
    public $usuario;
    public $clave;
    public $estado;


    //Constructor
    function __construct($id = null,$nombre = null, $usuario = null, $clave = null, $estado = null){
        $this->id = $id;
        $this->nombre = $nombre;
        $this->usuario = $usuario;
        $this->clave = $clave;
        $this->estado = $estado;
    }
    public function getId(){
        return $this->id;
    }
    public function getNombre(){
        return $this->nombre;
    }
    public function getUsuario(){
        return $this->usuario;
    }
    public function getClave(){
        return $this->clave;
    }
    public function getEstado() {
        return $this->estado;
    }

    //SET 
     public function setId($id){
         $this->id = $id;
    }
    public function setNombre($nombre){
         $this->nombre = $nombre;
    }
    public function setUsuario($usuario){
         $this->usuario = $usuario;
    }
    public function setClave($clave){
         $this->clave = $clave;
    }
    public function setEstado($estado) {
         $this->estado = $estado;
    }

    //Metodos especificos

    public function insertar(){
        $sql = sprintf("INSERT INTO cajero (id,nombre,usuario,clave,estado) VALUES ('%s', '%s', '%s', '%s', '%s')", $this->id, $this->nombre, $this->usuario, $this->clave, $this->estado);
        $this->conectar();
        $this->ejecutarSQL($sql);
        $this->desconectar();
    }
    public function listar(){
        $sql = "SELECT * FROM cajero ORDER BY id ASC;";
        $this->conectar();
        $this->ejecutarSQL($sql);
        $res = $this->cargarTodo();
        $this->desconectar();
        return $res;
    }
    public function consultar(){
        $sql = sprintf("SELECT * FROM cajero WHERE id = %s", $this->id);
        $this->conectar();
        $this->ejecutarSQL($sql);
        $res = $this->cargarTodo();
        $this->desconectar();
        if($res && count($res) > 0) {
            $this->nombre = $res[0]['nombre'];
            $this->usuario = $res[0]['usuario'];
            $this->clave = $res[0]['clave'];
            $this->estado = $res[0]['estado'];
        }
    }
    public function eliminar(){
        $sql = sprintf("DELETE FROM cajero WHERE id = %s", $this->id);
        $this->conectar();
        $this->ejecutarSQL($sql);
        $this->desconectar();
    }
    public function actualizar(){
        $sql = sprintf("UPDATE cajero SET nombre = '%s', usuario = '%s', clave = '%s', estado = %s WHERE id = %s",  $this->nombre,$this->usuario, $this->clave, $this->estado , $this->id);
         $this->conectar();
        $this->ejecutarSQL($sql);
        $this->desconectar();
        echo $sql;
    }
    public function consult()
    {
        $sql = "SELECT * FROM cajero WHERE nombre like '%$this->nombre%' OR clave like '%$this->nombre%' OR estado = '%$this->nombre%' ";
        $this->conectar();
        $this->ejecutarSQL($sql);
        $res = $this->cargarTodo();
        $this->desconectar();
        return $res;
    }
}
?>
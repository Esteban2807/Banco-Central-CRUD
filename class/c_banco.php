<?php
include_once 'basedatos.php';
class banco extends basedatos{
    //Propiedades y atributos
    public $codigo;
    public $nombre;
    public $codigo_transaccion;


    //Constructor
    function __construct($codigo = null,$nombre = null, $codigo_transaccion = null){
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->codigo_transaccion = $codigo_transaccion;
    }

    //Metodos
    //GET
    public function getCodigo(){
        return $this->codigo;
    }
    public function getNombre(){
        return $this->nombre;
    }
    public function getCodigoTransaccion(){
        return $this->codigo_transaccion;
    }

    //SET
    public function setCodigo($codigo){
        $this->codigo = $codigo;
    }
    public function setNombre($nombre){
        $this->nombre = $nombre;
    }
    public function setCodigoTransaccion($codigo_transaccion){
        $this->codigo_transaccion = $codigo_transaccion;
    }

    //Metodos especificos

    public function insertar(){
        $sql = sprintf("INSERT INTO banco (codigo,nombre,codigo_transaccion) VALUES ('%s', '%s', '%s')", $this->codigo, $this->nombre, $this->codigo_transaccion);
        $this->conectar();
        $this->ejecutarSQL($sql);
        $this->desconectar();
    }

    public function listar(){
        $sql = "SELECT * FROM banco ORDER BY codigo ASC";
        $this->conectar();
        $this->ejecutarSQL($sql);
        $res = $this->cargarTodo();
        $this->desconectar();
        return $res;
    }

    public function consultar(){
        $sql = sprintf("SELECT * FROM banco WHERE codigo = %s", $this->codigo);
        $this->conectar();
        $this->ejecutarSQL($sql);
        $res = $this->cargarTodo();
        $this->desconectar();
        if($res && count($res) > 0) {
            $this->nombre = $res[0]['nombre'];
            $this->codigo_transaccion = $res[0]['codigo_transaccion'];
        }
    }
    public function eliminar(){
        $sql = sprintf("DELETE FROM banco WHERE codigo = %s", $this->codigo);
        $this->conectar();
        $this->ejecutarSQL($sql);
        $this->desconectar();
    }

    public function actualizar(){
        $sql = sprintf("UPDATE banco SET codigo = %s, nombre = '%s', codigo_transaccion = '%s' WHERE codigo = %s", $this->codigo, $this->nombre,$this->codigo_transaccion,$this->codigo);
         $this->conectar();
        $this->ejecutarSQL($sql);
        $this->desconectar();
        echo $sql;
    }

    public function consult()
    {
        $sql = "SELECT * FROM banco WHERE codigo like '%$this->codigo%' OR nombre like '%$this->codigo%' OR codigo_transaccion like '%$this->codigo%' ";
        $this->conectar();
        $this->ejecutarSQL($sql);
        $res = $this->cargarTodo();
        $this->desconectar();
        return $res;
    }
}
?>
<?php
include_once 'basedatos.php';

class usuario extends basedatos
{

    //Propiedades y atributos
    public $id;
    public $usuario;
    public $password;
    public $nombre;
    public $email;
    public $rol;
    public $f_creacion;


    //Constructor
    function __construct($id = null,$usuario = null,$password = null, $nombre = null,  $email = null, $rol = null, $f_creacion = null)
    {
        $this->id = $id;
        $this->usuario = $usuario;
        $this->password = $password;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->rol = $rol;
        $this->f_creacion = $f_creacion;
    }
    public function getId()
    {
        return $this->id;
    }    
    public function getUsuario()
    {
        return $this->usuario;
    }
    public function getPassword()
    {
        return $this->password;
    }
    public function getNombre()
    {
        return $this->nombre;
    }

    public function getEmail()
    {
        return $this->email;
    }
    public function getRol()
    {
        return $this->rol;
    }
    public function getFCreacion()
    {
        return $this->f_creacion;
    }

    //SET 
    public function setId($id)
    {
        $this->id = $id;
    }
    public function setUsuario($usuario)
    {
        $this->usuario = $usuario;
    }
    public function setPassword($password)
    {
        $this->password = $password;
    }
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }
    
    public function setEmail($email)
    {
        $this->email = $email;
    }
    public function setRol($rol)
    {
        $this->rol = $rol;
    }
    public function setFCreacion($f_creacion)
    {
        $this->f_creacion = $f_creacion;
    }

    //Metodos especificos

    public function insertar()
    {
        $sql = sprintf("INSERT INTO usuarios (usuario,password,nombre,email,rol) VALUES ('%s', '%s', '%s', '%s', '%s')",$this->usuario,$this->password,  $this->nombre,  $this->email, $this->rol);
        $this->conectar();
        $this->ejecutarSQL($sql);
        $this->desconectar();
    }
    public function listar()
    {
        $sql = "SELECT * FROM usuarios ORDER BY id ASC;";
        $this->conectar();
        $this->ejecutarSQL($sql);
        $res = $this->cargarTodo();
        $this->desconectar();
        return $res;
    }
    public function consultar()
    {
        $sql = sprintf("SELECT * FROM usuarios WHERE id = %s", $this->id);
        $this->conectar();
        $this->ejecutarSQL($sql);
        $res = $this->cargarTodo();
        $this->desconectar();
        if ($res && count($res) > 0) {
            $this->usuario = $res[0]['usuario'];
            $this->password = $res[0]['password'];
            $this->nombre = $res[0]['nombre'];
            $this->email = $res[0]['email'];
            $this->rol = $res[0]['rol'];
            $this->f_creacion = $res[0]['f_creacion'];
        }
    }
    public function eliminar()
    {
        $sql = sprintf("DELETE FROM usuarios WHERE id = %s", $this->id);
        $this->conectar();
        $this->ejecutarSQL($sql);
        $this->desconectar();
    }
    public function actualizar()
    {
        $sql = sprintf("UPDATE usuarios SET usuario = '%s', nombre = '%s',  email = '%s', rol = %s WHERE id = %s", $this->usuario, $this->nombre,  $this->email, $this->rol, $this->id);
        $this->conectar();
        $this->ejecutarSQL($sql);
        $this->desconectar();
    }
    public function login()
    {
        $sql = sprintf("SELECT * FROM usuarios WHERE usuarios.email = '%s' AND usuarios.password = '%s'", $this->email,$this->password);
         $this->conectar();
         $this->ejecutarSQL($sql);
         $res = $this->cargarTodo();
         $this->desconectar();
         if ($res && count($res) > 0) {
             $this->usuario = $res[0]['usuario'];
             $this->password = $res[0]['password'];
             $this->nombre = $res[0]['nombre'];
             $this->email = $res[0]['email'];
             $this->rol = $res[0]['rol'];
             $this->f_creacion = $res[0]['f_creacion'];
             return true;
         } else{
            return false;
         }
    }
    public function changePassword()
    {
        $sql = sprintf("UPDATE usuarios SET password = '%s' WHERE email = '%s'",  $this->password,  $this->email);
        $this->conectar();
        $this->ejecutarSQL($sql);
        $this->desconectar();
    }
     public function consult()
    {
        $sql = "SELECT * FROM usuarios WHERE usuario like '%$this->nombre%' OR nombre like '%$this->nombre%' OR email like '%$this->nombre%' OR rol = '%$this->nombre%' ";
        $this->conectar();
        $this->ejecutarSQL($sql);
        $res = $this->cargarTodo();
        $this->desconectar();
        return $res;
    }
}

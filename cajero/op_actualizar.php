<?php
# Incluir la clase banco
include '../class/c_cajero.php';

# Crear el objeto cajero 
$cajero = new cajero();

#traigo el codigo del formulario a actualizar
$cajero->setId($_POST['id']);

#Metodo especifico de la clase cajero 
$cajero->consultar();

#Se establecen los nuevos datos

$cajero->setNombre($_POST['nombre']);
$cajero->setUsuario($_POST['usuario']);
$cajero->setClave($_POST['clave']);
$cajero->setEstado($_POST['estado']);


#Se actualizan los datos por metodo especifico 
$cajero->actualizar();

header("Location: ../l_cajeros.php");
?>
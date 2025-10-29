<?php
# Incluir la clase banco
include '../class/c_banco.php';

# Crear el objeto banco 
$banco = new banco();

#traigo el codigo del formulario a actualizar
$banco->setCodigo($_POST['codigo']);

#Metodo especifico de la clase banco 
$banco->consultar();

#Se establecen los nuevos datos

$banco->setNombre($_POST['nombre']);
$banco->setCodigoTransaccion($_POST['codigo_transaccion']);

#Se actualizan los datos por metodo especifico 
$banco->actualizar();

header("Location: ../l_bancos.php");
?>
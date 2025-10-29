<?php
include '../class/c_banco.php';

$banco = new banco();
$banco->setCodigo($_GET['id']);
$banco->eliminar();
header("Location:../l_bancos.php");
?>
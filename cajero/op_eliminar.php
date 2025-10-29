<?php
include '../class/c_cajero.php';

$cajero = new cajero();
$cajero->setId($_GET['id']);
$cajero->eliminar();
header("Location:../l_cajeros.php");
?>
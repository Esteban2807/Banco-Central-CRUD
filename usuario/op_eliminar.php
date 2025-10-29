<?php
include '../class/c_usuario.php';

$usuario = new usuario();
$dir = "../img/fotos";
$foto = $dir . '/' . $_POST['usuario'] . '.jpg';

    if (file_exists($foto)) {
        unlink($foto);
    }
$usuario->setId($_GET['id']);
$usuario->eliminar();
    
header("Location:../l_usuarios.php");
?>
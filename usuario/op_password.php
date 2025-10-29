<?php
include '../class/c_usuario.php';

$usuario = new usuario();
if ($_POST['vieja_contrasena'] && $_POST['nueva_contrasena']) {

    #traigo el codigo del formulario a actualizar
    $usuario->setEmail($_POST['correo']);
    $usuario->setPassword($_POST['vieja_contrasena']);
    $usuario->login();
    if ($usuario->login()) {
        $usuario->setPassword($_POST['nueva_contrasena']);


        #Se actualizan los datos por metodo especifico 
        $usuario->changePassword();


        header("Location: ../config/op_logout.php");
    } else{
        header("Location: ../index.php");
    }
} else if($_POST['nueva_contrasena'] && $_POST['correo']){
    $usuario->setEmail($_POST['correo']);
    $usuario->setPassword($_POST['nueva_contrasena']);
    $usuario->changePassword();
    header("Location: ../login.php");    
}

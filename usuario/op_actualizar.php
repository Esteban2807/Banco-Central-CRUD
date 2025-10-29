<?php
# Incluir la clase banco
include '../class/c_usuario.php';

# Crear el objeto cajero 
$usuario = new usuario();

#traigo el codigo del formulario a actualizar
$usuario->setId($_POST['id']);

#Metodo especifico de la clase usuario 
$usuario->consultar();

#Se establecen los nuevos datos

$usuario->setUsuario($_POST['usuario']);
$usuario->setNombre($_POST['nombre']);
$usuario->setEmail($_POST['correo']);
$usuario->setRol($_POST['rol']);

#Se actualizan los datos por metodo especifico 
$usuario->actualizar();
if ($_FILES['foto']['error'] == UPLOAD_ERR_OK) {
    $permitidos = array("image/jpg", "image/jpeg");
    if (in_array($_FILES['foto']['type'], $permitidos)) {

        $dir = "../img/fotos";

        $info_img = pathinfo($_FILES['foto']['name']);
        $info_img['extension'];

        $foto = $dir . '/' . $_POST['usuario'] . '.jpg';

        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }
        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $foto)) {
            echo "Error al guardar imagen";
        }
    } else {
        echo "Formato de imagen no permitido";
    }
}
header("Location: ../l_usuarios.php");

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // #echo de pruebas
    // echo $_POST['nombre'] . " " . $_POST['codigo_transaccion'];
    include '../class/c_usuario.php';

    #CREAR EL OBJETO usuario
    $usuario = new usuario();
    $usuario->setUsuario($_POST['usuario']);
    $usuario->setPassword($_POST['contrasena']);
    $usuario->setNombre($_POST['nombre']);
    $usuario->setEmail($_POST['correo']);
    $usuario->setRol($_POST['rol']);
    $usuario->insertar();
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
    #Si todo sale bien, me devuelvo al listado de usuarios
    header("Location: ../l_usuarios.php");
} else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo "Variables identificadas como usuario {$_GET['usuario']} password {$_GET['password']}  {$_GET['nombre']}  email {$_GET['email']} rol {$_GET['rol']}";
} else {
    header("Location: ../index.php");
}

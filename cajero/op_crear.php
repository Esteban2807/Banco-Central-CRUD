<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // #echo de pruebas
    // echo $_POST['nombre'] . " " . $_POST['codigo_transaccion'];
    include '../class/c_cajero.php';

    #CREAR EL OBJETO cajero
    $cajero = new cajero();
    $cajero->setNombre($_POST['nombre']);
    $cajero->setUsuario($_POST['usuario']);
    $cajero->setClave($_POST['clave']);
    $cajero->setEstado($_POST['estado']);
    $cajero->insertar();

    #Si todo sale bien, me devuelvo al listado de cajeros
    header("Location: ../l_cajeros.php");
} else if ($_SERVER['REQUEST_METHOD'] === 'GET'){
    echo "Variables identificadas como {$_GET['nombre']} usuario {$_GET['usuario']} clave {$_GET['clave']} estado {$_GET['estado']}";
} else{
    header("Location: ../index.php");
}
?>
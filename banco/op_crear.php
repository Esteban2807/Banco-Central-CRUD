<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    #echo de pruebas
    echo $_POST['nombre'] . " " . $_POST['codigo_transaccion'];
    include '../class/c_banco.php';

    #CREAR EL OBJETO BANCO
    $banco = new banco();
    $banco->setNombre($_POST['nombre']);
    $banco->setCodigoTransaccion($_POST['codigo_transaccion']);
    $banco->insertar();

    #Si todo sale bien, me devuelvo al listado de bancos
    header("Location: ../l_bancos.php");
} else if ($_SERVER['REQUEST_METHOD'] === 'GET'){
    echo "Variables identificadas como {$_GET['nombre']} código {$_GET['codigo_transaccion']}";
} else{
    header("Location: ../index.php");
}
?>
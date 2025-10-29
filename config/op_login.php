<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    # Incluir la clase usuario
    include '../class/c_usuario.php';
    # Crear el objeto usuario 
    $usuario = new usuario();
    define('CLAVE', '6Lco_NErAAAAAITKQklvFzqCfgPwx1oa7w_zDPnr');
    $token = $_POST['token'];
    $action = $_POST['action'];

    $cu = curl_init();
    curl_setopt($cu, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
    curl_setopt($cu, CURLOPT_POST, 1);
    curl_setopt($cu, CURLOPT_POSTFIELDS, http_build_query(array('secret' => CLAVE, 'response' => $token)));
    curl_setopt($cu, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($cu);
    curl_close($cu);
    $datos = json_decode($response, true);
    if ($datos['success'] == 1 && $datos['score'] >= 0.5) {
        $usuario->setEmail($_POST['correo']);
        $usuario->setPassword($_POST['contrasena']);
        $usuario->login();
        if ($usuario->login()) {
            session_start();
            $_SESSION['usuario'] = $usuario->getUsuario();
            $_SESSION['password'] =  $usuario->getPassword();
            $_SESSION['nombre'] =  $usuario->getNombre();
            $_SESSION['email'] =  $usuario->getEmail();
            $_SESSION['rol'] =  $usuario->getRol();
            $_SESSION['f_creacion'] = $usuario->getFCreacion();
            header("Location: ../index.php");
        } else {
            header("Location: ../login.php?error=Usuario o contraseña incorrectos");
        }
    } else {
    header("Location: ../login.php?error=Error en la validación reCaptcha, intentalo de nuevo más tarde");
    }
} else {
    header("Location: ../login.php");
    exit();
}

<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;


require '../PHPMailer/Exception.php';
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';
include '../class/c_usuario.php';

if ($_POST['correo']) {
    $email = $_POST['correo'];
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = 'juanmua2007@gmail.com';                     //SMTP username
        $mail->Password   = 'zdcs uxvx hscp oqut';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;                               //SMTP password
        $mail->Port       = 587;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        //Recipients
        $mail->setFrom('juanmua2007@gmail.com', 'Esteban');
        $mail->addAddress($email, 'Usuario');     //Add a recipient



        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = 'Recupera tu contraseña';
        $mail->Body = '
        <h1 style="color: rgba(92, 15, 15, 1)"> Recupera tu contraseña </h1>
        <p style="color: #000; font-weight: 600;">Señor usuario, se ha realizado una solicitud para el restablecimiento de contraseña, da click en el siguiente botón<p><a style="background-color: rgba(92, 15, 15, 1); color: #fff; padding: 10px; text-align: center; margin-top: 30px; margin-bottom: 30px; text-decoration: none;" href="http://localhost/banco/recuperar_contrasena.php?correo=' . $_POST['correo'] . '">
Recuperar contraseña</a>
    <p> Si no hiciste esta solicitud, haz caso omiso a este correo </p>
';
        $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

        $mail->send();
        header ('Location: ../login.php?error=Te hemos enviado un correo para cambiar tu contraseña');
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

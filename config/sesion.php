<?php 
// Inicia la sesión del sistema
session_start();
// Verifica que el usuario este logeado
if (!isset($_SESSION['email'])) {
    // Redirige al usuario al index
    header ('Location: login.php');
    // Rompe el codigo
    exit();
}
?>
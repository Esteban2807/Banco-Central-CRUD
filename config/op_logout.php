<?php
// Iniciar la sesión
session_start();

// Vaciar la sesion
session_unset();

//Destruir sesion
session_destroy();

// Redirigir al login
 header ("Location: ../login.php");
?>
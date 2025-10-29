<?php include_once 'config/sesion.php' ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - Banco Central</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="@fortawesome/fontawesome-free/css/all.min.css">
    <script src="sweetalert2/dist/sweetalert2.all.min.js"></script>
</head>

<body class="perfil">
    <header>
        <div class="title">
            <h1>Banco Central</h1>
        </div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="l_bancos.php">Bancos</a>
            <a href="l_cajero.php">Cajeros</a>
            <a href="l_usuarios.php">Usuarios</a>
        </nav>
        <div class="buttons">
            <a href="perfil.php"> <i class="fa-solid fa-user fa-lg" style="color: #ffffff;"></i> Perfil</a>
            <a onclick="confirm()"><i class="fa-solid fa-right-from-bracket fa-lg" style="color: #ffffff;"></i>Cerrar sesión</a>
        </div>
    </header>
    <main>
        <h2>Perfil de Usuario</h2>
        <img src="img/fotos/<?= $_SESSION['usuario'] ?>.jpg" alt="Foto del usuario">
        <div class="user-info">
            <p><strong>Nombre:</strong> <?= $_SESSION['nombre'] ?></p>
            <p><strong>Email:</strong> <?= $_SESSION['email'] ?></p>
            <p><strong>Usuario:</strong> <?= $_SESSION['usuario'] ?></p>
            <p><strong>Rol:</strong> <?php if($_SESSION['rol'] == 0) {
                echo 'Administrador';
            } else if($_SESSION['rol'] == 1) {
                echo 'Lector';
            } else {
                echo 'Lector';
            }   ?></p>
            <p><strong>Fecha de Creación:</strong> <?= $_SESSION['f_creacion'] ?></p>
        </div>
        <a href="cambiar_contrasena.php">Cambiar contraseña</a>
    </main>
    <footer>
        <p>&copy; 2023 Banco Central. Todos los derechos reservados.</p>
    </footer>
    <script src="js/script.js"></script>
</body>

</html>
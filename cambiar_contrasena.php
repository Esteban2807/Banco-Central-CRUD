<?php include_once 'config/sesion.php' ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar contraseña - Banco Central</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="@fortawesome/fontawesome-free/css/all.min.css">
</head>

<body class="formulario">
    <header>
        <div class="title">
            <h1>Banco Central</h1>
        </div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="l_bancos.php">Bancos</a>
            <a href="l_cajeros.php">Cajeros</a>
            <a href="l_usuarios.php">Usuarios</a>
        </nav>
        <div class="buttons">
            <a href="perfil.php"> <i class="fa-solid fa-user fa-lg" style="color: #ffffff;"></i> Perfil</a>
            <a onclick="confirm()"><i class="fa-solid fa-right-from-bracket fa-lg" style="color: #ffffff;"></i>Cerrar sesión</a>
        </div>

    </header>
    <form action="usuario/op_password.php" method="POST">
        <input type="hidden" name="correo" value="<?php echo $_SESSION['email'] ?>">
        <h2>Cambiar la contraseña de <?= $_SESSION['nombre'] ?></h2>
        <div class="inputs">
            <div class="input-box">
                <input type="password" name="vieja_contrasena" required>
                <label for="vieja_contrasena">Contraseña actual</label>
            </div>
            <div class="input-box">
                <input type="password" required name="nueva_contrasena">
                <label for="nueva_contrasena">Nueva contraseña</label>
            </div>
        </div>
        <button type="submit">Cambiar contraseña</button>
    </form>
    <footer>
        <p>&copy; 2023 Banco Central. Todos los derechos reservados.</p>
    </footer>
    <script src="js/script.js"></script>
</body>

</html>
<?php include_once 'config/sesion.php' ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear usuario - Banco Central</title>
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
    <form action="usuario/op_crear.php" enctype="multipart/form-data" method="POST">
        <h2>Crear usuario</h2>
        <div class="inputs">
            <div class="input-box">
                <input type="text" name="nombre" required>
                <label for="nombre">Nombre</label>
            </div>
            <div class="input-box">
                <input type="text" name="usuario" required>
                <label for="usuario">Usuario</label>
            </div>
            <div class="input-box">
                <input type="email" name="correo" required>
                <label for="correo">Correo</label>
            </div>
            <div class="input-box">
                <input type="password" id="contrasena" name="contrasena" required>
                <label for="contrasena">Contraseña</label>
                <img src="img/ojo-open.svg" id="ojo" onclick="showPassword()">
            </div>
            <div class="input-box">
                <select name="rol" required>
                    <option value="">Rol</option>
                    <option value="0">Administrador</option>
                    <option value="1">Editor</option>
                    <option value="2">Lector</option>
                </select>
            </div>
            <div class="input-box">
                <input type="file" name="foto" accept="image/*" required>
                <label for="foto">Foto</label>
            </div>
        </div>
        <button type="submit"><img src="img/plus-circle.svg"> Crear usuario</button>
    </form>
    <footer>
        <p>&copy; 2023 Banco Central. Todos los derechos reservados.</p>
    </footer>
    <script src="js/script.js"></script>
</body>

</html>
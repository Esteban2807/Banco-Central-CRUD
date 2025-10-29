<?php include_once 'config/sesion.php' ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cajero - Banco Central</title>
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
    <form method="POST" action="cajero/op_crear.php">
        <h2>Crear cajero</h2>
        <div class="inputs">
            <div class="input-box">
                <input type="text" name="nombre" required maxlength="200">
                <label for="nombre">Nombre</label>
            </div>
            <div class="input-box">
                <input type="text" name="usuario" required maxlength="200">
                <label for="usuario">Usuario</label>
            </div>
            <div class="input-box">
                <input type="text" name="clave" required maxlength="9">
                <label for="clave">Clave</label>
            </div>
            <div class="input-box">
                <select name="estado" required>
                    <option value="">Estado</option>
                    <option value="0">Inactivo</option>
                    <option value="1">Activo</option>
                </select>
            </div>
        </div>
        <button type="submit"><img src="img/plus-circle.svg">Crear cajero</button>
    </form>
    <footer>
        <p>&copy; 2023 Banco Central. Todos los derechos reservados.</p>
    </footer>
    <script src="js/script.js"></script>
</body>

</html>
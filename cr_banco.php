<?php include_once 'config/sesion.php' ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear banco - Banco Central</title>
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
    <form class="form" method="POST" action="banco/op_crear.php">
        <h2>Crear banco</h2>
        <div class="inputs">
            <div class="input-box">
                <input type="text" name="nombre" maxlength="200" required>
                <label for="nombre">Nombre</label>
            </div>
            <div class="input-box">
                <input type="text" name="codigo_transaccion" maxlength="4" required>
                <label for="codigo_transaccion">Codigo transaccion</label>
            </div>
        </div>
        <button type="submit"><img src="img/plus-circle.svg" alt="Crear banco"> Crear banco</button>
    </form>
    <footer>
        <p>&copy; 2023 Banco Central. Todos los derechos reservados.</p>
    </footer>
    <script src="js/script.js"></script>
</body>

</html>
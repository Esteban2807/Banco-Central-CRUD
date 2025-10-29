<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña - Banco Central</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="login">
    <form action="usuario/op_password.php" method="POST">
        <h2>Ingresa una nueva contraseña</h2>
        <input type="hidden" name="correo" value="<?= $_GET['correo']?>">
        <div class="input-box">
            <input type="password"  name="nueva_contrasena" required>
            <label for="nueva_contrasena">Nueva contraseña</label>
            <img src="img/ojo-open.svg" onclick="showPassword()" id="ojo">
        </div>
        <button type="submit" value="Iniciar sesión">Cambiar contraseña</button>
    </form>
    <script src="js/script.js"></script>
</body>
</html>
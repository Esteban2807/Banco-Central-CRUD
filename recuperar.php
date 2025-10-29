<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña - Banco Central</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="login">
    <form action="config/recuperar.php" method="POST">
        <h2>Recuperar contraseña</h2>
        <div class="input-box">
            <input type="text" name="correo" required>
            <label for="correo">Correo</label>
        </div>
        <a href="login.php">Inciar sesión</a>
        <button type="submit">Enviar token</button>
    </form>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio sesión - Banco Central</title>
    <link rel="stylesheet" href="css/styles.css">
      <script src="https://www.google.com/recaptcha/api.js?render=6Lco_NErAAAAAELnErS_wphvwhDtbZ_cKDueVc61"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#entrar').click(function() {
                grecaptcha.ready(function() {
                grecaptcha.execute('6Lco_NErAAAAAELnErS_wphvwhDtbZ_cKDueVc61', {
                    action: 'submit'
                }).then(function(token) {
                    $('#form').prepend('<input type="hidden" name="token" value="'+token+'">');
                    $('#form').prepend('<input type="hidden" name="action" value="submit">');
                    $('#form').submit();
                });
            });
            })
        })

       
    </script>
</head>
<body class="login">
    <form action="config/op_login.php" id="form" method="POST">
        <h2>Iniciar sesión</h2>
        <div class="input-box">
            <input type="text" name="correo" required>
            <label for="correo">Correo</label>
        </div>
        <div class="input-box">
            <input id="contrasena" type="password" name="contrasena" required>
            <label for="contrasena">Contraseña</label>
            <img id="ojo" onclick="showPassword()" src="img/ojo-open.svg">
        </div>
        <a href="recuperar.php">¿Olvidaste tu contraseña?</a>
        <button type="button" id="entrar">Iniciar sesión</button>
    </form>
    <?php if(isset($_GET) && isset($_GET['error'])) { ?>
        <div class="error">
            <p><?= $_GET['error'] ?></p>
        </div>
    <?php } ?>
    <script src="js/script.js"></script>
</body>
</html>
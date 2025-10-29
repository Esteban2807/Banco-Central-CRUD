<?php
include 'class/c_banco.php';
#Crear nuevo objeto
$banco = new banco();
#Crear resultado del objeto
if ($_POST) {
    $banco->setCodigo($_POST['codigo']);
    $res = $banco->consult();
} else {
    $res = $banco->listar();
}
?>
<?php include_once 'config/sesion.php' ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Bancos - Banco Central</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="@fortawesome/fontawesome-free/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        div.botones-tabla{
            gap: 7rem !important;
        }
    </style>
</head>

<body class="tabla">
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
    <h2>Lista de Bancos</h2>
    <div class="botones-tabla">
        <?php if($_SESSION['rol'] === 0) { ?>
        <a href="cr_banco.php"><img src="img/plus-circle.svg"> Nuevo banco</a>
        <?php }; ?>
        <form action="" method="POST">
            <div class="input-box">
                <input type="text" required name="codigo">
                <label for="codigo">Consultar</label>
            </div>
            <button type="submit"><i class="fa-solid fa-magnifying-glass fa-lg" style="color: #fff;"></i></button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <td>Nombre</td>
                <td>Codigo Transaccion</td>
                <?php if ($_SESSION['rol'] === 0) {
                    echo '<td colspan="2">Acciones</td>';
                } else if (($_SESSION['rol'] === 1)) {
                    echo '<td colspan="1">Acciones</td>';
                } else {
                    echo '';
                } ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($res as $registro) { ?>
                <tr>
                    <td><?php echo $registro['nombre']; ?></td>
                    <td><?php echo $registro['codigo_transaccion']; ?></td>
                    <?php if ($_SESSION['rol'] === 0) { ?>
                        <td>
                            <form action="ac_banco.php" method="POST">
                                <button title="Actualizar" name="cod_actualizar" value="<?php echo $registro['codigo']; ?>"><i class="fas fa-pen fa-lg" style="color: #fff;;"></i></button>
                            </form>
                        </td>
                        <td>
                            <button title="Eliminar" onclick="eliminar(<?php echo $registro['codigo'] ?>,'banco/op_eliminar.php')"><i class="fas fa-trash fa-lg" style="color: #fff;"></i> </button>
                        </td>
                    <?php } else if (($_SESSION['rol'] === 1)) { ?>
                        <td>
                            <form action="ac_banco.php" method="POST">
                                <button title="Actualizar" name="cod_actualizar" value="<?php echo $registro['codigo']; ?>"><i class="fas fa-pen fa-lg" style="color: #fff;;"></i></button>
                            </form>
                        </td>
                    <?php } else {
                    } ?>

                </tr>
            <?php } ?>
        </tbody>
    </table>
    <footer>
        <p>&copy; 2023 Banco Central. Todos los derechos reservados.</p>
    </footer>
    <script src="js/script.js"></script>
</body>

</html>
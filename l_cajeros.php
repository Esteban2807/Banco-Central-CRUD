<?php
include 'class/c_cajero.php';
#Crear nuevo objeto
$cajero = new cajero();
#Crear resultado del objeto
if ($_POST) {
    $cajero->setNombre($_POST['nombre']);
    $res = $cajero->consult();
} else {
    $res = $cajero->listar();
}
?>
<?php include_once 'config/sesion.php' ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Cajeros - Banco Central</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="@fortawesome/fontawesome-free/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        div.botones-tabla {
            gap: 17rem !important;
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
    <h2>Lista de Cajeros</h2>
    <div class="botones-tabla">
        <?php if ($_SESSION['rol'] === 0) { ?>
            <a href="cr_cajero.php"><img src="img/plus-circle.svg"> Nuevo cajero</a>
        <?php }; ?>
        <form action="" method="POST">
            <div class="input-box">
                <input type="text" required name="nombre">
                <label for="nombre">Consultar</label>
            </div>
            <button type="submit"><i class="fa-solid fa-magnifying-glass fa-lg" style="color: #fff;"></i></button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <td>Nombre</td>
                <td>Usuario</td>
                <td>Clave</td>
                <td>Estado</td>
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
                    <td><?php echo $registro['usuario']; ?></td>
                    <td><?php echo $registro['clave']; ?></td>
                    <td><?php if ($registro['estado'] == 0) {
                            echo "Inactivo";
                        } else {
                            echo "activo";
                        } ?></td>
                    <?php if ($_SESSION['rol'] === 0) { ?>
                        <td>
                            <form action="ac_cajero.php" method="POST">
                                <button title="Actualizar" name="cod_actualizar" value="<?php echo $registro['id']; ?>"><i class="fas fa-pen fa-lg" style="color:#fff;"></i></button>
                            </form>
                        </td>
                        <td>
                            <button title="Eliminar" onclick="eliminar(<?php echo $registro['id'] ?>, 'cajero/op_eliminar.php')"><i class="fas fa-trash fa-lg" style="color: #fff;"></i> </button>
                        </td>
                    <?php } else if (($_SESSION['rol'] === 1)) { ?>
                        <td>
                            <form action="ac_cajero.php" method="POST">
                                <button title="Actualizar" name="cod_actualizar" value="<?php echo $registro['id']; ?>"><i class="fas fa-pen fa-lg" style="color:#fff;"></i></button>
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
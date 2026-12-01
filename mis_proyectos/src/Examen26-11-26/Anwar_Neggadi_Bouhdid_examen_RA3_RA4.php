<?php
session_start();
require_once 'conexion.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['registrar_cliente'])) {
    foreach ($_POST as $dato => $resultado) {
        if ($dato !== 'registrar_cliente') {
            $_SESSION['datos'][$dato] = trim($resultado);
        }
    }
    header('Location: Anwar_Neggadi_Bouhdid_examen_RA3_RA4.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['eliminar_cliente'])) {
    $idEliminar = (int)$_POST['eliminar_id'];
    $stmtDel = $conn->prepare("DELETE FROM clientes WHERE id = ?");
    $stmtDel->bind_param("i", $idEliminar);
    $stmtDel->execute();
    $stmtDel->close();

    $resRestantes = $conn->query("SELECT COUNT(*) AS total FROM clientes");
    $restantes = $resRestantes ? (int)$resRestantes->fetch_assoc()['total'] : 0;

    if ($restantes > 0) {
        header('Location: Anwar_Neggadi_Bouhdid_examen_RA3_RA4.php?ver_clientes=1');
    } else {
        header('Location: Anwar_Neggadi_Bouhdid_examen_RA3_RA4.php');
    }
    exit;
}

if (isset($_GET['verificar']) && $_GET['verificar'] && isset($_SESSION['datos'])) {
    $datos = $_SESSION['datos'];
    $passwordHash = password_hash($datos['Contraseña'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO clientes (nombre, apellidos, dni, telefono, email, password) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "ssssss",
        $datos['Nombre'],
        $datos['Apellidos'],
        $datos['DNI'],
        $datos['Telefono'],
        $datos['Email'],
        $passwordHash
    );

    if ($stmt->execute()) {
        $stmt->close();
        $_SESSION = [];
        session_destroy();
        header('Location: Anwar_Neggadi_Bouhdid_examen_RA3_RA4.php');
        exit;
    } else {
        $error = "Error al guardar en la base de datos: " . $stmt->error;
        $stmt->close();
    }
}

$resCount = $conn->query("SELECT COUNT(*) AS total FROM clientes");
$totalClientes = $resCount ? (int)$resCount->fetch_assoc()['total'] : 0;

if (isset($_GET['ver_clientes']) && $totalClientes === 0) {
    header('Location: Anwar_Neggadi_Bouhdid_examen_RA3_RA4.php');
    exit;
}

$clientes = [];
if (isset($_GET['ver_clientes']) && $totalClientes > 0) {
    $resClientes = $conn->query("SELECT id, nombre, apellidos, dni, telefono, email, fecha_registro FROM clientes ORDER BY id DESC");
    while ($fila = $resClientes->fetch_assoc()) {
        $clientes[] = $fila;
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Examen_Anwar_Neggadi</title>
</head>

<body>
    <?php if (isset($_GET['ver_clientes'])) { ?>
        <div class="vista-clientes">
            <h1 class="title-two">Clientes Registrados</h1>

            <div class="clientes-horizontal">
                <?php foreach ($clientes as $cliente) { ?>
                    <div class="contenedor-two cliente-item">
                        <div class="label-two">
                            <p>ID => <?= $cliente['id'] ?></p>
                            <p>Nombre => <?= htmlspecialchars($cliente['nombre']) ?></p>
                            <p>Apellidos => <?= htmlspecialchars($cliente['apellidos']) ?></p>
                            <p>DNI => <?= htmlspecialchars($cliente['dni']) ?></p>
                            <p>Teléfono => <?= htmlspecialchars($cliente['telefono']) ?></p>
                            <p>Email => <?= htmlspecialchars($cliente['email']) ?></p>
                            <p>Registro => <?= htmlspecialchars($cliente['fecha_registro']) ?></p>
                        </div>

                        <?php if (isset($_GET['preguntar_eliminar']) && (int)$_GET['preguntar_eliminar'] === (int)$cliente['id']) { ?>
                            <div class="confirmacion-box">
                                <span class="confirmacion-texto">¿Eliminar de la base de datos?</span>
                                <div class="confirmacion-acciones">
                                    <form method="POST" action="Anwar_Neggadi_Bouhdid_examen_RA3_RA4.php">
                                        <input type="hidden" name="eliminar_id" value="<?= $cliente['id'] ?>">
                                        <button type="submit" name="eliminar_cliente" class="btn-si">Sí</button>
                                    </form>
                                    <a href="Anwar_Neggadi_Bouhdid_examen_RA3_RA4.php?ver_clientes=1" class="btn-no">No</a>
                                </div>
                            </div>
                        <?php } else { ?>
                            <a href="Anwar_Neggadi_Bouhdid_examen_RA3_RA4.php?ver_clientes=1&preguntar_eliminar=<?= $cliente['id'] ?>" class="button-eliminar">Eliminar</a>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>

            <a href="Anwar_Neggadi_Bouhdid_examen_RA3_RA4.php" class="button-two btn-volver">Volver</a>
        </div>
    <?php } elseif (!isset($_SESSION['datos'])) { ?>
        <div class="contenedor">
            <h1>Registrar Cliente</h1>
            <form action="" method="POST">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="Nombre" required>

                <label for="apellidos">Apellidos:</label>
                <input type="text" id="apellidos" name="Apellidos" required>

                <label for="dni">DNI:</label>
                <input type="text" id="dni" name="DNI" required>

                <label for="telefono">Teléfono:</label>
                <input type="text" id="telefono" name="Telefono" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="Email" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="Contraseña" required>

                <label for="password_confirm">Confirmar Password:</label>
                <input type="password" id="password_confirm" required>

                <button type="submit" name="registrar_cliente">Registrarse</button>
            </form>

            <?php if ($totalClientes > 0) { ?>
                <a href="Anwar_Neggadi_Bouhdid_examen_RA3_RA4.php?ver_clientes=1" class="btn-ver">Ver clientes</a>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="contenedor-two">
            <h1 class="title-two">Verificar Cliente</h1>

            <?php if ($error !== "") { ?>
                <p style="color: red;"><?= htmlspecialchars($error) ?></p>
            <?php } ?>

            <div class="label-two">
                <?php
                foreach ($_SESSION['datos'] as $dato => $valor) {
                    if ($dato !== 'Contraseña') {
                        echo "<p>" . htmlspecialchars($dato) . " => " . htmlspecialchars($valor) . "</p>";
                    }
                }
                ?>
            </div>

            <a href="Anwar_Neggadi_Bouhdid_examen_RA3_RA4.php?verificar=1" class="button-two">Verificar</a>
        </div>
    <?php } ?>
</body>

</html>
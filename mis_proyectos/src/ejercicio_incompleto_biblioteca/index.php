<?php
require 'db.php';

// ------------------------------------------------------------
// TODO 2: SELECT de todos los libros (o filtrados por búsqueda)
// ------------------------------------------------------------
$busqueda = trim($_GET['q'] ?? '');
$libros = ($conexion->query("SELECT * FROM libros ORDER BY titulo")->fetch_all(MYSQLI_ASSOC));   // ← sustituido

// Sin búsqueda:
// $resultado = $conexion->query("SELECT * FROM libros ORDER BY titulo");
// $libros = $resultado->fetch_all(MYSQLI_ASSOC);

// Con búsqueda (prepared statement):
// $stmt = $conexion->prepare("SELECT * FROM libros WHERE titulo LIKE ? OR autor LIKE ? ORDER BY titulo");
// $like = "%$busqueda%";
// $stmt->bind_param('ss', $like, $like);"
// $stmt->execute();
// $libros = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);


$libros = $conexion->query("SELECT * FROM libros WHERE titulo like '%$busqueda' or autor like '%$busqueda' ORDER BY titulo");


// ------------------------------------------------------------
// TODO 3: Si llega ?prestar=ID → UPDATE disponible=0 y prestado_a
//         Si llega ?devolver=ID → UPDATE disponible=1 y prestado_a=NULL
// ------------------------------------------------------------
if (isset($_GET['prestar'])) {
    $id = (int)$_GET['prestar'];
    // TODO 3a: UPDATE libros SET disponible=0, prestado_a='Alguien'
    //          WHERE id=?

    $conexion->query("UPDATE libros SET disponible=0, prestado_a= 'Alguien' WHERE id = '$id'");
    header('LOcation: index.php');
    exit;
}

if (isset($_GET['devolver'])) {
    $id = (int)$_GET['devolver'];
    // TODO 3b: UPDATE libros SET disponible=1, prestado_a=NULL WHERE id=?
    $conexion->query("UPDATE libros SET disponible=1, prestado_a=NULL WHERE id = '$id'");
    header('LOcation: index.php');
    exit;
}

// ------------------------------------------------------------
// TODO 4: Si llega ?borrar=ID → DELETE
// ------------------------------------------------------------
if (isset($_GET['borrar'])) {
    $id = (int)$_GET['borrar'];
    // TODO 4: DELETE FROM libros WHERE id=?
    //         Luego header('Location: index.php'); exit;
    $conexion->query("DELETE FROM libros WHERE id = '$id'");
    header('LOcation: index.php');
    exit;

}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 2rem auto; padding: 0 1rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: .6rem; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #eee; }
        tr.prestado { background: #fdeaea; }
        a, button { margin-right: .3rem; }
        form { display: inline; }
        .flash { padding: .6rem; border-radius: 4px; margin: 1rem 0; }
        .ok { background: #d4edda; } .error { background: #f8d7da; }
    </style>
</head>
<body>

<h1>📚 Biblioteca</h1>

<?php if (isset($_GET['msg'])): ?>
    <div class="flash <?= $_GET['ok'] ?? '' === '1' ? 'ok' : 'error' ?>">
        <?= htmlspecialchars($_GET['msg']) ?>
    </div>
<?php endif; ?>

<!-- Formulario de búsqueda -->
<form method="get">
    <input type="text" name="q" placeholder="Buscar por título o autor"
           value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
    <button type = "submit">🔍 Buscar</button>
    <a href="index.php">Limpiar</a>
</form>

<!-- Botón nuevo libro -->
<p><a href="nuevo.php">➕ Añadir libro</a></p>


<!-- Tabla -->
<table>
    <tr>
        <th>Título</th><th>Autor</th><th>Estado</th><th>Acciones</th>
    </tr>
    <?php foreach ($libros as $l): ?>
    <tr class="<?= $l['disponible'] ? '' : 'prestado' ?>">
        <td><?= htmlspecialchars($l['titulo']) ?></td>
        <td><?= htmlspecialchars($l['autor']) ?></td>
        <td>
            <?php if ($l['disponible']): ?>
                ✅ Disponible
            <?php else: ?>
                📕 Prestado a <?= htmlspecialchars($l['prestado_a']) ?>
            <?php endif; ?>
        </td>
        <td>
            <?php if ($l['disponible']): ?>
                <a href="index.php?prestar=<?= $l['id'] ?>">📤 Prestar</a>
            <?php else: ?>
                <a href="index.php?devolver=<?= $l['id'] ?>">📥 Devolver</a>
            <?php endif; ?>
            <a href="index.php?borrar=<?= $l['id'] ?>"
               onclick="return confirm('¿Borrar?')">🗑️</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
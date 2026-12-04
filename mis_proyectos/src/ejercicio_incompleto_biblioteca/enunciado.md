# Biblioteca simplificada

## Paso 0 — Base de datos (ejecutar una vez en phpMyAdmin)

```sql
// -----------------------------------
CREATE DATABASE IF NOT EXISTS biblioteca
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE biblioteca;

CREATE TABLE libros (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    titulo     VARCHAR(150) NOT NULL,
    autor      VARCHAR(100) NOT NULL,
    disponible TINYINT(1) NOT NULL DEFAULT 1,
    prestado_a VARCHAR(100) DEFAULT NULL
);

INSERT INTO libros (titulo, autor) VALUES
('Cien años de soledad', 'García Márquez'),
('1984',                 'George Orwell'),
('El Quijote',           'Cervantes'),
('Fahrenheit 451',       'Ray Bradbury');
```

---

## Archivo 1: `db.php` — TODO 1

```php
<?php
// ============================================================
// db.php — Conexión a la base de datos
// ============================================================
// TODO 1: conecta con MySQLi y comprueba el error
// ============================================================

$conexion = null;   // ← sustituye esta línea

// Pistas:
// $conexion = new mysqli('localhost', 'root', '', 'biblioteca');
// if ($conexion->connect_error) {
//     die('Error: ' . $conexion->connect_error);
// }
```

---

## 📄 Archivo 2: `index.php` — Listado + búsqueda + borrar + prestar/devolver

```php
<?php
require 'db.php';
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

<h1>Biblioteca</h1>

<?php if (isset($_GET['msg'])): ?>
    <div class="flash <?= $_GET['ok'] ?? '' === '1' ? 'ok' : 'error' ?>">
        <?= htmlspecialchars($_GET['msg']) ?>
    </div>
<?php endif; ?>

<!-- Formulario de búsqueda -->
<form method="get">
    <input type="text" name="q" placeholder="Buscar por título o autor"
           value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
    <button>Buscar</button>
    <a href="index.php">Limpiar</a>
</form>

<!-- Botón nuevo libro -->
<p><a href="nuevo.php">➕ Añadir libro</a></p>

<?php
// ------------------------------------------------------------
// TODO 2: SELECT de todos los libros (o filtrados por búsqueda)
// ------------------------------------------------------------
$busqueda = trim($_GET['q'] ?? '');
$libros = [];   // ← sustituye

// Sin búsqueda:
// $resultado = $conexion->query("SELECT * FROM libros ORDER BY titulo");
// $libros = $resultado->fetch_all(MYSQLI_ASSOC);

// Con búsqueda (prepared statement):
// $stmt = $conexion->prepare("SELECT * FROM libros WHERE titulo LIKE ? OR autor LIKE ? ORDER BY titulo");
// $like = "%$busqueda%";
// $stmt->bind_param('ss', $like, $like);
// $stmt->execute();
// $libros = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// ------------------------------------------------------------
// TODO 3: Si llega ?prestar=ID → UPDATE disponible=0 y prestado_a
//         Si llega ?devolver=ID → UPDATE disponible=1 y prestado_a=NULL
// ------------------------------------------------------------
if (isset($_GET['prestar'])) {
    $id = (int)$_GET['prestar'];
    // TODO 3a: UPDATE libros SET disponible=0, prestado_a='Alguien'
    //          WHERE id=?
}

if (isset($_GET['devolver'])) {
    $id = (int)$_GET['devolver'];
    // TODO 3b: UPDATE libros SET disponible=1, prestado_a=NULL WHERE id=?
}

// ------------------------------------------------------------
// TODO 4: Si llega ?borrar=ID → DELETE
// ------------------------------------------------------------
if (isset($_GET['borrar'])) {
    $id = (int)$_GET['borrar'];
    // TODO 4: DELETE FROM libros WHERE id=?
    //         Luego header('Location: index.php'); exit;
}
?>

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
```

---

## Archivo 3: `nuevo.php` — Formulario de alta

```php
<?php
require 'db.php';

// ------------------------------------------------------------
// TODO 5: Si llega POST → INSERT del nuevo libro
// ------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $autor  = trim($_POST['autor']  ?? '');

    if ($titulo !== '' && $autor !== '') {
        // TODO 5: INSERT INTO libros (titulo, autor) VALUES (?, ?)
        // $stmt = $conexion->prepare(...);
        // $stmt->bind_param('ss', $titulo, $autor);
        // $stmt->execute();

        // Redirigir con header + exit
        // header('Location: index.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo libro</title>
    <style>
        body { font-family: sans-serif; max-width: 500px; margin: 2rem auto; }
        label { display: block; margin: .8rem 0; }
        input { display: block; width: 100%; padding: .4rem; margin-top: .2rem; }
        button { padding: .5rem 1rem; }
    </style>
</head>
<body>
<h1>➕ Nuevo libro</h1>
<form method="post">
    <label>Título <input type="text" name="titulo" required></label>
    <label>Autor  <input type="text" name="autor"  required></label>
    <button>Guardar</button>
    <a href="index.php">Cancelar</a>
</form>
</body>
</html>
```

---

## Los 8 TODOs a rellenar:

| # | Dónde | Qué |
| :--- | :--- | :--- |
| 1 | `db.php` | Conectar con `new mysqli()` |
| 2 | `index.php` | `SELECT` de todos los libros (+ `LIKE` si búsqueda) |
| 3a | `index.php` | `UPDATE` para prestar (`disponible=0`) |
| 3b | `index.php` | `UPDATE` para devolver (`disponible=1`) |
| 4 | `index.php` | `DELETE` para borrar |
| 5 | `nuevo.php` | `INSERT` de nuevo libro |
| (extra) | `index.php` | Redirigir con `header()` tras cada cambio |

Los huecos 3a, 3b, 4 y 5 están en el mismo sitio → se pueden hacer rápido.
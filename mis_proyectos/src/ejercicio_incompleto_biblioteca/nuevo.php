<?php
require 'db.php';

// ------------------------------------------------------------
// TODO 5: Si llega POST → INSERT del nuevo libro
// ------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $autor  = trim($_POST['autor']  ?? '');

    if ($titulo !== '' && $autor !== '') {
        // TODO 5: INSERT INTO libros (titulo, autor) VALUES (?, ?).
        $conexion->query("INSERT INTO libros (titulo, autor) VALUES ('$titulo',' $autor')");
        // $stmt = $conexion->prepare(...);
        // $stmt->bind_param('ss', $titulo, $autor);
        // $stmt->execute();

        // Redirigir con header + exit
        // header('Location: index.php'); exit;
        header('Location: index.php');
        exit();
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
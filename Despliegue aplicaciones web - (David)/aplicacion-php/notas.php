<?php
declare(strict_types=1);

session_start();

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

if (!isset($_SESSION["notas"]) || !is_array($_SESSION["notas"])) {
  $_SESSION["notas"] = [];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nota = trim((string)($_POST["nota"] ?? ""));
  if ($nota === "") {
    $_SESSION["flash"] = "La nota no puede estar vacía.";
    header("Location: /");
    exit;
  }
  if (mb_strlen($nota) > 80) {
    $_SESSION["flash"] = "La nota supera el máximo permitido (80 caracteres).";
    header("Location: /");
    exit;
  }

  $_SESSION["notas"][] = [
    "texto" => $nota,
    "ts" => time(),
  ];

  $_SESSION["flash"] = "Nota guardada en sesión correctamente.";
  header("Location: /notas.php");
  exit;
}

if (isset($_GET["del"])) {
  $idx = (int)$_GET["del"];
  if ($idx >= 0 && $idx < count($_SESSION["notas"])) {
    array_splice($_SESSION["notas"], $idx, 1);
    $_SESSION["flash"] = "Nota eliminada.";
  } else {
    $_SESSION["flash"] = "Índice de nota no válido.";
  }
  header("Location: /notas.php");
  exit;
}

$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);

$notas = $_SESSION["notas"];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Notas · MiniWeb Docker (PHP)</title>
  <link rel="stylesheet" href="/assets/css/style.css">
  <script defer src="/assets/js/app.js"></script>
</head>
<body>
  <header class="container">
    <div class="brand">
      <div class="logo">D</div>
      <div>
        <h1>Notas (sesión)</h1>
        <p class="muted">Persisten mientras la sesión esté activa</p>
      </div>
    </div>

    <nav class="nav">
      <a class="nav-link" href="/">Inicio</a>
      <a class="nav-link active" href="/notas.php">Notas</a>
    </nav>
  </header>

  <main class="container">
    <?php if ($flash): ?>
      <div class="alert"><?= h($flash) ?></div>
    <?php endif; ?>

    <section class="card">
      <h2>Listado</h2>

      <?php if (count($notas) === 0): ?>
        <p class="muted">No hay notas todavía. Crear una desde la página de inicio.</p>
      <?php else: ?>
        <table class="table">
          <thead>
            <tr>
              <th>#</th>
              <th>Texto</th>
              <th>Creada</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($notas as $i => $n): ?>
              <tr>
                <td><?= (int)$i ?></td>
                <td><?= h((string)$n["texto"]) ?></td>
                <td><?= h(date("Y-m-d H:i:s", (int)$n["ts"])) ?></td>
                <td><a class="btn btn-secondary" href="/notas.php?del=<?= (int)$i ?>">Eliminar</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>

      <p class="muted small">
        Dato útil para teoría: esto no usa base de datos. La “persistencia” aquí no es real; depende de sesión/contendor.
      </p>
    </section>

    <section class="card">
      <h2>Endpoint de diagnóstico</h2>
      <p class="muted">Para ver más peticiones en logs:</p>
      <button id="btnTime" class="btn" type="button">Consultar hora del servidor (JSON)</button>
      <pre id="timeOut" class="code" aria-live="polite"></pre>
    </section>
  </main>

  <footer class="container footer">
    <span class="muted">Práctica de Despliegue · Docker + PHP</span>
  </footer>
</body>
</html>

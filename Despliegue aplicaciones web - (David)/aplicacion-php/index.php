<?php
declare(strict_types=1);

session_start();

$appName = "MiniWeb Docker (PHP)";
$subtitle = "Aplicación de ejemplo para prácticas de despliegue";

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= h($appName) ?></title>
  <link rel="stylesheet" href="/assets/css/style.css">
  <script defer src="/assets/js/app.js"></script>
</head>
<body>
  <header class="container">
    <div class="brand">
      <div class="logo">D</div>
      <div>
        <h1><?= h($appName) ?></h1>
        <p class="muted"><?= h($subtitle) ?></p>
      </div>
    </div>

    <nav class="nav">
      <a class="nav-link active" href="/">Inicio</a>
      <a class="nav-link" href="/notas.php">Notas (sesión)</a>
    </nav>
  </header>

  <main class="container">
    <?php if ($flash): ?>
      <div class="alert"><?= h($flash) ?></div>
    <?php endif; ?>

    <section class="card">
      <h2>Comprobaciones rápidas</h2>
      <ul class="checklist">
        <li><strong>PHP activo:</strong> esta página se genera en servidor.</li>
        <li><strong>CSS/JS:</strong> se cargan recursos desde <code>/assets</code>.</li>
        <li><strong>Endpoint API:</strong> el botón consulta <code>/api/time.php</code> y muestra JSON.</li>
      </ul>

      <div class="grid">
        <div class="panel">
          <h3>Datos del servidor</h3>
          <p><span class="label">Hostname:</span> <span class="value"><?= h(gethostname() ?: "desconocido") ?></span></p>
          <p><span class="label">PHP:</span> <span class="value"><?= h(PHP_VERSION) ?></span></p>
          <p><span class="label">Fecha servidor:</span> <span class="value"><?= h(date("Y-m-d H:i:s")) ?></span></p>
        </div>

        <div class="panel">
          <h3>Probar API (para ver logs)</h3>
          <p class="muted">Al pulsar, el navegador hará una petición HTTP adicional.</p>
          <button id="btnTime" class="btn" type="button">Consultar hora del servidor (JSON)</button>
          <pre id="timeOut" class="code" aria-live="polite"></pre>
        </div>
      </div>
    </section>

    <section class="card">
      <h2>Mini formulario (validación servidor)</h2>
      <p class="muted">No se guarda en base de datos. Sirve para comprobar POST y validación.</p>

      <form class="form" method="post" action="/notas.php">
        <label>
          Texto de nota (se guardará en sesión)
          <input name="nota" maxlength="80" required placeholder="Ejemplo: Revisar docker logs">
        </label>
        <button class="btn" type="submit">Guardar nota en sesión</button>
      </form>

      <p class="muted small">
        Ir a <a href="/notas.php">Notas</a> para ver el resultado. Si se reinicia el contenedor, la sesión puede cambiar.
      </p>
    </section>
  </main>

  <footer class="container footer">
    <span class="muted">Práctica de Despliegue · Docker + PHP</span>
  </footer>
</body>
</html>

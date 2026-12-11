<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Fase 2 - Gestor de tareas</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <main class="container">
    <header class="header">
      <h1>Gestor de tareas</h1>
      <p class="subtitle">Aplicación web + base de datos en Docker Compose</p>
      <div class="status" id="dbStatus">Comprobando conexión con la base de datos…</div>
    </header>

    <section class="card">
      <form id="taskForm" autocomplete="off">
        <label for="title">Nueva tarea</label>
        <div class="row">
          <input id="title" name="title" type="text" maxlength="200" placeholder="Escribe una tarea y pulsa Añadir" required>
          <button type="submit">Añadir</button>
        </div>
        <div class="hint">Las tareas se guardan en la base de datos y deben mantenerse tras reiniciar el entorno.</div>
      </form>
    </section>

    <section class="card">
      <div class="cardTitle">Listado</div>
      <div id="list" class="list"></div>
      <div id="empty" class="empty hidden">No hay tareas. Añade una para probar.</div>
      <div id="errorBox" class="error hidden"></div>
    </section>

    <footer class="footer">
      <span>Endpoints: <code>api.php?action=list</code>, <code>add</code>, <code>toggle</code>, <code>delete</code>, <code>health</code></span>
    </footer>
  </main>

  <script src="assets/app.js"></script>
</body>
</html>

<?php
$hora = date("H:i:s");
$fecha = date("d/m/Y");
$php = phpversion();

$frases = [
  "Hoy se despliega sin instalar nada.",
  "Si funciona aquí, funciona en todos.",
  "Docker: caja limpia, web limpia.",
  "Apache + PHP en modo contenedor.",
];

$frase = $frases[array_rand($frases)];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>DockWeb — Mini panel</title>
  <style>
    body{
      margin:0;
      font-family:system-ui,Segoe UI,Roboto;
      background:#0b1020;
      color:#e8ecff;
    }
    .wrap{
      max-width:900px;
      margin:0 auto;
      padding:24px;
    }
    .card{
      background:rgba(255,255,255,.06);
      border:1px solid rgba(255,255,255,.12);
      border-radius:16px;
      padding:20px;
    }
    h1{margin:0}
    .badge{
      display:inline-block;
      margin-right:6px;
      padding:4px 10px;
      border-radius:999px;
      background:rgba(255,255,255,.12);
      font-size:12px;
    }
    button{
      margin-top:18px;
      padding:10px 16px;
      font-size:15px;
      border-radius:10px;
      border:none;
      cursor:pointer;
      background:linear-gradient(135deg,#f59e0b,#ef4444);
      color:white;
    }
    #mensaje{
      display:none;
      margin-top:16px;
      padding:16px;
      border-radius:12px;
      background:rgba(255,255,255,.12);
      font-size:18px;
      text-align:center;
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <h1>🐳 DockWeb — Mini panel</h1>
      <p><?= htmlspecialchars($frase) ?></p>

      <div>
        <span class="badge">PHP <?= $php ?></span>
        <span class="badge"><?= $fecha ?> <?= $hora ?></span>
      </div>

      <button onclick="mostrarMensaje()">Mensaje especial</button>

      <div id="mensaje">
        🎅 <strong>¡Feliz Navidad!</strong><br>
        Disfruta mucho de estas vacaciones y descansa 🎁
      </div>
    </div>
  </div>

  <script>
    function mostrarMensaje() {
      const msg = document.getElementById("mensaje");
      msg.style.display = msg.style.display === "none" ? "block" : "none";
    }
  </script>
</body>
</html>

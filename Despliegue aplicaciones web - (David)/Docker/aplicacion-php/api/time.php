<?php
declare(strict_types=1);

header("Content-Type: application/json; charset=utf-8");

echo json_encode([
  "server_time" => date("Y-m-d H:i:s"),
  "unix" => time(),
  "hostname" => gethostname() ?: "desconocido",
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

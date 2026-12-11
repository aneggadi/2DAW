(async () => {
  const btn = document.getElementById("btnTime");
  const out = document.getElementById("timeOut");
  if (!btn || !out) return;

  btn.addEventListener("click", async () => {
    out.textContent = "Consultando...";
    try {
      const res = await fetch("/api/time.php", { cache: "no-store" });
      const data = await res.json();
      out.textContent = JSON.stringify(data, null, 2);
    } catch (e) {
      out.textContent = "Error al consultar la API";
    }
  });
})();

async function api(action, payload = null) {
  const url = `api.php?action=${encodeURIComponent(action)}`;
  const opts = payload
    ? { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify(payload) }
    : { method: "GET" };

  const res = await fetch(url, opts);
  const data = await res.json().catch(() => ({}));
  if (!res.ok || data.ok === false) {
    const msg = data.error || `Error HTTP ${res.status}`;
    throw new Error(data.detail ? `${msg}: ${data.detail}` : msg);
  }
  return data;
}

function el(tag, className, text) {
  const node = document.createElement(tag);
  if (className) node.className = className;
  if (text !== undefined) node.textContent = text;
  return node;
}

function setHidden(id, hidden) {
  const node = document.getElementById(id);
  node.classList.toggle("hidden", hidden);
}

function setError(message) {
  const box = document.getElementById("errorBox");
  if (!message) {
    setHidden("errorBox", true);
    box.textContent = "";
    return;
  }
  box.textContent = message;
  setHidden("errorBox", false);
}

async function refresh() {
  setError("");
  const list = document.getElementById("list");
  list.innerHTML = "";

  const data = await api("list");
  const tasks = data.tasks || [];

  setHidden("empty", tasks.length !== 0);

  tasks.forEach(t => {
    const row = el("div", "item");
    const left = el("div", "left");

    const chk = el("input");
    chk.type = "checkbox";
    chk.checked = !!Number(t.is_done);
    chk.addEventListener("change", async () => {
      try {
        await api("toggle", { id: t.id });
        await refresh();
      } catch (e) {
        setError(e.message);
        chk.checked = !chk.checked;
      }
    });

    const title = el("div", "title", t.title);
    if (chk.checked) title.classList.add("done");

    left.appendChild(chk);
    left.appendChild(title);

    const del = el("button", "danger", "Borrar");
    del.type = "button";
    del.addEventListener("click", async () => {
      try {
        await api("delete", { id: t.id });
        await refresh();
      } catch (e) {
        setError(e.message);
      }
    });

    row.appendChild(left);
    row.appendChild(del);
    list.appendChild(row);
  });
}

async function checkDb() {
  const box = document.getElementById("dbStatus");
  try {
    const data = await api("health");
    box.textContent = data.message || "DB connection OK";
    box.classList.remove("bad");
    box.classList.add("ok");
  } catch (e) {
    box.textContent = `Sin conexión con la base de datos (${e.message})`;
    box.classList.remove("ok");
    box.classList.add("bad");
  }
}

document.getElementById("taskForm").addEventListener("submit", async (ev) => {
  ev.preventDefault();
  const input = document.getElementById("title");
  const title = input.value.trim();
  if (!title) return;

  try {
    await api("add", { title });
    input.value = "";
    await refresh();
  } catch (e) {
    setError(e.message);
  }
});

(async () => {
  await checkDb();
  await refresh();
})();

(function () {
    const originalLog = console.log.bind(console);
    const lineasPendientes = [];

    function formatearArgs(args) {
        return args
            .map((arg) => {
                if (typeof arg === "object" && arg !== null) {
                    try {
                        return JSON.stringify(arg);
                    } catch {
                        return String(arg);
                    }
                }
                return String(arg);
            })
            .join(" ");
    }

    function pintarLinea(texto) {
        const salida = document.getElementById("consola-salida");
        if (!salida) {
            lineasPendientes.push(texto);
            return;
        }
        salida.textContent += (salida.textContent ? "\n" : "") + texto;
        salida.scrollTop = salida.scrollHeight;
    }

    console.log = function (...args) {
        originalLog(...args);
        pintarLinea(formatearArgs(args));
    };

    window.addEventListener("DOMContentLoaded", () => {
        const salida = document.getElementById("consola-salida");
        if (salida && lineasPendientes.length > 0) {
            lineasPendientes.forEach((linea) => pintarLinea(linea));
            lineasPendientes.length = 0;
        }

        const btnLimpiar = document.getElementById("btn-limpiar-consola");
        if (btnLimpiar && salida) {
            btnLimpiar.addEventListener("click", () => {
                salida.textContent = "";
            });
        }
    });
})();

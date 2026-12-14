class Jugador {
    constructor(nombre, posicion, numero, puntuacion) {
        this.nombre = nombre;
        this.posicion = posicion;
        this.numero = numero;
        this.puntuacion = puntuacion;
        this.estado = true; // true = sano, false = lesionado
        this.partidosJugados = 0;
    }

    mostrarInformacion() {
        const textoEstado = this.estado ? "sano" : "lesionado";
        console.log(
            `#${this.numero} ${this.nombre} (${this.posicion}) | Puntuación: ${this.puntuacion} | Estado: ${textoEstado} | Partidos jugados: ${this.partidosJugados}`
        );
    }

    jugarPartido() {
        this.partidosJugados += 1;
        if (Math.random() < 0.05) {
            this.estado = false;
            console.log(`¡${this.nombre} (#${this.numero}) se ha lesionado durante el partido!`);
        }
    }

    recuperacion() {
        if (!this.estado) {
            this.estado = true;
            console.log(`${this.nombre} (#${this.numero}) se ha recuperado de su lesión.`);
        }
    }
}

class Equipo {
    constructor(nombre) {
        this.nombre = nombre;
        this.jugadores = [];
        this.partidosGanados = 0;
        this.partidosEmpatados = 0;
        this.partidosPerdidos = 0;
    }

    agregarJugador(jugador) {
        if (!(jugador instanceof Jugador)) {
            console.log("Error: El objeto proporcionado no es un Jugador válido.");
            return false;
        }
        if (this.buscarJugador(jugador.numero) !== null) {
            console.log(
                `Error (${this.nombre}): Ya existe un jugador con el dorsal ${jugador.numero}.`
            );
            return false;
        }
        this.jugadores.push(jugador);
        return true;
    }

    eliminarJugador(numero) {
        const indice = this.jugadores.findIndex((j) => j.numero === numero);
        if (indice === -1) {
            console.log(
                `No se encontró ningún jugador con el dorsal ${numero} en ${this.nombre}.`
            );
            return false;
        }
        const [eliminado] = this.jugadores.splice(indice, 1);
        console.log(`Jugador ${eliminado.nombre} (#${numero}) eliminado de ${this.nombre}.`);
        return true;
    }

    buscarJugador(numero) {
        return this.jugadores.find((j) => j.numero === numero) || null;
    }

    mostrarPlantilla() {
        console.log(`=== Plantilla de ${this.nombre} ===`);
        if (this.jugadores.length === 0) {
            console.log("No hay jugadores en la plantilla.");
            return;
        }
        this.jugadores.forEach((jugador) => jugador.mostrarInformacion());
    }

    listaJugadoresSanos() {
        return this.jugadores.filter((jugador) => jugador.estado);
    }

    jugarPartido(otroEquipo) {
        if (!(otroEquipo instanceof Equipo)) {
            console.log("Error: El rival debe ser un objeto de la clase Equipo.");
            return;
        }

        // 1. Obtener jugadores sanos de ambos equipos
        const sanosLocal = this.listaJugadoresSanos();
        const sanosVisitante = otroEquipo.listaJugadoresSanos();

        // 2. Todos los jugadores sanos disputan el partido
        sanosLocal.forEach((jugador) => jugador.jugarPartido());
        sanosVisitante.forEach((jugador) => jugador.jugarPartido());

        // 3. Calcular puntuación total de los jugadores participantes
        const puntuacionLocal = sanosLocal.reduce((total, j) => total + j.puntuacion, 0);
        const puntuacionVisitante = sanosVisitante.reduce((total, j) => total + j.puntuacion, 0);

        // 4 y 5. Comparar puntuaciones y actualizar estadísticas
        let resultadoFinal;
        if (puntuacionLocal > puntuacionVisitante) {
            this.partidosGanados += 1;
            otroEquipo.partidosPerdidos += 1;
            resultadoFinal = `Victoria para ${this.nombre}`;
        } else if (puntuacionVisitante > puntuacionLocal) {
            this.partidosPerdidos += 1;
            otroEquipo.partidosGanados += 1;
            resultadoFinal = `Victoria para ${otroEquipo.nombre}`;
        } else {
            this.partidosEmpatados += 1;
            otroEquipo.partidosEmpatados += 1;
            resultadoFinal = "Empate";
        }

        // 6. Mostrar resultado del partido
        console.log(
            `Resultado: ${this.nombre} (${puntuacionLocal} pts) vs ${otroEquipo.nombre} (${puntuacionVisitante} pts) -> ${resultadoFinal}`
        );
    }
}

// Pruebas Ejercicio 5
const equipoA = new Equipo("Atlético JS");
const equipoB = new Equipo("Real DOM");

equipoA.agregarJugador(new Jugador("Carlos", "Portero", 1, 82));
equipoA.agregarJugador(new Jugador("Marcos", "Defensa", 4, 80));
equipoA.agregarJugador(new Jugador("Lucía", "Centrocampista", 8, 88));
equipoA.agregarJugador(new Jugador("Sofía", "Delantera", 9, 90));
equipoA.agregarJugador(new Jugador("Duplicado", "Defensa", 4, 75)); // Dorsal repetido

equipoB.agregarJugador(new Jugador("David", "Portero", 1, 80));
equipoB.agregarJugador(new Jugador("Elena", "Defensa", 5, 84));
equipoB.agregarJugador(new Jugador("Pablo", "Centrocampista", 10, 87));
equipoB.agregarJugador(new Jugador("Marta", "Delantera", 11, 86));

// Probar búsqueda y eliminación
console.log("Búsqueda dorsal 8 en Atlético JS:", equipoA.buscarJugador(8)?.nombre);
console.log("Búsqueda dorsal 99 en Atlético JS:", equipoA.buscarJugador(99));
equipoA.eliminarJugador(99); // No existe

// Simular una lesión previa y una recuperación posterior
const marcos = equipoA.buscarJugador(4);
marcos.estado = false;

equipoA.mostrarPlantilla();
equipoB.mostrarPlantilla();

console.log("\n--- Partido 1 (con Marcos lesionado) ---");
equipoA.jugarPartido(equipoB);

marcos.recuperacion();
console.log("\n--- Partido 2 (con Marcos recuperado) ---");
equipoA.jugarPartido(equipoB);

console.log(
    `\nEstadísticas ${equipoA.nombre}: G=${equipoA.partidosGanados}, E=${equipoA.partidosEmpatados}, P=${equipoA.partidosPerdidos}`
);
console.log(
    `Estadísticas ${equipoB.nombre}: G=${equipoB.partidosGanados}, E=${equipoB.partidosEmpatados}, P=${equipoB.partidosPerdidos}`
);

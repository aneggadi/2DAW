class Personaje {
    constructor(nombre, vida = 100, nivel = 1) {
        this.nombre = nombre;
        this.vida = Math.max(0, Math.min(100, vida));
        this.nivel = nivel;
        this.vivo = this.vida > 0;
    }

    recibirDanio(cantidad) {
        if (cantidad <= 0) return;
        this.vida = Math.max(0, this.vida - cantidad);
        this.actualizarEstado();
    }

    curar(cantidad) {
        if (cantidad <= 0) return;
        this.vida = Math.min(100, this.vida + cantidad);
        this.actualizarEstado();
    }

    actualizarEstado() {
        this.vivo = this.vida > 0;
    }

    subirNivel() {
        this.nivel += 1;
    }

    mostrarEstado() {
        const estado = this.vivo ? "Vivo" : "Derrotado";
        console.log(
            `Personaje: ${this.nombre} | Nivel: ${this.nivel} | Vida: ${this.vida}/100 | Estado: ${estado}`
        );
    }
}

class Guerrero extends Personaje {
    constructor(nombre, vida = 100, nivel = 1, fuerza = 10) {
        super(nombre, vida, nivel);
        this.fuerza = fuerza;
    }

    atacar(personaje) {
        if (!this.vivo) {
            console.log(`${this.nombre} no puede atacar porque está derrotado.`);
            return;
        }
        if (!personaje.vivo) {
            console.log(`${this.nombre} no puede atacar a ${personaje.nombre} porque ya está derrotado.`);
            return;
        }
        const danio = this.fuerza * this.nivel;
        console.log(`${this.nombre} ataca a ${personaje.nombre} causando ${danio} puntos de daño.`);
        personaje.recibirDanio(danio);
    }
}

class Mago extends Personaje {
    constructor(nombre, vida = 100, nivel = 1) {
        super(nombre, vida, nivel);
        this.mana = 60;
    }

    lanzarHechizo(personaje) {
        if (!this.vivo) {
            console.log(`${this.nombre} no puede lanzar un hechizo porque está derrotado.`);
            return;
        }
        if (!personaje.vivo) {
            console.log(`${this.nombre} no puede lanzar un hechizo sobre ${personaje.nombre} porque ya está derrotado.`);
            return;
        }
        if (this.mana < 20) {
            console.log(`${this.nombre} no tiene suficiente maná (${this.mana}/20 requeridos) para lanzar el hechizo.`);
            return;
        }
        this.mana -= 20;
        console.log(`${this.nombre} lanza un hechizo sobre ${personaje.nombre} (30 de daño). Maná restante: ${this.mana}`);
        personaje.recibirDanio(30);
    }

    recuperarMana(cantidad) {
        if (cantidad <= 0) return;
        this.mana = Math.min(100, this.mana + cantidad);
    }
}

// Pruebas Ejercicio 3
const guerrero = new Guerrero("Aragorn", 100, 2, 15);
const mago = new Mago("Gandalf", 80, 1);

guerrero.mostrarEstado();
mago.mostrarEstado();

guerrero.atacar(mago); // 15 * 2 = 30 de daño -> vida mago 50
mago.lanzarHechizo(guerrero); // 30 de daño -> vida guerrero 70, maná 40
mago.curar(35); // Vida mago 85
mago.lanzarHechizo(guerrero); // 30 de daño -> vida guerrero 40, maná 20
mago.lanzarHechizo(guerrero); // 30 de daño -> vida guerrero 10, maná 0
mago.lanzarHechizo(guerrero); // Sin maná suficiente

mago.recuperarMana(120); // Tope en 100
console.log(`Maná de ${mago.nombre}: ${mago.mana}/100`);

guerrero.subirNivel(); // Nivel 3 -> daño 45
guerrero.atacar(mago); // 45 de daño -> vida mago 40
guerrero.atacar(mago); // 45 de daño -> vida mago 0 (derrotado)
guerrero.atacar(mago); // Objetivo ya derrotado
mago.lanzarHechizo(guerrero); // Mago derrotado

guerrero.mostrarEstado();
mago.mostrarEstado();

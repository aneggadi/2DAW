class Vehiculo {
    constructor(marca, modelo) {
        this.marca = marca;
        this.modelo = modelo;
        this.velocidad = 0;
    }

    acelerar() {
        this.velocidad += 10;
    }

    frenar() {
        this.velocidad = Math.max(0, this.velocidad - 10);
    }
}

class Coche extends Vehiculo {
    constructor(marca, modelo, numeroPuertas) {
        super(marca, modelo);
        this.numeroPuertas = numeroPuertas;
    }

    mostrarInformacion() {
        console.log(
            `Coche: ${this.marca} ${this.modelo} | Puertas: ${this.numeroPuertas} | Velocidad: ${this.velocidad} km/h`
        );
    }
}

class Moto extends Vehiculo {
    constructor(marca, modelo, cilindrada) {
        super(marca, modelo);
        this.cilindrada = cilindrada;
    }

    mostrarInformacion() {
        console.log(
            `Moto: ${this.marca} ${this.modelo} | Cilindrada: ${this.cilindrada} cc | Velocidad: ${this.velocidad} km/h`
        );
    }
}

// Pruebas Ejercicio 1
const coche = new Coche("Toyota", "Corolla", 5);
const moto = new Moto("Yamaha", "MT-07", 689);

coche.mostrarInformacion();
coche.acelerar();
coche.acelerar();
coche.frenar();
coche.mostrarInformacion();

moto.mostrarInformacion();
moto.acelerar();
moto.acelerar();
moto.acelerar();
moto.frenar();
moto.mostrarInformacion();

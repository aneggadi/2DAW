class Componente {
    constructor(tipo, marca, modelo, precio) {
        this.tipo = tipo;
        this.marca = marca;
        this.modelo = modelo;
        this.precio = precio;
    }

    mostrar() {
        console.log(`${this.tipo} | ${this.marca} ${this.modelo} | ${this.precio.toFixed(2)}€`);
    }
}

class Ordenador {
    constructor() {
        this.componentes = [];
    }

    agregarComponente(tipo, marca, modelo, precio) {
        const componente = new Componente(tipo, marca, modelo, precio);
        this.componentes.push(componente);
    }

    mostrarComponentes() {
        if (this.componentes.length === 0) {
            console.log("El ordenador no tiene componentes.");
            return;
        }
        console.log("--- Componentes del ordenador ---");
        this.componentes.forEach((comp) => comp.mostrar());
    }

    mostrarComponentesPorTipo(tipo) {
        const filtrados = this.componentes.filter(
            (comp) => comp.tipo.toLowerCase() === tipo.toLowerCase()
        );
        console.log(`--- Componentes de tipo "${tipo}" ---`);
        if (filtrados.length === 0) {
            console.log(`No hay componentes de tipo "${tipo}".`);
            return;
        }
        filtrados.forEach((comp) => comp.mostrar());
    }

    calcularPrecio() {
        const total = this.componentes.reduce((acum, comp) => acum + comp.precio, 0);
        console.log(`Precio total del ordenador: ${total.toFixed(2)}€`);
        return total;
    }
}

// Pruebas Ejercicio 4
const miPC = new Ordenador();
miPC.agregarComponente("CPU", "AMD", "Ryzen 7 7800X3D", 389.99);
miPC.agregarComponente("GPU", "NVIDIA", "RTX 4070 Super", 649.00);
miPC.agregarComponente("RAM", "Corsair", "Vengeance 16GB DDR5", 64.50);
miPC.agregarComponente("RAM", "Corsair", "Vengeance 16GB DDR5", 64.50);
miPC.agregarComponente("SSD", "Samsung", "990 PRO 1TB", 109.90);

miPC.mostrarComponentes();
miPC.mostrarComponentesPorTipo("RAM");
miPC.mostrarComponentesPorTipo("Placa Base");
miPC.calcularPrecio();

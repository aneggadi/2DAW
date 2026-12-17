

class Producto {
    constructor(nombre, precio, iva) {
        this.nombre = nombre;
        this.codigo = Math.floor(Math.random() * 1000) + 1;
        this.precio = precio;
        this.iva = iva;
        this.descuento = 0;
    }

    modificarPrecio(nuevoPrecio) {
        this.precio = nuevoPrecio;
        this.descuento = 0;
    }

    aplicarDescuento(porcentaje) {
        this.descuento = porcentaje;
    }

    calcularPrecioConIVA() {
        return this.precio * (1 + this.iva / 100);
    }

    calcularPrecioFinal() {
        return this.calcularPrecioConIVA() * (1 - this.descuento / 100);
    }

    mostrarInformacion() {
        console.log(`Nombre: ${this.nombre}, código: ${this.codigo}, precio sin IVA: ${this.precio}, IVA: ${this.iva}%, precio con IVA: ${this.calcularPrecioConIVA()}`);
    }
}

class Pedido {
    constructor(codigo, cliente, productos = []) {
        this.codigo = codigo;
        this.cliente = cliente;
        this.productos = productos;
    }

    añadirProducto(producto) {
        this.productos.push(producto);
    }

    mostrarProductos() {
        this.productos.forEach(producto => producto.mostrarInformacion());
    }

    calcularTotal() {
        return this.productos.reduce((total, producto) => {
            return total + producto.calcularPrecioFinal();
        }, 0);
    }

    calcularPrecioMedio() {
        if (this.productos.length === 0) {
            return 0;
        }

        return this.calcularTotal() / this.productos.length;
    }

    mostrarProductoMasCaro() {
        if (this.productos.length === 0) {
            console.log("No hay productos en el pedido");
            return;
        }

        const productoMasCaro = this.productos.reduce((masCaro, producto) => {
            return producto.calcularPrecioFinal() > masCaro.calcularPrecioFinal()
                ? producto
                : masCaro;
        });

        productoMasCaro.mostrarInformacion();
    }

    mostrarInformacion() {
        console.log(`Pedido: ${this.codigo}, cliente: ${this.cliente}, cantidad de productos: ${this.productos.length}, importe total: ${this.calcularTotal()} €`);
        this.mostrarProductos();
    }
}
// Productos
const producto1 = new Producto("Ratón", 15, 21);
const producto2 = new Producto("Teclado", 30, 21);
const producto3 = new Producto("Monitor", 150, 21);
const producto4 = new Producto("Alfombrilla", 8, 21);
const producto5 = new Producto("Libro", 20, 4);

// Pedidos
const pedido1 = new Pedido("PED001","Laura Gómez",[producto1, producto2, producto4]);
const pedido2 = new Pedido("PED002","Carlos Ruiz",[producto3, producto5]);

// PRODUCTOS

producto1.mostrarInformacion();
producto3.mostrarInformacion();
// Calcular precio con IVA
console.log(producto1.calcularPrecioConIVA());
console.log(producto5.calcularPrecioConIVA());
// Modificar el precio y comprobar el cálculo con IVA
producto1.modificarPrecio(20);
console.log(producto1.calcularPrecioConIVA()); // 24.20
// Aplicar descuentos
producto2.aplicarDescuento(10);
producto3.aplicarDescuento(20);
// Comprobar el precio final después del descuento
console.log(producto2.calcularPrecioFinal()); // 32.67
console.log(producto3.calcularPrecioFinal()); // 145.20
// Modificar el precio después de aplicar un descuento
producto2.modificarPrecio(40);
console.log(producto2.calcularPrecioFinal()); // 48.40


// PEDIDOS
pedido1.mostrarProductos();
pedido2.mostrarProductos();

console.log(pedido1.calcularTotal());
console.log(pedido2.calcularTotal());

console.log(pedido1.calcularPrecioMedio());
console.log(pedido2.calcularPrecioMedio());

pedido1.mostrarProductoMasCaro();
pedido2.mostrarProductoMasCaro();

pedido1.mostrarInformacion();
pedido2.mostrarInformacion();
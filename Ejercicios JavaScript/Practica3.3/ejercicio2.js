class CuentaBancaria {
    constructor(titular, saldo = 0) {
        this.titular = titular;
        this.saldo = saldo;
    }

    ingresar(cantidad) {
        if (cantidad <= 0) {
            console.log(`Error (${this.titular}): No se permiten ingresos negativos o iguales a cero.`);
            return false;
        }
        this.saldo += cantidad;
        return true;
    }

    retirar(cantidad) {
        if (cantidad <= 0) {
            console.log(`Error (${this.titular}): No se permiten retiradas negativas o iguales a cero.`);
            return false;
        }
        if (cantidad > this.saldo) {
            console.log(`Error (${this.titular}): Saldo insuficiente para retirar ${cantidad}€.`);
            return false;
        }
        this.saldo -= cantidad;
        return true;
    }

    transferir(cuenta, cantidad) {
        if (!(cuenta instanceof CuentaBancaria)) {
            console.log("Error: La cuenta de destino no es válida.");
            return false;
        }
        if (cantidad <= 0) {
            console.log(`Error (${this.titular}): La cantidad a transferir debe ser mayor que cero.`);
            return false;
        }
        if (cantidad > this.saldo) {
            console.log(`Error (${this.titular}): Saldo insuficiente para transferir ${cantidad}€.`);
            return false;
        }
        this.saldo -= cantidad;
        cuenta.ingresar(cantidad);
        console.log(`Transferencia de ${cantidad}€ realizada de ${this.titular} a ${cuenta.titular}.`);
        return true;
    }

    consultarSaldo() {
        return this.saldo;
    }
}

class CuentaAhorro extends CuentaBancaria {
    /**
     * @param {string} titular
     * @param {number} saldo
     * @param {number} interes Porcentaje de interés anual (ej. 5 para un 5%)
     */
    constructor(titular, saldo = 0, interes = 0) {
        super(titular, saldo);
        this.interes = interes;
    }

    aplicarIntereses() {
        const incremento = this.saldo * (this.interes / 100);
        this.saldo += incremento;
        console.log(
            `Intereses (${this.interes}%) aplicados a ${this.titular}: +${incremento.toFixed(2)}€.`
        );
    }
}

class CuentaCorriente extends CuentaBancaria {
    constructor(titular, saldo = 0, comision = 0) {
        super(titular, saldo);
        this.comision = comision;
    }

    retirar(cantidad) {
        if (cantidad <= 0) {
            console.log(`Error (${this.titular}): No se permiten retiradas negativas o iguales a cero.`);
            return false;
        }
        const total = cantidad + this.comision;
        if (total > this.saldo) {
            console.log(
                `Error (${this.titular}): Saldo insuficiente para retirar ${cantidad}€ + ${this.comision}€ de comisión.`
            );
            return false;
        }
        this.saldo -= total;
        return true;
    }
}

// Pruebas Ejercicio 2
const cuentaBase = new CuentaBancaria("Lucía", 500);
const cuentaAhorro = new CuentaAhorro("Carlos", 1000, 5);
const cuentaCorriente = new CuentaCorriente("Elena", 800, 2.5);

cuentaBase.ingresar(-50); // Inválido
cuentaBase.ingresar(200);
cuentaBase.retirar(100);

cuentaAhorro.aplicarIntereses(); // +5% -> 1050€
cuentaCorriente.retirar(100); // Descuenta 100 + 2.5 = 102.5 -> 697.5€
cuentaCorriente.retirar(700); // Saldo insuficiente

// Transferencias entre cuentas de distintos tipos
cuentaAhorro.transferir(cuentaCorriente, 250);
cuentaCorriente.transferir(cuentaBase, 150);
cuentaBase.transferir(cuentaAhorro, 2000); // Saldo insuficiente

console.log(`Saldo ${cuentaBase.titular} (Base): ${cuentaBase.consultarSaldo()}€`);
console.log(`Saldo ${cuentaAhorro.titular} (Ahorro): ${cuentaAhorro.consultarSaldo()}€`);
console.log(`Saldo ${cuentaCorriente.titular} (Corriente): ${cuentaCorriente.consultarSaldo()}€`);

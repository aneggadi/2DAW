class Empleado {
    constructor(nombre,dni,salarioBase){
        this.nombre = nombre;
        this.dni = dni;
        this.salarioBase = salarioBase;
    }
    calcularSalario(){
        return this.salarioBase;
    }
    aumentarSalario(porcentaje){
        this.salarioBase = (this.salarioBase * (1+(porcentaje/100)));
    }
    mostrarInformacion(){
        return 'Nombre: ${this.nombre}, DNI: ${this.dni}, Salario: ${this.calcularSalario()}';
    }
    compararSalario(otroEmpleado){
        const otroEmpleado = otroEmpleado;
    }
}
class Alojamiento{
    constructor(nombre,ubicacion,precioNoche){
        this.nombre = nombre;
        this.ubicacion = ubicacion;
        this.precioNoche = precioNoche;
    }
    calcularPrecio(estancia){
        const precio_total = estancia*this.precioNoche
        return precio_total;
    }
    mostrarInformacion(){
        console.log(`Nombre: ${this.nombre}, ubicación: ${this.ubicacion}, precio por noche: ${this.precioNoche}`);
    }
    compararPrecio(otroAlojamiento){
        const precioActual = this.calcularPrecio(1);
        const otroPrecio = otroAlojamiento.calcularPrecio(1);

        if (otroPrecio > precioActual){
            console.log("El otro alojamiento cuesta más");
        }else if (otroPrecio < precioActual){
            console.log("Este alojamiento cuesta más");
        }else{
            console.log("Los dos alojamientos cuestan lo mismo");
        }
    }
}

class Hotel extends Alojamiento{
    constructor(nombre, ubicacion, precioNoche, numeroEstrellas, desayunoIncluido = false){
        super(nombre, ubicacion, precioNoche);
        this.numeroEstrellas = numeroEstrellas;
        this.desayunoIncluido = desayunoIncluido;
    }
}
class Apartamento extends Alojamiento{
    constructor(nombre, ubicacion, precioNoche, numeroHabitaciones, costeLimpiezaHabitacion){
        super(nombre, ubicacion, precioNoche);
        this.numeroHabitaciones = numeroHabitaciones;
        this.costeLimpiezaHabitacion = costeLimpiezaHabitacion;
    }

    calcularPrecio(estancia){
        return super.calcularPrecio(estancia) + this.costeLimpiezaHabitacion;
    }
}


// Alojamientos normales
const alojamiento1 = new Alojamiento("Alojamiento Centro", "Madrid", 50);
const alojamiento2 = new Alojamiento("Alojamiento Playa", "Málaga", 65);

// Hoteles
const hotel1 = new Hotel("Hotel Sol", "Sevilla", 80, 4, true);
const hotel2 = new Hotel("Hotel Luna", "Granada", 60, 3, false);
const hotel3 = new Hotel("Hotel Palace", "Madrid", 120, 5, true);

// Apartamentos
const apartamento1 = new Apartamento("Apartamento Azul", "Valencia", 70, 2, 15);
const apartamento2 = new Apartamento("Apartamento Verde", "Córdoba", 55, 3, 10);
const apartamento3 = new Apartamento("Apartamento Mar", "Alicante", 90, 1, 20);

//PRUEBAS ALOJAMIENTO

// calcularPrecio()
console.log(alojamiento1.calcularPrecio(3)); 
console.log(alojamiento2.calcularPrecio(2)); 
// mostrarInformacion()
alojamiento1.mostrarInformacion();
alojamiento2.mostrarInformacion();
// compararPrecio()
alojamiento1.compararPrecio(alojamiento2); 

//PRUEBAS HOTEL

// calcularPrecio()
console.log(hotel1.calcularPrecio(3));
console.log(hotel2.calcularPrecio(3)); 
console.log(hotel3.calcularPrecio(2)); 
// mostrarInformacion()
hotel1.mostrarInformacion();
// compararPrecio()
hotel1.compararPrecio(hotel2);
hotel1.compararPrecio(alojamiento1);

//PRUEBAS APARTAMENTO

// calcularPrecio()
console.log(apartamento1.calcularPrecio(3));
console.log(apartamento2.calcularPrecio(2));
console.log(apartamento3.calcularPrecio(4));
// mostrarInformacion()
apartamento1.mostrarInformacion();
// compararPrecio()
apartamento1.compararPrecio(apartamento2);
apartamento1.compararPrecio(hotel1);





const nombre = document.getElementById("nombre");
const dni = document.getElementById("dni");
const correo = document.getElementById("correo");
const telefono = document.getElementById("telefono");
const fechaNacimiento = document.getElementById("fechaNacimiento");
const cuota = document.getElementById("cuota");
const actividad = document.getElementsByName("actividades");

const error = [];
const regdni = /^\d{9}[A-Z]$]/
const regcorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
const regTelefono = /^\+34 \d{9}$/
if (nombre === "" || nombre === 0){
    error.push("Nombre Incorrecto porfavor introduzca  su nombre");
}
if (!regdni.test(dni)){
    error.push("Dni Incorrecto, porfavor introduzca de nuevo su dni");
}
if(!regcorreo.test(correo)){
    error.push("Correo incorrecto, porfavor introduzca de nuevo el correo");
}
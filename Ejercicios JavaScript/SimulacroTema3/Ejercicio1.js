const nombre = document.getElementById("nombre");
const dni = document.getElementById("dni");
const correo = document.getElementById("correo");
const telefono = document.getElementById("telefono");
const fechaNacimiento = document.getElementById("fechaNacimiento");
const cuota = document.getElementById("cuota");
const actividades = document.getElementsByName("actividades");
const formulario = document.getElementById("formulario");

const regDni = /^\d{8}[A-Z]$/;
const regCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const regTelefono = /^\+34 \d{9}$/;

formulario.addEventListener("submit", function(event) {
    const error = [];

    if (nombre.value.trim() === "") {
        error.push("Nombre y apellidos incorrecto: el campo es obligatorio.");
    }

    if (!regDni.test(dni.value.trim())) {
        error.push("DNI incorrecto: debe tener 8 dígitos seguidos de una letra mayúscula.");
    }

    if (!regCorreo.test(correo.value.trim())) {
        error.push("Correo electrónico incorrecto.");
    }

    if (!regTelefono.test(telefono.value.trim())) {
        error.push("Teléfono incorrecto: debe seguir el formato +34 911222333.");
    }

    if (!fechaNacimiento.value) {
        error.push("Fecha de nacimiento incorrecta: introduzca su fecha de nacimiento.");
    } else {
        const hoy = new Date();
        const nacimiento = new Date(fechaNacimiento.value);
        let edad = hoy.getFullYear() - nacimiento.getFullYear();
        const mes = hoy.getMonth() - nacimiento.getMonth();

        if (mes < 0 || (mes === 0 && hoy.getDate() < nacimiento.getDate())) {
            edad--;
        }

        if (edad < 16) {
            error.push("Fecha de nacimiento incorrecta: debes tener al menos 16 años.");
        }
    }

    if (cuota.selectedIndex === 0 || cuota.value === "") {
        error.push("Tipo de cuota: debe seleccionar una opción válida.");
    }

    let actividadMarcada = false;
    for (let i = 0; i < actividades.length; i++) {
        if (actividades[i].checked) {
            actividadMarcada = true;
            break;
        }
    }
    if (!actividadMarcada) {
        error.push("Actividades: debe seleccionar al menos una actividad.");
    }

    if (error.length > 0) {
        event.preventDefault();
        alert(error.join("\n"));
    }
});
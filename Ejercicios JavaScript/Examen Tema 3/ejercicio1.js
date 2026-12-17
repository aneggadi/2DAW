const formulario = document.getElementById("formulario");
formulario.addEventListener("submit", function(event) {
    const nombre = document.getElementById("nombre").value;
    const dni = document.getElementById("dni").value;
    const correo = document.getElementById("email").value;
    const telefono = document.getElementById("telefono").value;
    const entradas = document.getElementById("entradas").value;
    const tipoEntradas = document.getElementById("tipo").value;
    const servicios = document.getElementsByName("servicios");
    
    
    const regDni = /^\d{8}[A-Z]$/;
    const regCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    const regTelefono = /^\+\d{2,3}\s{1}\d{9}$/;

    const errores = [];
    
    if(nombre.trim() === null || nombre === ""){
        errores.push("Error al poner el nombre, introduzca su nombre correctamente");
    }
    if(!regDni.test(dni)){
        errores.push("Error al poner el dni, introduzca su dni correctamente");
    }
    if(!regCorreo.test(correo)){
        errores.push("Error al poner el correo, introduzca su correo correctamente");
    }
    if(!regTelefono.test(telefono)){
        errores.push("Error al poner el telefono, introduzca su telefono correctamente");
    }
    if(!entradas && !(1 <=  entradas <= 5)){
        errores.push("Error al poner las entradas, introduzca las entradas correctamente");
    }
    if(tipoEntradas === ""){
        errores.push("Error al poner el tipo de entradas, introduzca el tipo de entradas correctamente");
    }
    var seleccionado = false;
    for(var i=0; i<servicios.length; i++) {
        if(servicios[i].checked) {
            seleccionado = true;
            break;
        }
    }
    if(!seleccionado){
        errores.push("Error al poner el servicio, introduzca el servicio correctamente");
    }
    if (errores.length > 0){
        alert(errores.join("\n"));
    }

});

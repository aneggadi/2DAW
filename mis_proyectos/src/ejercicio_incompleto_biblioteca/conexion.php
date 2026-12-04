<?php
// =========================================================================
// 1. CREDENCIALES DE ACCESO A LA BASE DE DATOS
// =========================================================================

// Dirección del servidor donde está alojada la base de datos.
// "localhost" significa que la base de datos está en el mismo servidor/PC que este archivo PHP.
$host = "localhost";

// Nombre de usuario con permisos para entrar a MySQL.
// En entornos locales (como XAMPP, WAMP o Laragon), el usuario por defecto siempre es "root".
$user = "root";

// Contraseña del usuario de la base de datos.
// En instalaciones locales por defecto suele venir vacía (""). En un servidor real debe ser una clave segura.
$pass = "";

// Nombre exacto de la base de datos a la que te quieres conectar dentro de MySQL.
$db   = "biblioteca";


// =========================================================================
// 2. CREACIÓN DE LA CONEXIÓN
// =========================================================================

// Instanciamos (creamos) un nuevo objeto de la clase 'mysqli' pasándole las 4 credenciales.
// Esta línea es la que realmente intenta abrir el canal de comunicación con MySQL.
// El resultado (la conexión activa o los datos del fallo) se guarda en la variable $conexion.
$conexion = new mysqli($host, $user, $pass, $db);


// =========================================================================
// 3. VERIFICACIÓN DE ERRORES
// =========================================================================

// Comprobamos si la propiedad 'connect_error' del objeto $conexion contiene algún texto de error.
// Si la conexión fue exitosa, esta propiedad estará vacía (null) y el bloque 'if' se ignorará.
if ($conexion->connect_error) {
    
    // Si hubo un fallo (ej. contraseña mal escrita o MySQL apagado), la función die() hace dos cosas:
    // 1. Imprime en pantalla el mensaje de error concatenado (unido con el punto '.') al motivo técnico.
    // 2. Detiene en seco la ejecución de todo el código PHP que venga debajo para evitar fallos en cascada.
    die("Error de conexión: " . $conexion->connect_error);
}


// =========================================================================
// 4. CONFIGURACIÓN DE CODIFICACIÓN DE CARACTERES
// =========================================================================

// Establece el conjunto de caracteres de la conexión a 'utf8mb4'.
// Esto asegura que los textos que viajen entre PHP y MySQL soporten tildes, la letra 'ñ',
// caracteres especiales e incluso emojis sin romperse ni mostrar símbolos raros (como 'Ã±').
$conexion->set_charset("utf8mb4");

// Nota: No se cierra la etiqueta PHP (?>) al final a propósito. Es una buena práctica en archivos
// que solo contienen código PHP (como este archivo de conexión) para evitar que se envíen
// espacios en blanco accidentales al navegador que puedan romper futuras redirecciones.

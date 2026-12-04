<?php
// =========================================================================
// 1. IMPORTAR LA CONEXIÓN
// =========================================================================
// Traemos el archivo anterior para tener disponible la variable $conexion.
// Usamos 'require_once' porque si el archivo de conexión falla o no existe, 
// detiene la página inmediatamente (igual que un die).
require_once "conexion.php";


// =========================================================================
// 2. PREPARAR Y EJECUTAR LA CONSULTA SQL
// =========================================================================
// Guardamos la orden SQL en una variable de texto. Es una buena práctica 
// para mantener el código limpio y fácil de leer.
$sql = "SELECT id, titulo, autor FROM libros";

// Ejecutamos la consulta contra la base de datos usando el método query().
// Lo que devuelve MySQL (un paquete con todos los resultados o 'false' si hubo error)
// se guarda en la variable $resultado.
$resultado = $conexion->query($sql);


// =========================================================================
// 3. VERIFICAR Y RECORRER LOS RESULTADOS
// =========================================================================
// Comprobamos dos cosas:
// 1. Que $resultado no sea 'false' (es decir, que la consulta SQL esté bien escrita).
// 2. Que 'num_rows' (el número de filas encontradas) sea mayor que 0.
if ($resultado && $resultado->num_rows > 0) {

    // Como suele haber varios libros, usamos un bucle 'while' (mientras).
    // El método fetch_assoc() extrae UNA fila de resultados y la convierte en un 
    // array asociativo (donde las claves son los nombres de tus columnas).
    // El bucle se repetirá automáticamente hasta que ya no queden más filas por leer.
    while ($fila = $resultado->fetch_assoc()) {
        
        // Imprimimos los datos usando el nombre exacto de cada columna entre corchetes.
        echo "ID: " . $fila["id"] . " - ";
        echo "Título: " . $fila["titulo"] . " - ";
        echo "Autor: " . $fila["autor"] . "<br>"; // <br> hace un salto de línea en HTML
    }

} else {
    // Si num_rows es 0, significa que la consulta funcionó, pero la tabla está vacía.
    echo "No se encontraron libros registrados en la biblioteca.";
}


// =========================================================================
// 4. LIBERAR MEMORIA Y CERRAR CONEXIÓN
// =========================================================================
// Liberamos la memoria que ocupaban los resultados (buena práctica en consultas grandes).
$resultado->free();

// Cerramos la conexión con MySQL para no dejar hilos abiertos innecesariamente.
$conexion->close();

<?php 
    require 'db.php';

    $alumnos = ($conexion->query("SELECT * FROM 'clientes' ORDER BY 'nombre'"))->fetch_all(MYSQLI_ASSOC);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php foreach($alumnos as $al){
        htmlspecialchars($al['nombre']);
    } ?>
</body>
</html>
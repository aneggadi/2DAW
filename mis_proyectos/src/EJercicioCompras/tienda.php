<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$mensaje = "";

if (isset($_POST['agregar'])) {
    $id = (int)$_POST['producto_id'];
    $cantidad = (int)$_POST['cantidad'];

    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id] += $cantidad;
    } else {
        $_SESSION['carrito'][$id] = $cantidad;
    }
}

if (isset($_POST['eliminar'])) {
    $id = (int)$_POST['producto_id'];
    unset($_SESSION['carrito'][$id]);
}

if (isset($_POST['vaciar'])) {
    $_SESSION['carrito'] = [];
}

if (isset($_POST['comprar']) && !empty($_SESSION['carrito'])) {
    $total = 0;

    foreach ($_SESSION['carrito'] as $id => $cantidad) {
        $res = $conexion->query("SELECT precio FROM productos WHERE id = $id");
        $prod = $res->fetch_assoc();
        $total += $prod['precio'] * $cantidad;
    }

    $conexion->query("INSERT INTO pedidos (total) VALUES ($total)");
    $pedido_id = $conexion->insert_id;

    foreach ($_SESSION['carrito'] as $id => $cantidad) {
        $res = $conexion->query("SELECT precio FROM productos WHERE id = $id");
        $prod = $res->fetch_assoc();
        $precio = $prod['precio'];

        $conexion->query("INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio_unitario) VALUES ($pedido_id, $id, $cantidad, $precio)");
        $conexion->query("UPDATE productos SET stock = stock - $cantidad WHERE id = $id");
    }

    $_SESSION['carrito'] = [];
    $mensaje = "Compra realizada correctamente.";
}

$productos = $conexion->query("SELECT * FROM productos");

?>
<?php require_once 'tienda.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="header">
        <h1>Tienda Online</h1>
    </header>

    <main class="container">
        <section class="productos-grid">
            <?php while ($p = $productos->fetch_assoc()): ?>
                <article class="producto-card">
                    <img src="<?= $p['imagen'] ?>" alt="<?= $p['nombre'] ?>">
                    <div class="producto-info">
                        <h2><?= $p['nombre'] ?></h2>
                        <p class="descripcion"><?= $p['descripcion'] ?></p>
                        <p class="precio"><?= $p['precio'] ?> €</p>

                        <?php if ($p['stock'] > 0): ?>
                            <form action="index.php" method="POST" class="form-agregar">
                                <input type="hidden" name="producto_id" value="<?= $p['id'] ?>">
                                <input type="number" name="cantidad" value="1" min="1" max="<?= $p['stock'] ?>" required>
                                <button type="submit" name="agregar" class="btn-agregar">Añadir al carrito</button>
                            </form>
                        <?php else: ?>
                            <button type="button" class="btn-vaciar" disabled>Sin stock</button>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </section>

        <aside class="carrito-panel">
            <h2>Carrito de Compra</h2>

            <?php if ($mensaje != ""): ?>
                <p style="color: #059669; margin-bottom: 1rem; font-weight: 600;"><?= $mensaje ?></p>
            <?php endif; ?>

            <?php if (!empty($_SESSION['carrito'])): ?>
                <table class="carrito-tabla">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cant.</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total_carrito = 0;
                        foreach ($_SESSION['carrito'] as $id => $cantidad):
                            $res = $conexion->query("SELECT nombre, precio FROM productos WHERE id = $id");
                            $item = $res->fetch_assoc();
                            $subtotal = $item['precio'] * $cantidad;
                            $total_carrito += $subtotal;
                        ?>
                            <tr>
                                <td><?= $item['nombre'] ?></td>
                                <td><?= $cantidad ?></td>
                                <td><?= number_format($subtotal, 2) ?> €</td>
                                <td>
                                    <form action="index.php" method="POST">
                                        <input type="hidden" name="producto_id" value="<?= $id ?>">
                                        <button type="submit" name="eliminar" class="btn-eliminar">X</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="carrito-resumen">
                    <div class="total-row">
                        <span>Total:</span>
                        <strong><?= number_format($total_carrito, 2) ?> €</strong>
                    </div>

                    <form action="index.php" method="POST">
                        <button type="submit" name="comprar" class="btn-comprar">Aceptar Compra</button>
                    </form>

                    <form action="index.php" method="POST">
                        <button type="submit" name="vaciar" class="btn-vaciar">Vaciar Carrito</button>
                    </form>
                </div>
            <?php else: ?>
                <p style="color: #6b7280; font-size: 0.9rem;">El carrito está vacío.</p>
            <?php endif; ?>
        </aside>
    </main>
</body>
</html>
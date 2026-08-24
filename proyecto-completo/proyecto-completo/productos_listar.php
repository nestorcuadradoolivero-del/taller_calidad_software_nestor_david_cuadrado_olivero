<?php
require "sesion.php";
require "conexion.php";

$resultado = mysqli_query($con, "SELECT id, nombre, descripcion, precio, stock FROM productos ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <div class="tarjeta tarjeta-ancha">
            <div class="cabecera-lista">
                <h2>Productos</h2>
                <a href="inicio.php" class="enlace">&larr; Volver al inicio</a>
            </div>

            <a href="productos_crear.php"><button type="button" style="margin-bottom:20px;">+ Nuevo producto</button></a>

            <?php if (isset($_GET["mensaje"])): ?>
                <p class="mensaje exito"><?= htmlspecialchars($_GET["mensaje"]) ?></p>
            <?php endif; ?>

            <table class="tabla">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($resultado) === 0): ?>
                        <tr>
                            <td colspan="5" style="text-align:center; color:#777;">Aún no hay productos registrados</td>
                        </tr>
                    <?php else: ?>
                        <?php while ($producto = mysqli_fetch_assoc($resultado)): ?>
                            <tr>
                                <td><?= htmlspecialchars($producto["nombre"]) ?></td>
                                <td><?= htmlspecialchars($producto["descripcion"]) ?></td>
                                <td>$<?= number_format($producto["precio"], 2) ?></td>
                                <td><?= (int)$producto["stock"] ?></td>
                                <td class="acciones">
                                    <a href="productos_editar.php?id=<?= $producto['id'] ?>" class="btn-accion btn-editar">Editar</a>
                                    <a href="productos_eliminar.php?id=<?= $producto['id'] ?>"
                                       class="btn-accion btn-eliminar"
                                       onclick="return confirm('¿Seguro que quieres eliminar este producto?');">Eliminar</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

<?php
require "sesion.php";
require "conexion.php";

$error = "";
$id = $_GET["id"] ?? $_POST["id"] ?? null;

if (!$id || !ctype_digit((string)$id)) {
    header("Location: productos_listar.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"]);
    $descripcion = trim($_POST["descripcion"]);
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];

    if ($nombre === "" || $precio === "" || $stock === "") {
        $error = "Nombre, precio y stock son obligatorios";
    } elseif (!is_numeric($precio) || $precio < 0) {
        $error = "El precio debe ser un número válido";
    } elseif (!ctype_digit($stock)) {
        $error = "El stock debe ser un número entero";
    } else {
        $actualizar = mysqli_prepare($con, "UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ? WHERE id = ?");
        mysqli_stmt_bind_param($actualizar, "ssdii", $nombre, $descripcion, $precio, $stock, $id);
        mysqli_stmt_execute($actualizar);

        header("Location: productos_listar.php?mensaje=Producto actualizado correctamente");
        exit;
    }

    $producto = $_POST; // para repoblar el formulario si hubo error
} else {
    $consulta = mysqli_prepare($con, "SELECT id, nombre, descripcion, precio, stock FROM productos WHERE id = ?");
    mysqli_stmt_bind_param($consulta, "i", $id);
    mysqli_stmt_execute($consulta);
    $resultado = mysqli_stmt_get_result($consulta);
    $producto = mysqli_fetch_assoc($resultado);

    if (!$producto) {
        header("Location: productos_listar.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar producto</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <div class="tarjeta">
            <h2>Editar producto</h2>

            <?php if ($error): ?>
                <p class="mensaje error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="POST" action="productos_editar.php">
                <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

                <div class="campo">
                    <label for="nombre">Nombre</label>
                    <input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
                </div>

                <div class="campo">
                    <label for="descripcion">Descripción</label>
                    <input type="text" name="descripcion" id="descripcion" value="<?= htmlspecialchars($producto['descripcion']) ?>">
                </div>

                <div class="campo">
                    <label for="precio">Precio</label>
                    <input type="number" step="0.01" min="0" name="precio" id="precio" value="<?= htmlspecialchars($producto['precio']) ?>" required>
                </div>

                <div class="campo">
                    <label for="stock">Stock</label>
                    <input type="number" min="0" name="stock" id="stock" value="<?= htmlspecialchars($producto['stock']) ?>" required>
                </div>

                <button type="submit">Guardar cambios</button>
            </form>

            <p class="enlace"><a href="productos_listar.php">&larr; Cancelar y volver</a></p>
        </div>
    </div>
</body>
</html>

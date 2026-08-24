<?php
require "sesion.php";
require "conexion.php";

$error = "";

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
        $insertar = mysqli_prepare($con, "INSERT INTO productos (nombre, descripcion, precio, stock) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($insertar, "ssdi", $nombre, $descripcion, $precio, $stock);
        mysqli_stmt_execute($insertar);

        header("Location: productos_listar.php?mensaje=Producto creado correctamente");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo producto</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <div class="tarjeta">
            <h2>Nuevo producto</h2>

            <?php if ($error): ?>
                <p class="mensaje error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="POST" action="productos_crear.php">
                <div class="campo">
                    <label for="nombre">Nombre</label>
                    <input type="text" name="nombre" id="nombre" placeholder="Nombre del producto"
                           value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required>
                </div>

                <div class="campo">
                    <label for="descripcion">Descripción</label>
                    <input type="text" name="descripcion" id="descripcion" placeholder="Descripción breve"
                           value="<?= htmlspecialchars($_POST['descripcion'] ?? '') ?>">
                </div>

                <div class="campo">
                    <label for="precio">Precio</label>
                    <input type="number" step="0.01" min="0" name="precio" id="precio" placeholder="0.00"
                           value="<?= htmlspecialchars($_POST['precio'] ?? '') ?>" required>
                </div>

                <div class="campo">
                    <label for="stock">Stock</label>
                    <input type="number" min="0" name="stock" id="stock" placeholder="0"
                           value="<?= htmlspecialchars($_POST['stock'] ?? '') ?>" required>
                </div>

                <button type="submit">Guardar producto</button>
            </form>

            <p class="enlace"><a href="productos_listar.php">&larr; Cancelar y volver</a></p>
        </div>
    </div>
</body>
</html>

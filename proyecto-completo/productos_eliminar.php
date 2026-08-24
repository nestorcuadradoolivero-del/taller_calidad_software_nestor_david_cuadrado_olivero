<?php
require "sesion.php";
require "conexion.php";

$id = $_GET["id"] ?? null;

if ($id && ctype_digit((string)$id)) {
    $eliminar = mysqli_prepare($con, "DELETE FROM productos WHERE id = ?");
    mysqli_stmt_bind_param($eliminar, "i", $id);
    mysqli_stmt_execute($eliminar);
}

header("Location: productos_listar.php?mensaje=Producto eliminado correctamente");
exit;

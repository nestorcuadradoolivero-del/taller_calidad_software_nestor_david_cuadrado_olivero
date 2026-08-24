<?php
require "sesion.php"; // Protege la página: si no hay sesión, redirige a login.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <div class="tarjeta">
            <h2>¡Bienvenido, <?= htmlspecialchars($_SESSION["usuario_nombre"]) ?>!</h2>
            <p style="text-align:center; margin-bottom: 24px; color:#555;">
                Has iniciado sesión correctamente.
            </p>

            <a href="productos_listar.php"><button type="button">Administrar productos</button></a>
            <a href="logout.php"><button type="button" class="boton-secundario">Cerrar sesión</button></a>
        </div>
    </div>
</body>
</html>

<?php
session_start();

// Si no hay sesión activa, volver al login
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}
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
            <a href="logout.php"><button type="button">Cerrar sesión</button></a>
        </div>
    </div>
</body>
</html>

<?php
session_start();
require "conexion.php";

$error = "";
$exito = isset($_GET["registrado"]) ? "Cuenta creada correctamente. Ya puedes iniciar sesión." : "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $clave = $_POST["clave"];

    if ($email === "" || $clave === "") {
        $error = "Email y contraseña son obligatorios";
    } else {
        $consulta = mysqli_prepare($con, "SELECT id, nombre, clave FROM usuarios WHERE email = ?");
        mysqli_stmt_bind_param($consulta, "s", $email);
        mysqli_stmt_execute($consulta);
        $resultado = mysqli_stmt_get_result($consulta);
        $usuario = mysqli_fetch_assoc($resultado);

        if (!$usuario || $clave !== $usuario["clave"]) {
            $error = "Email o contraseña incorrectos";
        } else {
            $_SESSION["usuario_id"] = $usuario["id"];
            $_SESSION["usuario_nombre"] = $usuario["nombre"];

            header("Location: inicio.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <div class="tarjeta">
            <h2>Iniciar sesión</h2>

            <?php if ($error): ?>
                <p class="mensaje error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <?php if ($exito): ?>
                <p class="mensaje exito"><?= htmlspecialchars($exito) ?></p>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="campo">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" placeholder="correo@ejemplo.com" required>
                </div>

                <div class="campo">
                    <label for="clave">Contraseña</label>
                    <input type="password" name="clave" id="clave" placeholder="••••••••" required>
                </div>

                <button type="submit">Ingresar</button>
            </form>

            <p class="enlace">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
        </div>
    </div>
</body>
</html>

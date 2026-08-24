<?php
require "conexion.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"]);
    $email = trim($_POST["email"]);
    $clave = $_POST["clave"];
    $confirmar = $_POST["confirmar"];

    if ($nombre === "" || $email === "" || $clave === "") {
        $error = "Todos los campos son obligatorios";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "El email no es válido";
    } elseif (strlen($clave) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres";
    } elseif ($clave !== $confirmar) {
        $error = "Las contraseñas no coinciden";
    } else {
        // Verificar si el email ya existe
        $consulta = mysqli_prepare($con, "SELECT id FROM usuarios WHERE email = ?");
        mysqli_stmt_bind_param($consulta, "s", $email);
        mysqli_stmt_execute($consulta);
        mysqli_stmt_store_result($consulta);

        if (mysqli_stmt_num_rows($consulta) > 0) {
            $error = "Ya existe una cuenta con ese email";
        } else {
            $insertar = mysqli_prepare($con, "INSERT INTO usuarios (nombre, email, clave) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($insertar, "sss", $nombre, $email, $clave);
            mysqli_stmt_execute($insertar);

            header("Location: login.php?registrado=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <div class="tarjeta">
            <h2>Crear cuenta</h2>

            <?php if ($error): ?>
                <p class="mensaje error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="POST" action="registro.php">
                <div class="campo">
                    <label for="nombre">Nombre</label>
                    <input type="text" name="nombre" id="nombre" placeholder="Tu nombre completo" required>
                </div>

                <div class="campo">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" placeholder="correo@ejemplo.com" required>
                </div>

                <div class="campo">
                    <label for="contraseña">Contraseña</label>
                    <input type="password" name="clave" id="contraseña" placeholder="Mínimo 6 caracteres" required>
                </div>

                <div class="campo">
                    <label for="confirmar">Confirmar contraseña</label>
                    <input type="password" name="confirmar" id="confirmar" placeholder="Repite tu contraseña" required>
                </div>

                <button type="submit">Registrarme</button>
            </form>

            <p class="enlace">¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
        </div>
    </div>
</body>
</html>

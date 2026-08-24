<?php
// Incluir este archivo al inicio de cualquier página que solo deba verse con sesión activa
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

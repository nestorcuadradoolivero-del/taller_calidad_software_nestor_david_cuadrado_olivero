<?php
// Datos de conexión a MySQL
$servidor = "localhost";
$usuario = "root";
$clave = "";           // Si tu MySQL tiene contraseña, ponla aquí
$baseDatos = "proyecto_db";

$con = mysqli_connect($servidor, $usuario, $clave, $baseDatos);

if (!$con) {
    die("Error de conexión: " . mysqli_connect_error());
}

<?php
// Datos de conexión a MySQL
$servidor = "localhost";
$usuario = "root";
$clave = "Clave123_";
$baseDatos = "proyecto_db";

$con = mysqli_connect($servidor, $usuario, $clave, $baseDatos);

if (!$con) {
    die("Error de conexión: " . mysqli_connect_error());
}

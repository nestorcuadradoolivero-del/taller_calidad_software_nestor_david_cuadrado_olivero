<?php
// Datos de conexión a MySQL
$servidor = "localhost";
$usuario = "root";
$clave = "";           
$baseDatos = "proyecto_licoreria";

$con = mysqli_connect($servidor, $usuario, $clave, $baseDatos);

if (!$con) {
    die("Error de conexión: " . mysqli_connect_error());
}
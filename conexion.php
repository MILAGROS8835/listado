<?php
$server = "localhost";
$usuarioServer = "root";
$cleveServer = "";
$baseDatos = "instituto";

// Establecemos la conexión usando la variable estándar
$conexion = mysqli_connect($server, $usuarioServer, $cleveServer, $baseDatos);

// Comprobación de errores
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Configuración para admitir tildes y eñes desde la base de datos
mysqli_set_charset($conexion, "utf8mb4");
?>
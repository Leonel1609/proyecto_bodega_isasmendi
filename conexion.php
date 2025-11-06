<?php
$servidor = "localhost";
$usuario = "root";
$password = "toor";
$basededatos = "bodega_isasmendi";

$conexion = mysqli_connect($servidor, $usuario, $password, $basededatos);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

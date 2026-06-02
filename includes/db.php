<?php
$host = "sql207.infinityfree.com"; 
$usuario = "if0_41885513"; 
$contrasena = "kl65cqN7jx35Wx"; 
$base_de_datos = "if0_41885513_proyectofinal";

$conexion = mysqli_connect($host, $usuario, $contrasena, $base_de_datos);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>
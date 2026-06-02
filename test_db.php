<?php
// Configuración de las credenciales de acceso al servidor de base de datos
$host = "localhost";
$usuario = "root";
$contrasena = ""; 
$base_de_datos = "peluqueria_canina";

// Realiza la conexión a la base de datos usando el driver mysqli
$conexion = mysqli_connect($host, $usuario, $contrasena, $base_de_datos);

// Verifica si la conexión fue exitosa; si no, finaliza el script y muestra el error
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>
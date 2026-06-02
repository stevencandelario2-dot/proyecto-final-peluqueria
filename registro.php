<?php
// Incluir la conexión a la base de datos MySQL
// Esto nos permite comunicarnos con la base de datos 'peluqueria_canina'
require_once 'includes/db.php';

// Variable inicializada en blanco para mostrar alertas al usuario (éxito o error)
$mensaje = "";

// Lógica para procesar el formulario: 
// Se verifica si el usuario presionó el botón de "Registrar" (método POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Recibir y limpiar los datos enviados por el usuario
    // mysqli_real_escape_string evita inyecciones SQL (usando TU variable $conexion)
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $correo = mysqli_real_escape_string($conexion, $_POST['correo']);
    $contrasena = mysqli_real_escape_string($conexion, $_POST['contrasena']); 

    // 2. Validar que ninguno de los campos haya llegado vacío
    if (!empty($nombre) && !empty($correo) && !empty($contrasena)) {
        
        // 3. Preparar la consulta SQL para insertar un nuevo registro en la tabla 'clientes'
        $sql = "INSERT INTO clientes (nombre, correo, contraseña) VALUES ('$nombre', '$correo', '$contrasena')";

        // 4. Ejecutar la consulta SQL y verificar el resultado (usando TU variable $conexion)
        if (mysqli_query($conexion, $sql)) {
            // Si es exitoso, mostramos un mensaje verde (alert-success de Bootstrap 5)
            $mensaje = "<div class='alert alert-success'>¡Registro exitoso! Ya puedes iniciar sesión. <a href='login.php'>Ir al Login</a></div>";
        } else {
            // Si falla (por ejemplo, el correo ya existe), mostramos un error rojo
            $mensaje = "<div class='alert alert-danger'>Error al registrar: El correo ya podría estar en uso en el sistema.</div>";
        }
    } else {
        // Mensaje amarillo si el usuario intentó saltarse algún campo obligatorio
        $mensaje = "<div class='alert alert-warning'>Por favor, completa todos los campos del formulario.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Peluquería Canina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Registro de Nuevo Cliente</h4>
                    </div>
                    <div class="card-body">
                        
                        <?php echo $mensaje; ?>

                        <form action="registro.php" method="POST">
                            
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre Completo</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ej: Steven Candelario" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="correo" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="correo" name="correo" placeholder="ejemplo@correo.com" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="contrasena" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="contrasena" name="contrasena" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">Registrar Cuenta</button>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <a href="login.php" class="text-decoration-none">¿Ya tienes cuenta? Inicia Sesión aquí</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
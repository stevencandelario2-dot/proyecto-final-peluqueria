<?php
// 1. Iniciamos la sesión
session_start();

// 2. Conectamos a la base de datos
require_once 'includes/db.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $correo = mysqli_real_escape_string($conexion, $_POST['correo']);
    $contrasena = mysqli_real_escape_string($conexion, $_POST['contrasena']);

    // Intentamos buscar asumiendo que la columna NO tiene la letra "ñ"
    $sql_cliente = "SELECT * FROM clientes WHERE correo = '$correo' AND contrasena = '$contrasena'";
    $resultado_cliente = @mysqli_query($conexion, $sql_cliente);

    // Si la consulta falló, intentamos asumiendo que la columna SÍ tiene la letra "ñ"
    if (!$resultado_cliente) {
        $sql_cliente = "SELECT * FROM clientes WHERE correo = '$correo' AND contraseña = '$contrasena'";
        $resultado_cliente = @mysqli_query($conexion, $sql_cliente);
    }

    // Verificamos de forma segura sin colapsar el servidor
    if ($resultado_cliente && mysqli_num_rows($resultado_cliente) == 1) {
        $usuario = mysqli_fetch_assoc($resultado_cliente);
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['rol'] = 'Cliente';
        header("Location: ver_reservas.php");
        exit();
    } else {
        
        // Hacemos el mismo proceso seguro para la tabla de empleados
        $sql_admin = "SELECT * FROM empleados WHERE correo = '$correo' AND contrasena = '$contrasena'";
        $resultado_admin = @mysqli_query($conexion, $sql_admin);
        
        if (!$resultado_admin) {
            $sql_admin = "SELECT * FROM empleados WHERE correo = '$correo' AND contraseña = '$contrasena'";
            $resultado_admin = @mysqli_query($conexion, $sql_admin);
        }

        if ($resultado_admin && mysqli_num_rows($resultado_admin) == 1) {
            $admin = mysqli_fetch_assoc($resultado_admin);
            $_SESSION['usuario_id'] = $admin['id'];
            $_SESSION['nombre'] = $admin['nombre'];
            $_SESSION['rol'] = 'Administrador';
            header("Location: index.php");
            exit();
        } else {
            // Si hay un error real en la base de datos, lo capturamos y lo mostramos en pantalla
            $error_db = mysqli_error($conexion);
            if (!empty($error_db)) {
                $mensaje = "<div class='alert alert-danger'><strong>Error en la base de datos:</strong> " . $error_db . "</div>";
            } else {
                $mensaje = "<div class='alert alert-danger'>Correo o contraseña incorrectos.</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Peluquería Canina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Inicio de Sesión</h4>
                    </div>
                    <div class="card-body">
                        
                        <?php echo $mensaje; ?>

                        <form action="login.php" method="POST">
                            <div class="mb-3">
                                <label for="correo" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="correo" name="correo" placeholder="ejemplo@correo.com" required>
                            </div>
                            <div class="mb-4">
                                <label for="contrasena" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="contrasena" name="contrasena" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Ingresar</button>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <a href="registro.php" class="text-decoration-none">¿No tienes cuenta? Regístrate aquí</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
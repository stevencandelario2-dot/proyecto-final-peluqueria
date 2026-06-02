<?php
session_start();
// Conexión a la base de datos (la misma que usaste en login.php)
require_once 'includes/db.php';

// Validar que el usuario haya iniciado sesión correctamente con la variable de login.php
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$mensaje = "";

// Código que se ejecuta cuando el usuario presiona "Confirmar Reserva"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servicio_id = mysqli_real_escape_string($conexion, $_POST['servicio_id']);
    $fecha = mysqli_real_escape_string($conexion, $_POST['fecha']);
    $hora = mysqli_real_escape_string($conexion, $_POST['hora']);
    
    // Usar el ID del cliente que guardamos en la sesión al hacer login
    $cliente_id = $_SESSION['usuario_id'];
    
    // Guardamos la reserva, agregando el estado 'Pendiente' para evitar errores de la base de datos
    $sql = "INSERT INTO reservas (cliente_id, servicio_id, fecha, hora, estado) 
            VALUES ('$cliente_id', '$servicio_id', '$fecha', '$hora', 'Pendiente')";
    
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "<div class='alert alert-success'>¡Reserva confirmada con éxito!</div>";
    } else {
        $mensaje = "<div class='alert alert-danger'>Error al guardar la reserva: " . mysqli_error($conexion) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reservar Cita - Peluquería Canina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2>Agendar Cita Canina</h2>
            
            <?php if($mensaje != "") echo $mensaje; ?>

            <form method="POST" action="reservas.php">
                
                <div class="mb-3">
                    <label>Seleccionar Servicio</label>
                    <select name="servicio_id" class="form-control" required>
                        <option value="">Selecciona un servicio...</option>
                        <?php
                        $sql_servicios = "SELECT * FROM servicios";
                        $resultado_servicios = mysqli_query($conexion, $sql_servicios);

                        if (mysqli_num_rows($resultado_servicios) > 0) {
                            while ($servicio = mysqli_fetch_assoc($resultado_servicios)) {
                                echo "<option value='" . $servicio['id'] . "'>" . $servicio['nombre'] . "</option>";
                            }
                        } else {
                            echo "<option value=''>No hay servicios disponibles</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Fecha</label>
                    <input type="date" name="fecha" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Hora</label>
                    <input type="time" name="hora" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success">Confirmar Reserva</button>
                <a href="index.php" class="btn btn-secondary">Volver al Dashboard</a>
                
            </form>
        </div>
    </div>
</body>
</html>
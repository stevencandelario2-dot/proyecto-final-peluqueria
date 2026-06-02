<?php
// 1. Iniciar sesión y conectar a la base de datos
session_start();
require_once 'includes/db.php';

$mensaje = "";

// 2. RECIBIR EL ID DE LA RESERVA A EDITAR (Método GET)
// Verificamos si la URL trae el ID (ejemplo: editar_reserva.php?id=9)
if (isset($_GET['id'])) {
    $id_reserva = mysqli_real_escape_string($conexion, $_GET['id']);
    
    // Buscamos los datos actuales de esa reserva específica
    $sql_buscar = "SELECT * FROM reservas WHERE id = '$id_reserva'";
    $resultado = mysqli_query($conexion, $sql_buscar);
    
    // Si encontramos la reserva, guardamos sus datos en la variable $reserva
    if (mysqli_num_rows($resultado) == 1) {
        $reserva = mysqli_fetch_assoc($resultado);
    } else {
        // Si alguien pone un ID falso en la URL, detenemos el sistema por seguridad
        die("Error: Reserva no encontrada en la base de datos.");
    }
}

// 3. GUARDAR LOS CAMBIOS EN LA BASE DE DATOS (Método POST)
// Esto se ejecuta cuando el usuario le da clic al botón "Actualizar Cita"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibimos los nuevos datos del formulario limpios de inyecciones SQL
    $id_actualizar = mysqli_real_escape_string($conexion, $_POST['id']);
    $nueva_fecha = mysqli_real_escape_string($conexion, $_POST['fecha']);
    $nueva_hora = mysqli_real_escape_string($conexion, $_POST['hora']);
    
    // Preparamos la orden SQL para actualizar SOLO esta reserva
    $sql_actualizar = "UPDATE reservas SET fecha = '$nueva_fecha', hora = '$nueva_hora' WHERE id = '$id_actualizar'";
    
    if (mysqli_query($conexion, $sql_actualizar)) {
        // Si se actualiza con éxito, lo regresamos automáticamente a la tabla principal
        header("Location: ver_reservas.php");
        exit(); // Terminamos la ejecución aquí tras la redirección
    } else {
        $mensaje = "<div class='alert alert-danger'>Hubo un error al intentar guardar los cambios.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Reserva - Peluquería Canina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">Editar Cita #<?php echo $reserva['id']; ?></h4>
                    </div>
                    <div class="card-body">
                        
                        <?php echo $mensaje; ?>

                        <form action="editar_reserva.php?id=<?php echo $reserva['id']; ?>" method="POST">
                            
                            <input type="hidden" name="id" value="<?php echo $reserva['id']; ?>">

                            <div class="mb-3">
                                <label for="fecha" class="form-label">Nueva Fecha</label>
                                <input type="date" class="form-control" id="fecha" name="fecha" value="<?php echo $reserva['fecha']; ?>" required>
                            </div>

                            <div class="mb-4">
                                <label for="hora" class="form-label">Nueva Hora</label>
                                <input type="time" class="form-control" id="hora" name="hora" value="<?php echo $reserva['hora']; ?>" required>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="ver_reservas.php" class="btn btn-secondary">Regresar</a>
                                <button type="submit" class="btn btn-success">Actualizar Cita</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
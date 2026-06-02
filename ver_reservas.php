<?php
// 1. Iniciar la sesión
session_start();

// 2. Incluir la conexión a la base de datos MySQL
require_once 'includes/db.php';

$mensaje = ""; // Variable para mostrar alertas

// ==========================================
// LÓGICA DEL BOTÓN "CANCELAR"
// ==========================================
if (isset($_GET['cancelar_id'])) {
    $id_reserva = mysqli_real_escape_string($conexion, $_GET['cancelar_id']);
    $sql_cancelar = "UPDATE reservas SET estado = 'Cancelada' WHERE id = '$id_reserva'";
    
    if (mysqli_query($conexion, $sql_cancelar)) {
        $mensaje = "<div class='alert alert-warning'>La reserva ha sido cancelada exitosamente.</div>";
    } else {
        $mensaje = "<div class='alert alert-danger'>Error al cancelar la reserva.</div>";
    }
}

// ==========================================
// LÓGICA DEL NUEVO BOTÓN "COMPLETAR"
// ==========================================
if (isset($_GET['completar_id'])) {
    $id_reserva = mysqli_real_escape_string($conexion, $_GET['completar_id']);
    
    // Actualizamos el estado a 'Completada'
    $sql_completar = "UPDATE reservas SET estado = 'Completada' WHERE id = '$id_reserva'";
    
    if (mysqli_query($conexion, $sql_completar)) {
        $mensaje = "<div class='alert alert-success'>¡El servicio se ha marcado como completado!</div>";
    } else {
        $mensaje = "<div class='alert alert-danger'>Error al completar la reserva.</div>";
    }
}

// ==========================================
// LÓGICA PARA LEER LAS RESERVAS
// ==========================================
$sql_reservas = "SELECT * FROM reservas ORDER BY fecha DESC, hora DESC";
$resultado = mysqli_query($conexion, $sql_reservas);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Reservas - Peluquería Canina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Peluquería Canina</a>
            <div class="d-flex">
                <a href="reservas.php" class="btn btn-light btn-sm me-2">Agendar Nueva Cita</a>
                <a href="index.php" class="btn btn-outline-light btn-sm">Volver al Inicio</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0 text-primary">Gestión de Reservas</h4>
            </div>
            <div class="card-body">
                
                <?php echo $mensaje; ?>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th># ID</th>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($resultado) > 0) {
                                while ($fila = mysqli_fetch_assoc($resultado)) {
                                    
                                    // Configuramos los colores según el estado
                                    if ($fila['estado'] == 'Cancelada') {
                                        $color_estado = 'text-danger fw-bold';
                                    } elseif ($fila['estado'] == 'Completada') {
                                        $color_estado = 'text-success fw-bold';
                                    } else {
                                        $color_estado = 'text-warning fw-bold'; // Pendiente o vacío
                                    }

                                    echo "<tr>";
                                    echo "<td>" . $fila['id'] . "</td>";
                                    echo "<td>" . $fila['fecha'] . "</td>";
                                    echo "<td>" . $fila['hora'] . "</td>";
                                    echo "<td class='{$color_estado}'>" . ($fila['estado'] ? $fila['estado'] : 'Pendiente') . "</td>";
                                    echo "<td>";
                                    
                                    // Mostrar botones solo si la cita NO está completada ni cancelada
                                    if ($fila['estado'] != 'Cancelada' && $fila['estado'] != 'Completada') {
                                        
                                        // BOTÓN NUEVO: COMPLETAR
                                        echo "<a href='ver_reservas.php?completar_id=" . $fila['id'] . "' class='btn btn-success btn-sm me-1' onclick='return confirm(\"¿Confirmar que el servicio ya se realizó?\");'>Completar</a>";
                                        
                                        // BOTÓN EDITAR
                                        echo "<a href='editar_reserva.php?id=" . $fila['id'] . "' class='btn btn-warning btn-sm me-1'>Editar</a>";
                                        
                                        // BOTÓN CANCELAR
                                        echo "<a href='ver_reservas.php?cancelar_id=" . $fila['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"¿Estás seguro de que deseas cancelar esta cita?\");'>Cancelar</a>";
                                    } else {
                                        echo "<span class='text-muted'>Finalizado</span>";
                                    }
                                    
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-muted'>No hay reservas registradas en el sistema.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
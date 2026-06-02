<?php
session_start();

// Incluir la conexión a la base de datos
require_once 'includes/db.php';

// Validar que el usuario haya iniciado sesión
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Consulta avanzada para traer SOLO los trabajos completados, cruzando datos de clientes y servicios
$sql_historial = "SELECT r.id, r.fecha, r.hora, r.estado, c.nombre AS cliente, s.nombre AS servicio, s.precio 
                  FROM reservas r
                  INNER JOIN clientes c ON r.cliente_id = c.id
                  INNER JOIN servicios s ON r.servicio_id = s.id
                  WHERE r.estado = 'Completada'
                  ORDER BY r.fecha DESC, r.hora DESC";

$resultado = mysqli_query($conexion, $sql_historial);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Trabajos - Peluquería Canina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Peluquería Canina - Historial</a>
            <div class="d-flex">
                <a href="ver_reservas.php" class="btn btn-primary btn-sm me-2">Gestionar Citas Activas</a>
                <a href="index.php" class="btn btn-outline-light btn-sm">Volver al Inicio</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Historial de Trabajos Completados</h4>
            </div>
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-striped table-bordered text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th># ID Cita</th>
                                <th>Cliente</th>
                                <th>Servicio Realizado</th>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Total Cobrado</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($resultado) > 0) {
                                $total_ganancias = 0;
                                while ($fila = mysqli_fetch_assoc($resultado)) {
                                    $total_ganancias += $fila['precio'];
                                    echo "<tr>";
                                    echo "<td>" . $fila['id'] . "</td>";
                                    echo "<td>" . $fila['cliente'] . "</td>";
                                    echo "<td>" . $fila['servicio'] . "</td>";
                                    echo "<td>" . $fila['fecha'] . "</td>";
                                    echo "<td>" . $fila['hora'] . "</td>";
                                    echo "<td class='fw-bold'>$" . number_format($fila['precio'], 2) . "</td>";
                                    echo "<td><span class='badge bg-success'>Completado</span></td>";
                                    echo "</tr>";
                                }
                                
                                // Mostrar una fila final con el resumen de ingresos totales
                                echo "<tr class='table-success fw-bold'>";
                                echo "<td colspan='5' class='text-end'>Ingresos Totales en Trabajos:</td>";
                                echo "<td colspan='2' class='text-start text-success'>$" . number_format($total_ganancias, 2) . "</td>";
                                echo "</tr>";

                            } else {
                                echo "<tr><td colspan='7' class='text-muted'>No hay registros de trabajos finalizados todavía.</td></tr>";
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
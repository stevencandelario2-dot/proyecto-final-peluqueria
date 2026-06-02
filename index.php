<?php
session_start();

// El candado nuevo: verificamos si existe el 'usuario_id' que creamos en el login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Peluquería Canina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center mt-5">
            <h1 class="display-4 mb-3 text-primary">Bienvenido al Sistema</h1>
            
            <p class="lead mb-5">
                Has iniciado sesión como: <strong class="text-dark"><?php echo $_SESSION['nombre']; ?></strong> 
                <span class="badge bg-info text-dark"><?php echo $_SESSION['rol']; ?></span>
            </p>

            <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                <a href="ver_reservas.php" class="btn btn-primary btn-lg px-4 gap-3">Gestionar Todas las Citas</a>
                <a href="logout.php" class="btn btn-outline-danger btn-lg px-4">Cerrar Sesión</a>
            </div>
        </div>
    </div>
</body>
</html>
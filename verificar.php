<?php
echo "La ruta donde estoy buscando es: " . __DIR__ . '/includes/db.php';
echo "<br>";
if (file_exists(__DIR__ . '/includes/db.php')) {
    echo "¡EL ARCHIVO EXISTE!";
} else {
    echo "NO ENCUENTRO EL ARCHIVO EN ESA RUTA.";
}
?>
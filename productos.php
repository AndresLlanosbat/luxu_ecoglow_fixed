<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Productos</title></head>
<body>
<h2>Gestión de Productos</h2>
<p>Aquí podrás agregar, editar o eliminar productos.</p>
<a href="dashboard.php">Volver</a>
</body>
</html>
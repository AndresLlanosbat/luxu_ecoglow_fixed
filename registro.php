<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = $_POST['usuario'];
    $clave   = password_hash($_POST['clave'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (usuario, clave) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $usuario, $clave);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error al registrar: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Registro</title></head>
<body>
<h2>Registro de Usuario</h2>
<form method="post">
  Usuario: <input type="text" name="usuario" required><br>
  Clave: <input type="password" name="clave" required><br>
  <button type="submit">Registrar</button>
</form>
</body>
</html>
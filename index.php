<?php
session_start();
require 'config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST['usuario']);
    $clave   = trim($_POST['clave']);

    $sql = "SELECT * FROM usuarios WHERE usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($clave, $row['clave'])) {
            $_SESSION['usuario'] = $usuario;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "⚠️ Contraseña incorrecta";
        }
    } else {
        $error = "⚠️ Usuario no encontrado";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
</head>
<body>
<h2>Inicio de Sesión</h2>
<form method="post">
  Usuario: <input type="text" name="usuario" required><br>
  Clave: <input type="password" name="clave" required><br>
  <button type="submit">Entrar</button>
</form>
<p style="color:red;"><?php echo $error; ?></p>
<a href="registro.php">Registrarse</a>
</body>
</html>
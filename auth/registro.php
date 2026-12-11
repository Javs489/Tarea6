<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") 
    {
    $usuarioInput = trim($_POST['usuario'] ?? '');
    $passInput = $_POST['contrasena'] ?? '';
    $repetirPassInput = $_POST['repetirContrasena'] ?? '';

    $consulta = $conexion->prepare('SELECT id FROM usuario WHERE nombre = ? LIMIT 1');
    $consulta->execute([$usuarioInput]);
    $usuarioYaExiste = $consulta->fetch();

    if ($usuarioInput === '' || $passInput === '') 
        {
        $error = "Rellena todos los campos.";
    } 
    elseif ($usuarioYaExiste) 
    {
        $error = "Ese nombre de usuario ya existe.";
    } 
    elseif ($passInput !== $repetirPassInput) {
        $error = "Las contraseñas no coinciden.";
    } 
    else 
    {
        $consulta = $conexion->prepare('INSERT INTO usuario (nombre, password) VALUES (?, ?)');
        $consulta->execute([$usuarioInput, password_hash($passInput, PASSWORD_DEFAULT)]);

        $logMsg = "[" . date("Y-m-d H:i:s") . "] - Usuario: $usuarioInput - Acción: Registro\n";
        file_put_contents(__DIR__ . '/log.txt', $logMsg, FILE_APPEND);

        header("Location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5" style="max-width: 400px;">
    <h3>Registrarse</h3>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Usuario:</label>
            <input type="text" name="usuario" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Contraseña:</label>
            <input type="password" name="contrasena" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Repetir Contraseña:</label>
            <input type="password" name="repetirContrasena" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-warning btn-block">Registrarse</button>
    </form>
</body>
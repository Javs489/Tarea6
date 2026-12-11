<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") 
    {
    $usuarioInput = trim($_POST['usuario'] ?? '');
    $passInput = $_POST['contrasena'] ?? '';

    $consulta = $conexion->prepare('SELECT id, nombre, password, rol FROM usuario WHERE nombre = :nombre LIMIT 1');
    $consulta->execute(['nombre' => $usuarioInput]);
    $user = $consulta->fetch();

    if ($user && password_verify($passInput, $user['password'])) 
    {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $user['nombre'];
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['rol']     = $user['rol'];

        $logMsg = "[" . date("Y-m-d H:i:s") . "] - Usuario: $usuarioInput - Acción: Login exitoso\n";
        file_put_contents(__DIR__ . '/log.txt', $logMsg, FILE_APPEND);

        header("Location: ../index.php");
        exit();
    } 
    else 
    {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5" style="max-width: 400px;">
    <h3>Iniciar Sesión</h3>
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
        <button type="submit" class="btn btn-warning btn-block">Loguearse</button>
        <a href="registro.php" class="btn btn-link btn-block">Crear cuenta</a>
    </form>
</body>
</html>

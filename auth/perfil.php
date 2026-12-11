<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['usuario'])) 
{
    header("Location: login.php");
    exit();
}

$MensajeDeError = "";

$ConsultaDeUsuario = $conexion->prepare('SELECT id, nombre, rol FROM usuario WHERE id = ?');
$ConsultaDeUsuario->execute([$_SESSION['user_id']]);
$DatosDelUsuario = $ConsultaDeUsuario->fetch();

if (!$DatosDelUsuario) 
{
    session_destroy();
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST['accion'] ?? '') === 'borrarCuenta') 
{
    $ContrasenaDeConfirmacion = $_POST['contrasenaConfirmacion'] ?? '';

    $ConsultaDeContrasena = $conexion->prepare('SELECT password FROM usuario WHERE id = ?');
    $ConsultaDeContrasena->execute([$_SESSION['user_id']]);
    $FilaDeContrasena = $ConsultaDeContrasena->fetch();

    if ($DatosDelUsuario['rol'] === 'admin') 
    {
        $MensajeDeError = "Un administrador no puede borrar su propia cuenta.";
    } 
    elseif (!$FilaDeContrasena || !password_verify($ContrasenaDeConfirmacion, $FilaDeContrasena['password'])) 
    {
        $MensajeDeError = "La contraseña es incorrecta, no se ha borrado la cuenta.";
    } 
    else 
    {
        $ConsultaDeBorrado = $conexion->prepare('DELETE FROM usuario WHERE id = ?');
        $ConsultaDeBorrado->execute([$_SESSION['user_id']]);

        $MensajeDeLog = "[" . date("Y-m-d H:i:s") . "] - Usuario: {$DatosDelUsuario['nombre']} - Acción: Cuenta eliminada por el propio usuario\n";
        file_put_contents(__DIR__ . '/log.txt', $MensajeDeLog, FILE_APPEND);

        $_SESSION = [];
        session_destroy();
        header("Location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi perfil</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="container mt-4">
    <?php require '../includes/menu.php'; ?>
    <h3><i class="bi bi-gear-fill mr-2" aria-hidden="true"></i>Mi perfil</h3>

    <?php if ($MensajeDeError): ?>
        <div class="alert alert-danger mt-3"><?php echo htmlspecialchars($MensajeDeError); ?></div>
    <?php endif; ?>

    <table class="table table-bordered mt-3" style="max-width: 450px;">
        <tr><th>ID</th><td><?php echo (int) $DatosDelUsuario['id']; ?></td></tr>
        <tr><th>Nombre</th><td><?php echo htmlspecialchars($DatosDelUsuario['nombre']); ?></td></tr>
        <tr><th>Rol</th><td><?php echo htmlspecialchars($DatosDelUsuario['rol']); ?></td></tr>
    </table>

    <h5 class="mt-4 text-danger">Zona peligrosa</h5>
    <form method="POST" style="max-width: 450px;"
          onsubmit="return confirm('Esta acción no se puede deshacer. ¿Seguro que quieres borrar tu cuenta?')">
        <div class="form-group">
            <label>Introduce tu contraseña para confirmar:</label>
            <input type="password" name="contrasenaConfirmacion" class="form-control" required>
        </div>
        <button name="accion" value="borrarCuenta" class="btn btn-danger">Borrar mi cuenta</button>
    </form>
</body>
</html>

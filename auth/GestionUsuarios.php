<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if (($_SESSION['rol'] ?? '') !== 'admin') {
    http_response_code(403);
    die('Acceso denegado: solo puedes entrar con el rol de admin asignado.');
}

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];

    if ($_POST['accion'] === 'editar') {
        $nombre = trim($_POST['nombre']);
        if ($nombre === '') {
            $mensaje = 'El nombre no puede estar vacío.';
        } else {
            try {
                $consulta = $conexion->prepare('UPDATE usuario SET nombre = ? WHERE id = ?');
                $consulta->execute([$nombre, $id]);
                if ($id === $_SESSION['user_id']) {
                    $_SESSION['usuario'] = $nombre;
                }
                $mensaje = 'Usuario actualizado.';
            } catch (PDOException $e) {
                $mensaje = 'No se pudo actualizar: ese nombre ya existe.';
            }
        }
    } elseif ($_POST['accion'] === 'borrar' && $id !== $_SESSION['user_id']) {
        $consulta = $conexion->prepare('DELETE FROM usuario WHERE id = ?');
        $consulta->execute([$id]);
        $mensaje = 'Usuario eliminado.';
    }
}

$usuarios = $conexion->query('SELECT id, nombre, rol FROM usuario ORDER BY id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de usuarios</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <?php require '../includes/menu.php'; ?>
    <h3>Gestión de usuarios</h3>

    <?php if ($mensaje): ?>
        <div class="alert alert-info mt-3"><?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>

    <table class="table table-bordered mt-3">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo htmlspecialchars($u['nombre']); ?></td>
                <td><?php echo htmlspecialchars($u['rol']); ?></td>
                <td>
                    <form method="POST" class="form-inline">
                        <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($u['nombre']); ?>" class="form-control mr-2" required>
                        <button name="accion" value="editar" class="btn btn-warning mr-2">Guardar</button>
                        <?php if ((int) $u['id'] !== $_SESSION['user_id']): ?>
                            <button name="accion" value="borrar" class="btn btn-danger" onclick="return confirm('¿Borrar este usuario?')">Borrar</button>
                        <?php endif; ?>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
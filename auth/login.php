<?php
session_start();
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuarioInput = trim($_POST['usuario'] ?? '');
    $passInput = $_POST['contrasena'] ?? '';
    $fichero = __DIR__ . '/credenciales.txt';

    if (file_exists($fichero)) {
        $credenciales = [];
        $lineas = file($fichero, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lineas as $linea) {
            // Divide solo en los dos primeros campos por si la contraseña contiene ':'
            $partes = explode(':', trim($linea), 2);
            if (count($partes) === 2) {
                $credenciales[] = [
                    'user' => trim($partes[0]),
                    'pass' => $partes[1],
                ];
            }
        }

        $loginValido = false;
        foreach ($credenciales as $item) {
            if ($item['user'] === $usuarioInput && $item['pass'] === $passInput) {
                $loginValido = true;
                break;
            }
        }

        if ($loginValido) {
            session_regenerate_id(true);
            $_SESSION['usuario'] = $usuarioInput;

            $logMsg = "[" . date("Y-m-d H:i:s") . "] - Usuario: $usuarioInput - Acción: Login exitoso\n";
            file_put_contents(__DIR__ . '/log.txt', $logMsg, FILE_APPEND);

            header("Location: ../index.php");
            exit();
        } else {
            $error = "Usuario o contraseña incorrectos.";
        }
    } else {
        $error = "No se encuentra el fichero de credenciales.";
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
    </form>
</body>
</html>

<?php
session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuarioAccion = $_SESSION['usuario'] ?? 'Invitado';
    $datosPost = substr(json_encode($_POST), 0, 250);

    $logMsg = "[" . date("Y-m-d H:i:s") . "] - Usuario: $usuarioAccion - Página: " . basename($_SERVER['PHP_SELF']) . " - Datos: $datosPost\n";
    file_put_contents('../auth/log.txt', $logMsg, FILE_APPEND);
}
?>

<!DOCTYPE html>
<html>
        <head>
                <title>Calculadora Básica</title>
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
        </head>
        <body class="container mt-4">
                <?php
                require '../includes/menu.php';
                require_once 'Calculadora.php';
                ?>
                <br>
                <h3>Calculadora Básica</h3>

                <?php
                $resultado_suma = $resultado_resta = $resultado_multiplicacion = $resultado_division = null;
                $error = null;

                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        try {
                                $numero1 = $_POST['numero1'] ?? '';
                                $numero2 = $_POST['numero2'] ?? '';

                                if (!is_numeric($numero1) || !is_numeric($numero2)) {
                                        throw new Exception("Error: Introduce únicamente valores numéricos válidos (no se permiten letras).");
                                }

                                $calc = new Calculadora($numero1, $numero2);

                                $resultado_suma = $calc->sumar();
                                $resultado_resta = $calc->restar();
                                $resultado_multiplicacion = $calc->multiplicar();
                                $resultado_division = $calc->dividir();

                        } catch (Exception $e) {
                                $error = $e->getMessage();
                        }
                }
                ?>

                <form method="POST" action="">
                        <div class="form-group">
                                <label>Número 1:</label>
                                <input type="text" name="numero1" class="form-control" placeholder="Escribe el primer numero" required>
                        </div>
                        <div class="form-group">
                                <label>Número 2:</label>
                                <input type="text" name="numero2" class="form-control" placeholder="Escribe el segundo numero" required>
                        </div>
                        <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-warning">Calcular</button>
                        </div>
                </form>

                <?php if ($error): ?>
                        <div class="alert alert-danger mt-3" role="alert">
                                <?php echo $error; ?>
                        </div>
                <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
                        <div class="card mt-3">
                                <div class="card-body">
                                        <?php
                                        echo "La suma de ambos números es: $resultado_suma <br>";
                                        echo "La resta de ambos números es: $resultado_resta <br>";
                                        echo "La multiplicación de ambos números es: $resultado_multiplicacion <br>";
                                        echo "La división de ambos números es: $resultado_division <br>";
                                        ?>
                                </div>
                        </div>
                <?php endif; ?>
        </body>
</html>

<?php
if (session_status() === PHP_SESSION_NONE) 
{
    session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark rounded shadow-sm mb-4">
    <a class="navbar-brand font-weight-bold" href="../index.php">2º ASIR - Web</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">

        <ul class="navbar-nav mr-auto">
            <?php if (isset($_SESSION['usuario'])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="/ejercicios/VEdad.php">Edad</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/ejercicios/NInvertido.php">Número Invertido</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/ejercicios/CBasica.php">Calculadora normal</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/ejercicios/CCientifica.php">Calculadora Científica</a>
                </li>

                <?php if (($_SESSION['rol'] ?? '') === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-warning font-weight-bold" href="/auth/ver_log.php">Ver Log</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-warning font-weight-bold" href="/auth/GestionUsuarios.php">Gestión de usuarios</a>
                    </li>
                <?php endif; ?>
            <?php endif; ?>
        </ul>

        <ul class="navbar-nav ml-auto">
            <?php if (isset($_SESSION['usuario'])): ?>

                <li class="nav-item navbar-text text-light mr-3">
                    Usuario: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-outline-light btn-sm mr-2" href="/auth/perfil.php" title="Mi perfil" aria-label="Mi perfil">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                            <path d="M9.405 1.05c-.413-1.4-2.397-1.4-2.81 0l-.1.34a1.464 1.464 0 0 1-2.105.872l-.31-.17c-1.283-.698-2.686.705-1.987 1.987l.169.311c.446.82.023 1.841-.872 2.105l-.34.1c-1.4.413-1.4 2.397 0 2.81l.34.1a1.464 1.464 0 0 1 .872 2.105l-.17.31c-.698 1.283.705 2.686 1.987 1.987l.311-.169a1.464 1.464 0 0 1 2.105.872l.1.34c.413 1.4 2.397 1.4 2.81 0l.1-.34a1.464 1.464 0 0 1 2.105-.872l.31.17c1.283.698 2.686-.705 1.987-1.987l-.169-.311a1.464 1.464 0 0 1 .872-2.105l.34-.1c1.4-.413 1.4-2.397 0-2.81l-.34-.1a1.464 1.464 0 0 1-.872-2.105l.17-.31c.698-1.283-.705-2.686-1.987-1.987l-.311.169a1.464 1.464 0 0 1-2.105-.872l-.1-.34zM8 10.93a2.929 2.929 0 1 1 0-5.86 2.929 2.929 0 0 1 0 5.858z"/>
                        </svg>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-outline-info btn-sm mr-2 text-white" href="/auth/cambiarContraseña.php">Cambiar Contraseña</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-danger btn-sm text-white" href="/auth/logout.php">Cerrar Sesión</a>
                </li>
            <?php else: ?>

                <li class="nav-item navbar-text text-muted mr-3">Invitado</li>
                <li class="nav-item">
                    <a class="nav-link btn btn-warning btn-sm text-dark mr-2" href="/auth/registro.php">Registrarse</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-success btn-sm text-white" href="/auth/login.php">Login</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

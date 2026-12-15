<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = $pageTitle ?? 'Famili App · Actividades infantiles en Vilassar de Mar y el Maresme';
$totalSeleccion = isset($_SESSION['seleccion']) && is_array($_SESSION['seleccion']) ? count($_SESSION['seleccion']) : 0;
$usuarioLogueado = isset($_SESSION['id_usuario']);
$esAdmin = isset($_SESSION['id_rol']) && (int)$_SESSION['id_rol'] === 1;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="index.php" class="logo">
                <span class="f1">F</span><span class="f2">a</span><span class="f3">mili</span> <span class="f4">App</span>
            </a>

            <nav class="nav-links">
                <a href="catalogo.php">Explorar actividades</a>
                <a href="index.php#categorias">Categorías</a>
                <?php if ($esAdmin): ?>
                    <a href="admin.php" style="color: var(--terracota); font-weight: 600;">Panel Admin</a>
                <?php endif; ?>
            </nav>

            <div class="nav-actions">
                <a href="seleccion.php" class="btn btn-outline">
                    <?= $totalSeleccion > 0 ? '♥' : '♡' ?> Mi Selección<?= $totalSeleccion > 0 ? " ($totalSeleccion)" : '' ?>
                </a>

                <?php if ($usuarioLogueado): ?>
                    <span style="font-size: 13px; font-weight: 600; color: var(--texto-oscuro);">
                        Hola, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
                    </span>
                    <a href="logout.php" class="btn btn-outline">Salir</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary">Ingresar / Registro</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
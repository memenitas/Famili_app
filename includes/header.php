<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = $pageTitle ?? 'Famili App · Actividades infantiles en Vilassar de Mar y el Maresme';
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
                <a href="index.php#sobre-nosotros">Sobre nosotros</a>
            </nav>

            <div class="nav-actions">
                <a href="catalogo.php" class="btn btn-outline">♡ Mi Selección</a>
                <a href="#acceso" class="btn btn-primary">Ingresar / Registro</a>
            </div>
        </div>
    </header>
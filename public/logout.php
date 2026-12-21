<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Limpiar datos de usuario y también su selección de favoritos
unset(
    $_SESSION['id_usuario'],
    $_SESSION['usuario_nombre'],
    $_SESSION['usuario_email'],
    $_SESSION['id_rol'],
    $_SESSION['seleccion']
);

session_destroy();

header('Location: index.php');
exit;

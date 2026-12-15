<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

unset(
    $_SESSION['id_usuario'],
    $_SESSION['usuario_nombre'],
    $_SESSION['usuario_email'],
    $_SESSION['id_rol']
);

header('Location: index.php');
exit;
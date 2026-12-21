<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Solo usuarios logueados con rol Familia pueden guardar favoritos
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

if ((int)($_SESSION['id_rol'] ?? 0) === 1) {
    header('Location: admin.php');
    exit;
}

if (!isset($_SESSION['seleccion']) || !is_array($_SESSION['seleccion'])) {
    $_SESSION['seleccion'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idActividad = isset($_POST['id_actividad']) ? (int)$_POST['id_actividad'] : 0;
    $redirect    = $_POST['redirect'] ?? 'catalogo.php';

    if (strpos($redirect, 'http') === 0 || strpos($redirect, '//') === 0) {
        $redirect = 'catalogo.php';
    }

    if ($idActividad > 0) {
        if (in_array($idActividad, $_SESSION['seleccion'], true)) {
            $_SESSION['seleccion'] = array_values(array_diff($_SESSION['seleccion'], [$idActividad]));
        } else {
            $_SESSION['seleccion'][] = $idActividad;
        }
    }

    header('Location: ' . $redirect);
    exit;
}

header('Location: catalogo.php');
exit;

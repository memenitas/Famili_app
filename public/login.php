<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si ya inició sesión, redirigir según rol
if (isset($_SESSION['id_usuario'])) {
    if ((int)$_SESSION['id_rol'] === 1) {
        header('Location: admin.php');
    } else {
        header('Location: index.php');
    }
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Por favor, ingresá tu correo y contraseña.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El formato del correo electrónico no es válido.';
    } else {
        $stmt = $pdo->prepare("SELECT id_usuario, nombre, email, password, id_rol FROM usuarios WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password'])) {
            $_SESSION['id_usuario']     = (int)$usuario['id_usuario'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_email']  = $usuario['email'];
            $_SESSION['id_rol']         = (int)$usuario['id_rol'];

            if ((int)$usuario['id_rol'] === 1) {
                header('Location: admin.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = 'Correo electrónico o contraseña incorrectos.';
        }
    }
}

$pageTitle = 'Famili App · Iniciar sesión';
require_once __DIR__ . '/../includes/header.php';
?>

<main class="section">
    <div class="container" style="max-width: 440px;">
        <div style="background: var(--blanco); border: 1px solid var(--borde-suave); border-radius: 16px; padding: 32px;">
            <h1 style="font-size: 24px; color: var(--terracota); margin-bottom: 6px;">Iniciar sesión</h1>
            <p style="font-size: 14px; color: var(--texto-gris); margin-bottom: 24px;">
                Accedé a tu cuenta de Famili App
            </p>

            <?php if ($error !== ''): ?>
                <div role="alert" class="alert-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" novalidate style="display: flex; flex-direction: column; gap: 14px;">
                <div>
                    <label for="email" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Correo electrónico</label>
                    <input type="email" name="email" id="email" required
                           value="<?= htmlspecialchars($email) ?>"
                           placeholder="tu@email.com"
                           style="width:100%; padding:10px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <div>
                    <label for="password" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Contraseña</label>
                    <input type="password" name="password" id="password" required
                           placeholder="••••••••"
                           style="width:100%; padding:10px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <button type="submit" class="btn btn-primary btn-full" style="margin-top: 6px;">Entrar</button>
            </form>

            <div style="background: var(--bg-beige); padding: 12px; border-radius: 10px; font-size: 12px; color: var(--texto-gris); margin-top: 20px;">
                <strong>Usuarios de prueba:</strong><br>
                Admin: <code>admin@famili.app</code> · Clave: <code>Admin1234</code><br>
                Familia: <code>laura.familia@gmail.com</code> · Clave: <code>Admin1234</code>
            </div>

            <p style="font-size: 13px; color: var(--texto-gris); text-align: center; margin-top: 16px;">
                ¿Todavía no tenés cuenta? <a href="registro.php" style="color: var(--terracota); font-weight: 600;">Registrate gratis</a>
            </p>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

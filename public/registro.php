<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si ya inició sesión, redirigir
if (isset($_SESSION['id_usuario'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$nombre    = '';
$apellidos = '';
$email     = '';
$telefono  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $telefono  = trim($_POST['telefono'] ?? '');
    $password  = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($nombre === '' || $email === '' || $password === '') {
        $error = 'Por favor, completá los campos obligatorios (*).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo electrónico no tiene un formato válido.';
    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } elseif ($password !== $password2) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        // Comprobar si el correo ya está registrado
        $stmtCheck = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE email = :email");
        $stmtCheck->execute([':email' => $email]);

        if ($stmtCheck->fetch()) {
            $error = 'Ya existe una cuenta registrada con ese correo electrónico.';
        } else {
            // Encriptar contraseña e insertar usuario con rol Familia (id_rol = 2)
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $sqlInsert = "INSERT INTO usuarios (nombre, apellidos, email, password, telefono, id_rol)
                          VALUES (:nombre, :apellidos, :email, :password, :telefono, 2)";
            $stmtInsert = $pdo->prepare($sqlInsert);
            $stmtInsert->execute([
                ':nombre'    => $nombre,
                ':apellidos' => $apellidos !== '' ? $apellidos : null,
                ':email'     => $email,
                ':password'  => $passwordHash,
                ':telefono'  => $telefono !== '' ? $telefono : null
            ]);

            // Iniciar sesión automáticamente
            $_SESSION['id_usuario']     = (int)$pdo->lastInsertId();
            $_SESSION['usuario_nombre'] = $nombre;
            $_SESSION['usuario_email']  = $email;
            $_SESSION['id_rol']         = 2;

            header('Location: index.php');
            exit;
        }
    }
}

$pageTitle = 'Famili App · Crear cuenta';
require_once __DIR__ . '/../includes/header.php';
?>

<main class="section">
    <div class="container" style="max-width: 480px;">
        <div style="background: var(--blanco); border: 1px solid var(--borde-suave); border-radius: 16px; padding: 32px;">
            <h1 style="font-size: 24px; color: var(--terracota); margin-bottom: 6px;">Crear cuenta de familia</h1>
            <p style="font-size: 14px; color: var(--texto-gris); margin-bottom: 24px;">
                Registrate para guardar tus actividades y gestionar tus consultas
            </p>

            <?php if ($error !== ''): ?>
                <div style="background: #FDE8E8; border: 1px solid #C2410C; color: #9B1C1C; padding: 12px; border-radius: 10px; font-size: 13px; margin-bottom: 16px;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="registro.php" method="POST" style="display: flex; flex-direction: column; gap: 14px;">
                <div>
                    <label for="nombre" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Nombre *</label>
                    <input type="text" name="nombre" id="nombre" required
                           value="<?= htmlspecialchars($nombre) ?>"
                           style="width:100%; padding:10px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <div>
                    <label for="apellidos" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Apellidos</label>
                    <input type="text" name="apellidos" id="apellidos"
                           value="<?= htmlspecialchars($apellidos) ?>"
                           style="width:100%; padding:10px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <div>
                    <label for="email" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Correo electrónico *</label>
                    <input type="email" name="email" id="email" required
                           value="<?= htmlspecialchars($email) ?>"
                           style="width:100%; padding:10px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <div>
                    <label for="telefono" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Teléfono (opcional)</label>
                    <input type="tel" name="telefono" id="telefono"
                           value="<?= htmlspecialchars($telefono) ?>"
                           style="width:100%; padding:10px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <div>
                    <label for="password" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Contraseña (mínimo 6 caracteres) *</label>
                    <input type="password" name="password" id="password" required minlength="6"
                           style="width:100%; padding:10px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <div>
                    <label for="password2" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Repetir contraseña *</label>
                    <input type="password" name="password2" id="password2" required minlength="6"
                           style="width:100%; padding:10px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <button type="submit" class="btn btn-primary btn-full" style="margin-top: 6px;">Registrarme</button>
            </form>

            <p style="font-size: 13px; color: var(--texto-gris); text-align: center; margin-top: 20px;">
                ¿Ya tenés cuenta? <a href="login.php" style="color: var(--terracota); font-weight: 600;">Iniciá sesión</a>
            </p>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
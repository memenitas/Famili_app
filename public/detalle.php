<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT a.*, c.nombre AS categoria_nombre
        FROM actividades a
        INNER JOIN categorias c ON a.id_categoria = c.id_categoria
        WHERE a.id_actividad = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$actividad = $stmt->fetch();

if (!$actividad) {
    header('Location: catalogo.php');
    exit;
}

// Variables para feedback del formulario de contacto
$mensajeExito = '';
$mensajeError = '';
$nombreForm   = $_SESSION['usuario_nombre'] ?? '';
$emailForm    = $_SESSION['usuario_email'] ?? '';
$telefonoForm = '';
$textoForm    = '';

// Procesar envío del formulario de contacto (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar_consulta'])) {
    $nombreForm   = trim($_POST['nombre_remitente'] ?? '');
    $emailForm    = trim($_POST['email_remitente'] ?? '');
    $telefonoForm = trim($_POST['telefono_remitente'] ?? '');
    $textoForm    = trim($_POST['mensaje'] ?? '');
    $idUsuario    = $_SESSION['id_usuario'] ?? null;

    if ($nombreForm === '' || $emailForm === '' || $textoForm === '') {
        $mensajeError = 'Por favor, completá tu nombre, correo electrónico y el mensaje.';
    } elseif (!filter_var($emailForm, FILTER_VALIDATE_EMAIL)) {
        $mensajeError = 'El formato del correo electrónico no es válido.';
    } else {
        $sqlInsert = "INSERT INTO mensajes_contacto 
                      (id_actividad, id_usuario, nombre_remitente, email_remitente, telefono_remitente, mensaje)
                      VALUES (:id_actividad, :id_usuario, :nombre, :email, :telefono, :mensaje)";
        $stmtInsert = $pdo->prepare($sqlInsert);
        $stmtInsert->execute([
            ':id_actividad' => $id,
            ':id_usuario'   => $idUsuario,
            ':nombre'       => $nombreForm,
            ':email'        => $emailForm,
            ':telefono'     => $telefonoForm !== '' ? $telefonoForm : null,
            ':mensaje'      => $textoForm
        ]);

        $mensajeExito = '¡Consulta enviada! La entidad organizadora recibió tu solicitud y te responderá pronto.';
        $textoForm = '';
    }
}

$estaGuardada = in_array($id, $_SESSION['seleccion'] ?? [], true);

$pageTitle = 'Famili App · ' . $actividad['titulo'];
require_once __DIR__ . '/../includes/header.php';
?>

<main class="section">
    <div class="container">
        <p style="font-size: 13px; color: var(--texto-gris); margin-bottom: 20px;">
            <a href="index.php">Inicio</a> ›
            <a href="catalogo.php">Catálogo</a> ›
            <span><?= htmlspecialchars($actividad['titulo']) ?></span>
        </p>

        <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 32px; align-items: start;">
            <!-- Columna izquierda: información principal -->
            <div>
                <div style="height: 260px; background: var(--bg-beige); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: var(--verde-bosque); font-weight: 600; margin-bottom: 20px;">
                    <?= htmlspecialchars($actividad['categoria_nombre']) ?> · <?= htmlspecialchars($actividad['municipio']) ?>
                </div>

                <div class="badges" style="margin-bottom: 12px;">
                    <span class="badge"><?= (int)$actividad['edad_min'] ?> a <?= (int)$actividad['edad_max'] ?> años</span>
                    <?php if (!empty($actividad['es_inclusiva'])): ?>
                        <span class="badge badge-inclusiva">Adaptada NEE</span>
                    <?php endif; ?>
                    <span class="badge"><?= htmlspecialchars($actividad['categoria_nombre']) ?></span>
                </div>

                <h1 style="font-size: 28px; color: var(--terracota); margin-bottom: 6px;">
                    <?= htmlspecialchars($actividad['titulo']) ?>
                </h1>
                <p style="font-size: 15px; color: var(--texto-gris); margin-bottom: 24px;">
                    Impartido por <strong><?= htmlspecialchars($actividad['nombre_organizador']) ?></strong>
                </p>

                <hr style="border: none; border-top: 1px solid var(--borde-suave); margin-bottom: 24px;">

                <h2 style="font-size: 18px; color: var(--texto-oscuro); margin-bottom: 10px;">Sobre la actividad</h2>
                <p style="color: var(--texto-oscuro); margin-bottom: 24px;">
                    <?= nl2br(htmlspecialchars($actividad['descripcion'])) ?>
                </p>

                <h2 style="font-size: 18px; color: var(--texto-oscuro); margin-bottom: 10px;">Ubicación</h2>
                <div style="background: var(--bg-beige); padding: 18px; border-radius: 12px; margin-bottom: 20px;">
                    <strong><?= htmlspecialchars($actividad['direccion'] ?? 'Dirección a consultar') ?></strong>
                    <p style="font-size: 13px; color: var(--texto-gris);">
                        <?= htmlspecialchars($actividad['municipio']) ?> (<?= htmlspecialchars($actividad['codigo_postal'] ?? '') ?>) · Maresme
                    </p>
                </div>

                <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                    <a href="catalogo.php" class="btn btn-outline">← Volver al catálogo</a>

                    <form action="toggle_seleccion.php" method="POST">
                        <input type="hidden" name="id_actividad" value="<?= $id ?>">
                        <input type="hidden" name="redirect" value="detalle.php?id=<?= $id ?>">
                        <button type="submit" class="btn btn-outline">
                            <?= $estaGuardada ? '♥ Guardada en Mi Selección' : '♡ Guardar en Mi Selección' ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Columna derecha: tarjeta de precio y formulario de contacto -->
            <aside style="background: var(--blanco); border: 1px solid var(--borde-suave); border-radius: 16px; padding: 24px;">
                <div style="font-size: 28px; font-weight: 700; color: var(--terracota); margin-bottom: 4px;">
                    <?= number_format((float)$actividad['precio'], 0) ?> € <span style="font-size: 14px; font-weight: 400; color: var(--texto-gris);">/ mes</span>
                </div>
                <p style="font-size: 13px; color: var(--texto-gris); margin-bottom: 16px;">
                    Contacto directo: <?= htmlspecialchars($actividad['email_organizador']) ?>
                </p>

                <div style="background: var(--bg-beige); padding: 14px; border-radius: 10px; margin-bottom: 20px;">
                    <span style="display: block; font-size: 11px; color: var(--texto-gris); font-weight: 600;">Horario</span>
                    <strong style="font-size: 14px;"><?= htmlspecialchars($actividad['horario'] ?? 'A confirmar con el centro') ?></strong>
                </div>

                <hr style="border: none; border-top: 1px solid var(--borde-suave); margin-bottom: 20px;">

                <h3 style="font-size: 16px; color: var(--texto-oscuro); margin-bottom: 12px;">Contactar / Solicitar plaza</h3>

                <?php if ($mensajeExito !== ''): ?>
                    <div style="background: #E6F4EA; border: 1px solid #2D6A4F; color: #1E4620; padding: 12px; border-radius: 10px; font-size: 13px; margin-bottom: 16px;">
                        <?= htmlspecialchars($mensajeExito) ?>
                    </div>
                <?php endif; ?>

                <?php if ($mensajeError !== ''): ?>
                    <div style="background: #FDE8E8; border: 1px solid #C2410C; color: #9B1C1C; padding: 12px; border-radius: 10px; font-size: 13px; margin-bottom: 16px;">
                        <?= htmlspecialchars($mensajeError) ?>
                    </div>
                <?php endif; ?>

                <form action="detalle.php?id=<?= $id ?>" method="POST" style="display: flex; flex-direction: column; gap: 12px;">
                    <div>
                        <label for="nombre_remitente" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Tu nombre *</label>
                        <input type="text" name="nombre_remitente" id="nombre_remitente" required
                               value="<?= htmlspecialchars($nombreForm) ?>"
                               placeholder="Ej. María García"
                               style="width:100%; padding:9px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                    </div>

                    <div>
                        <label for="email_remitente" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Correo electrónico *</label>
                        <input type="email" name="email_remitente" id="email_remitente" required
                               value="<?= htmlspecialchars($emailForm) ?>"
                               placeholder="tu@email.com"
                               style="width:100%; padding:9px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                    </div>

                    <div>
                        <label for="telefono_remitente" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Teléfono (opcional)</label>
                        <input type="tel" name="telefono_remitente" id="telefono_remitente"
                               value="<?= htmlspecialchars($telefonoForm) ?>"
                               placeholder="Ej. 600 123 456"
                               style="width:100%; padding:9px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                    </div>

                    <div>
                        <label for="mensaje" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Consulta o edad del niño/a *</label>
                        <textarea name="mensaje" id="mensaje" rows="3" required
                                  placeholder="Hola, me gustaría pedir información sobre plazas disponibles..."
                                  style="width:100%; padding:9px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit; resize:vertical;"><?= htmlspecialchars($textoForm) ?></textarea>
                    </div>

                    <button type="submit" name="enviar_consulta" class="btn btn-primary btn-full">
                        Enviar consulta
                    </button>
                </form>
            </aside>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
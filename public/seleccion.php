<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Opción para vaciar toda la selección
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['vaciar_seleccion'])) {
    $_SESSION['seleccion'] = [];
    header('Location: seleccion.php');
    exit;
}

$idsSeleccionados = $_SESSION['seleccion'] ?? [];
$actividades = [];

if (!empty($idsSeleccionados)) {
    // Generar tantos signos '?' como IDs haya en la sesión
    $placeholders = implode(',', array_fill(0, count($idsSeleccionados), '?'));
    $sql = "SELECT a.*, c.nombre AS categoria_nombre
            FROM actividades a
            INNER JOIN categorias c ON a.id_categoria = c.id_categoria
            WHERE a.id_actividad IN ($placeholders)
            ORDER BY a.titulo ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array_values($idsSeleccionados));
    $actividades = $stmt->fetchAll();
}

$pageTitle = 'Famili App · Mi Selección';
require_once __DIR__ . '/../includes/header.php';
?>

<main class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Mi Selección de actividades</h2>
                <p>Guardá tus propuestas favoritas para comparar horarios, precios y contactar fácilmente</p>
            </div>
            <?php if (!empty($actividades)): ?>
                <form action="seleccion.php" method="POST">
                    <button type="submit" name="vaciar_seleccion" class="btn btn-outline">Vaciar lista</button>
                </form>
            <?php endif; ?>
        </div>

        <?php if (empty($actividades)): ?>
            <div style="background: var(--blanco); border: 1px solid var(--borde-suave); border-radius: 16px; padding: 40px; text-align: center;">
                <p style="font-size: 16px; color: var(--texto-oscuro); margin-bottom: 8px; font-weight: 600;">
                    Todavía no tenés actividades en tu selección
                </p>
                <p style="font-size: 14px; color: var(--texto-gris); margin-bottom: 20px;">
                    Explorá el catálogo y pulsá «Guardar en mi selección» en las actividades que te interesen.
                </p>
                <a href="catalogo.php" class="btn btn-primary">Explorar catálogo</a>
            </div>
        <?php else: ?>
            <div class="grid-activities">
                <?php foreach ($actividades as $act): ?>
                    <article class="activity-card">
                        <div class="activity-thumb">
                            <?= htmlspecialchars($act['categoria_nombre']) ?>
                        </div>
                        <div class="activity-body">
                            <div class="badges">
                                <span class="badge"><?= (int)$act['edad_min'] ?> a <?= (int)$act['edad_max'] ?> años</span>
                                <?php if (!empty($act['es_inclusiva'])): ?>
                                    <span class="badge badge-inclusiva">Adaptada NEE</span>
                                <?php endif; ?>
                            </div>

                            <span class="activity-category"><?= htmlspecialchars($act['categoria_nombre']) ?></span>
                            <h3 class="activity-title"><?= htmlspecialchars($act['titulo']) ?></h3>
                            <p class="activity-meta">
                                <?= htmlspecialchars($act['municipio']) ?> · <?= htmlspecialchars($act['horario'] ?? 'Horario a consultar') ?>
                            </p>

                            <div class="activity-price">
                                <?= number_format((float)$act['precio'], 0) ?> € <span>/ mes</span>
                            </div>

                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                <a href="detalle.php?id=<?= (int)$act['id_actividad'] ?>" class="btn btn-primary btn-full">
                                    Ver detalle y contactar
                                </a>
                                <form action="toggle_seleccion.php" method="POST">
                                    <input type="hidden" name="id_actividad" value="<?= (int)$act['id_actividad'] ?>">
                                    <input type="hidden" name="redirect" value="seleccion.php">
                                    <button type="submit" class="btn btn-outline btn-full">♥ Quitar de mi selección</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<?php
require_once __DIR__ . '/../config/db.php';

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

        <div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 32px; align-items: start;">
            <!-- Columna izquierda: información principal -->
            <div>
                <div style="height: 280px; background: var(--bg-beige); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: var(--verde-bosque); font-weight: 600; margin-bottom: 20px;">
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
                <div style="background: var(--bg-beige); padding: 18px; border-radius: 12px;">
                    <strong><?= htmlspecialchars($actividad['direccion'] ?? 'Dirección a consultar') ?></strong>
                    <p style="font-size: 13px; color: var(--texto-gris);">
                        <?= htmlspecialchars($actividad['municipio']) ?> (<?= htmlspecialchars($actividad['codigo_postal'] ?? '') ?>) · Maresme
                    </p>
                </div>
            </div>

            <!-- Columna derecha: tarjeta de reserva/contacto -->
            <aside style="background: var(--blanco); border: 1px solid var(--borde-suave); border-radius: 16px; padding: 24px;">
                <div style="font-size: 28px; font-weight: 700; color: var(--terracota); margin-bottom: 4px;">
                    <?= number_format((float)$actividad['precio'], 0) ?> € <span style="font-size: 14px; font-weight: 400; color: var(--texto-gris);">/ mes</span>
                </div>
                <p style="font-size: 13px; color: var(--texto-gris); margin-bottom: 20px;">
                    Contacto directo: <?= htmlspecialchars($actividad['email_organizador']) ?>
                </p>

                <div style="background: var(--bg-beige); padding: 14px; border-radius: 10px; margin-bottom: 20px;">
                    <span style="display: block; font-size: 11px; color: var(--texto-gris); font-weight: 600;">Horario</span>
                    <strong style="font-size: 14px;"><?= htmlspecialchars($actividad['horario'] ?? 'A confirmar con el centro') ?></strong>
                </div>

                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="mailto:<?= htmlspecialchars($actividad['email_organizador']) ?>?subject=Consulta%20Famili%20App:%20<?= urlencode($actividad['titulo']) ?>" class="btn btn-primary btn-full">
                        Contactar / Inscribirse
                    </a>
                    <a href="catalogo.php" class="btn btn-outline btn-full">
                        ← Volver al catálogo
                    </a>
                </div>
            </aside>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
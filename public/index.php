<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$categorias = $pdo->query("SELECT id_categoria, nombre FROM categorias ORDER BY id_categoria ASC")->fetchAll();

$actividades = $pdo->query("SELECT a.*, c.nombre AS categoria_nombre
                            FROM actividades a
                            INNER JOIN categorias c ON a.id_categoria = c.id_categoria
                            ORDER BY a.creado_en DESC
                            LIMIT 6")->fetchAll();

$imagenesCategoria = [
    1 => 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?auto=format&fit=crop&w=800&q=80',
    2 => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=800&q=80',
    3 => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=800&q=80',
    4 => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&w=800&q=80',
    5 => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=80',
    6 => 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=800&q=80',
];
$imagenDefecto = 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=800&q=80';

$seleccionActual = $_SESSION['seleccion'] ?? [];
$esAdmin = isset($_SESSION['id_rol']) && (int)$_SESSION['id_rol'] === 1;

$pageTitle = 'Famili App · Actividades infantiles en Vilassar de Mar y el Maresme';
require_once __DIR__ . '/../includes/header.php';
?>

<main>
    <section class="hero-v3">
        <div class="container">
            <span style="display: inline-block; font-size: 13px; color: var(--texto-gris); margin-bottom: 8px;">Un mundo por descubrir, cerca de casa</span>
            <h1 style="font-size: 32px; color: var(--terracota); margin-bottom: 8px;">Encontrá actividades para tus hijos</h1>
            <p style="font-size: 15px; color: var(--texto-gris);">Talleres, deportes y cursos en Vilassar de Mar y el Maresme</p>

            <form action="catalogo.php" method="GET" class="search-bar-v3">
                <div class="search-field-v3">
                    <label for="municipio">Localidad</label>
                    <select name="municipio" id="municipio">
                        <option value="Vilassar de Mar">Vilassar de Mar</option>
                        <option value="">Todo el Maresme</option>
                    </select>
                </div>

                <div class="search-field-v3">
                    <label for="rango_edad">Rango de edad</label>
                    <select name="rango_edad" id="rango_edad">
                        <option value="">Todas las edades</option>
                        <option value="0-2">0 a 2 años</option>
                        <option value="3-5">3 a 5 años</option>
                        <option value="6-8">6 a 8 años</option>
                        <option value="9-12">9 a 12 años</option>
                        <option value="12-18">12+ años</option>
                    </select>
                </div>

                <div class="search-field-v3">
                    <label for="id_categoria">Categoría</label>
                    <select name="id_categoria" id="id_categoria">
                        <option value="">Todas</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= (int)$cat['id_categoria'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Buscar</button>
            </form>
        </div>
    </section>

    <section class="section" id="categorias">
        <div class="container">
            <div class="section-header">
                <div>
                    <h2>Actividades destacadas en Vilassar de Mar</h2>
                    <p>Propuestas verificadas cerca tuyo</p>
                </div>
                <a href="catalogo.php" style="font-size: 14px; font-weight: 600; color: var(--terracota);">Ver todo el catálogo →</a>
            </div>

            <div class="cards-grid-v3">
                <?php foreach ($actividades as $act): ?>
                    <?php
                    $idAct = (int)$act['id_actividad'];
                    $idCat = (int)$act['id_categoria'];
                    $imgUrl = $imagenesCategoria[$idCat] ?? $imagenDefecto;
                    $estaGuardada = in_array($idAct, $seleccionActual, true);
                    ?>
                    <article class="card-v3">
                        <a href="detalle.php?id=<?= $idAct ?>" class="card-img-link" aria-label="Ver detalle de <?= htmlspecialchars($act['titulo']) ?>">
                            <img src="<?= htmlspecialchars($imgUrl) ?>"
                                 alt="<?= htmlspecialchars($act['titulo']) ?>">
                        </a>

                        <div class="card-body-v3">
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
                            <p class="activity-price">
                                <?= number_format((float)$act['precio'], 0) ?> € <span>/ mes</span>
                            </p>

                            <div style="display: flex; gap: 8px; align-items: center;">
                                <a href="detalle.php?id=<?= $idAct ?>" class="btn btn-primary" style="flex: 1;">
                                    Ver detalle
                                </a>

                                <?php if (!$esAdmin): ?>
                                    <form action="toggle_seleccion.php" method="POST" style="margin: 0;">
                                        <input type="hidden" name="id_actividad" value="<?= $idAct ?>">
                                        <input type="hidden" name="redirect" value="index.php">
                                        <button type="submit"
                                                class="btn btn-outline"
                                                title="<?= $estaGuardada ? 'Quitar de Mi Selección' : 'Guardar en Mi Selección' ?>"
                                                aria-label="<?= $estaGuardada ? 'Quitar de Mi Selección' : 'Guardar en Mi Selección' ?>"
                                                style="padding: 9px 14px; font-size: 16px;">
                                            <?= $estaGuardada ? '♥' : '♡' ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


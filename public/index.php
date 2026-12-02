<?php
require_once __DIR__ . '/../config/db.php';

// Obtener categorías para el buscador y las tarjetas de exploración
$stmtCategorias = $pdo->query("SELECT id_categoria, nombre, descripcion FROM categorias ORDER BY id_categoria ASC");
$categorias = $stmtCategorias->fetchAll();

// Obtener actividades destacadas con el nombre de su categoría
$sqlDestacadas = "SELECT a.*, c.nombre AS categoria_nombre
                  FROM actividades a
                  INNER JOIN categorias c ON a.id_categoria = c.id_categoria
                  ORDER BY a.creado_en DESC
                  LIMIT 6";
$stmtDestacadas = $pdo->query($sqlDestacadas);
$actividades = $stmtDestacadas->fetchAll();

$pageTitle = 'Famili App · Encontrá actividades para tus hijos';
require_once __DIR__ . '/../includes/header.php';
?>

<main>
    <!-- Hero y Buscador -->
    <section class="hero">
        <div class="container">
            <p class="hero-eyebrow">Un mundo por descubrir, cerca de casa</p>
            <h1>Encontrá actividades para tus hijos</h1>
            <p class="hero-subtitle">Talleres, deportes y cursos en Vilassar de Mar y el Maresme</p>

            <form action="catalogo.php" method="GET" class="search-box">
                <div class="search-field">
                    <label for="edad">Edad del niño/a</label>
                    <select name="edad" id="edad">
                        <option value="">Elegí la edad</option>
                        <option value="4">3 a 5 años</option>
                        <option value="7">6 a 8 años</option>
                        <option value="10">9 a 12 años</option>
                        <option value="14">12+ años</option>
                    </select>
                </div>

                <div class="search-field">
                    <label for="municipio">Localidad</label>
                    <select name="municipio" id="municipio">
                        <option value="Vilassar de Mar">Vilassar de Mar</option>
                        <option value="">Todas (Maresme)</option>
                    </select>
                </div>

                <div class="search-field">
                    <label for="categoria">Categoría</label>
                    <select name="categoria" id="categoria">
                        <option value="">Todas</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id_categoria'] ?>">
                                <?= htmlspecialchars($cat['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Buscar</button>
            </form>
        </div>
    </section>

    <!-- Explorar por categoría -->
    <section class="section" id="categorias">
        <div class="container">
            <div class="section-header">
                <div>
                    <h2>Explorá por categoría</h2>
                    <p>Elegí según sus intereses</p>
                </div>
            </div>

            <div class="grid-categories">
                <?php foreach ($categorias as $cat): ?>
                    <a href="catalogo.php?categoria=<?= $cat['id_categoria'] ?>" class="category-card">
                        <h3><?= htmlspecialchars($cat['nombre']) ?> →</h3>
                        <p><?= htmlspecialchars($cat['descripcion']) ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Actividades destacadas -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <div>
                    <h2>Actividades destacadas en Vilassar de Mar</h2>
                    <p>Propuestas verificadas cerca tuyo</p>
                </div>
                <a href="catalogo.php" style="color: var(--terracota); font-weight: 600; font-size: 14px;">
                    Ver todo el catálogo →
                </a>
            </div>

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

                            <a href="detalle.php?id=<?= (int)$act['id_actividad'] ?>" class="btn btn-primary btn-full">
                                Ver detalle
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
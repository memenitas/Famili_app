<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$categorias = $pdo->query("SELECT id_categoria, nombre FROM categorias ORDER BY nombre ASC")->fetchAll();

// Recoger filtros GET
$rangoEdad  = isset($_GET['rango_edad']) ? trim($_GET['rango_edad']) : '';
$idCat      = isset($_GET['id_categoria']) && $_GET['id_categoria'] !== '' ? (int)$_GET['id_categoria'] : null;
$municipio  = isset($_GET['municipio']) ? trim($_GET['municipio']) : '';
$precioMax  = isset($_GET['precio_max']) && $_GET['precio_max'] !== '' ? (float)$_GET['precio_max'] : null;
$inclusiva  = isset($_GET['es_inclusiva']) && $_GET['es_inclusiva'] === '1';

$where  = [];
$params = [];

if ($rangoEdad !== '' && strpos($rangoEdad, '-') !== false) {
    [$minSel, $maxSel] = array_map('intval', explode('-', $rangoEdad, 2));
    // Solapamiento de rangos: la actividad incluye al menos parte de ese rango etario
    $where[] = 'a.edad_min <= :rango_max AND a.edad_max >= :rango_min';
    $params[':rango_min'] = $minSel;
    $params[':rango_max'] = $maxSel;
}
if ($idCat !== null) {
    $where[] = 'a.id_categoria = :id_cat';
    $params[':id_cat'] = $idCat;
}
if ($municipio !== '') {
    $where[] = 'a.municipio = :municipio';
    $params[':municipio'] = $municipio;
}
if ($precioMax !== null) {
    $where[] = 'a.precio <= :precio_max';
    $params[':precio_max'] = $precioMax;
}
if ($inclusiva) {
    $where[] = 'a.es_inclusiva = 1';
}

$sql = "SELECT a.*, c.nombre AS categoria_nombre
        FROM actividades a
        INNER JOIN categorias c ON a.id_categoria = c.id_categoria";

if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY a.creado_en DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$actividades = $stmt->fetchAll();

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

$pageTitle = 'Famili App · Catálogo de actividades';
require_once __DIR__ . '/../includes/header.php';
?>

<main class="section">
    <div class="container">
        <h1 style="font-size: 28px; color: var(--terracota); margin-bottom: 4px;">Catálogo de actividades</h1>
        <p style="font-size: 14px; color: var(--texto-gris); margin-bottom: 28px;">
            <?= count($actividades) ?> actividad(es) encontrada(s)
        </p>

        <div class="catalogo-layout">
            <aside style="background: var(--blanco); border: 1px solid var(--borde-suave); border-radius: 16px; padding: 20px;">
                <h2 style="font-size: 16px; color: var(--texto-oscuro); margin-bottom: 16px;">Filtros</h2>

                <form action="catalogo.php" method="GET" novalidate style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label for="rango_edad" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Rango de edad</label>
                        <select name="rango_edad" id="rango_edad" style="width:100%; padding:8px 10px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit; background:var(--blanco);">
                            <option value="">Todas las edades</option>
                            <option value="0-2" <?= $rangoEdad === '0-2' ? 'selected' : '' ?>>0 a 2 años</option>
                            <option value="3-5" <?= $rangoEdad === '3-5' ? 'selected' : '' ?>>3 a 5 años</option>
                            <option value="6-8" <?= $rangoEdad === '6-8' ? 'selected' : '' ?>>6 a 8 años</option>
                            <option value="9-12" <?= $rangoEdad === '9-12' ? 'selected' : '' ?>>9 a 12 años</option>
                            <option value="12-18" <?= $rangoEdad === '12-18' ? 'selected' : '' ?>>12+ años</option>
                        </select>
                    </div>

                    <div>
                        <label for="id_categoria" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Categoría</label>
                        <select name="id_categoria" id="id_categoria" style="width:100%; padding:8px 10px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit; background:var(--blanco);">
                            <option value="">Todas las categorías</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= (int)$cat['id_categoria'] ?>" <?= $idCat === (int)$cat['id_categoria'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="municipio" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Localidad</label>
                        <select name="municipio" id="municipio" style="width:100%; padding:8px 10px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit; background:var(--blanco);">
                            <option value="">Todas (Maresme)</option>
                            <option value="Vilassar de Mar" <?= $municipio === 'Vilassar de Mar' ? 'selected' : '' ?>>Vilassar de Mar</option>
                        </select>
                    </div>

                    <div>
                        <label for="precio_max" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Precio máximo (€ / mes)</label>
                        <input type="number" name="precio_max" id="precio_max" min="0" step="1"
                               value="<?= $precioMax !== null ? htmlspecialchars((string)$precioMax) : '' ?>"
                               placeholder="Ej. 50"
                               style="width:100%; padding:8px 10px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                    </div>

                    <label style="display:flex; align-items:center; gap:8px; font-size:13px; color:var(--texto-oscuro); cursor:pointer;">
                        <input type="checkbox" name="es_inclusiva" value="1" <?= $inclusiva ? 'checked' : '' ?>>
                        Solo adaptadas NEE
                    </label>

                    <button type="submit" class="btn btn-primary btn-full">Aplicar filtros</button>
                    <a href="catalogo.php" style="text-align:center; font-size:13px; color:var(--texto-gris);">Limpiar filtros</a>
                </form>
            </aside>

            <div>
                <?php if (empty($actividades)): ?>
                    <div style="background: var(--blanco); border: 1px solid var(--borde-suave); border-radius: 16px; padding: 40px; text-align: center;">
                        <p style="color: var(--texto-gris); margin-bottom: 12px;">No se encontraron actividades con esos filtros.</p>
                        <a href="catalogo.php" class="btn btn-outline">Ver todas las actividades</a>
                    </div>
                <?php else: ?>
                    <div class="catalogo-grid">
                        <?php foreach ($actividades as $act): ?>
                            <?php
                            $idAct = (int)$act['id_actividad'];
                            $idCatItem = (int)$act['id_categoria'];
                            $imgUrl = $imagenesCategoria[$idCatItem] ?? $imagenDefecto;
                            $estaGuardada = in_array($idAct, $seleccionActual, true);
                            ?>
                            <article class="activity-card">
                                <a href="detalle.php?id=<?= $idAct ?>" class="card-img-link" aria-label="Ver detalle de <?= htmlspecialchars($act['titulo']) ?>">
                                    <img src="<?= htmlspecialchars($imgUrl) ?>"
                                         alt="<?= htmlspecialchars($act['titulo']) ?>">
                                </a>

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
                                    <p class="activity-price">
                                        <?= number_format((float)$act['precio'], 0) ?> € <span>/ mes</span>
                                    </p>

                                    <div style="display: flex; flex-direction: column; gap: 8px;">
                                        <a href="detalle.php?id=<?= $idAct ?>" class="btn btn-primary btn-full">
                                            Ver detalle
                                        </a>

                                        <?php if (!$esAdmin): ?>
                                            <form action="toggle_seleccion.php" method="POST" style="margin: 0;">
                                                <input type="hidden" name="id_actividad" value="<?= $idAct ?>">
                                                <input type="hidden" name="redirect" value="catalogo.php">
                                                <button type="submit" class="btn btn-outline btn-full">
                                                    <?= $estaGuardada ? '♥ Guardada en selección' : '♡ Guardar en selección' ?>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


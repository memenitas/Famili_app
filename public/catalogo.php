<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$categorias = $pdo->query("SELECT id_categoria, nombre FROM categorias ORDER BY nombre ASC")->fetchAll();

// Recoger filtros GET
$edad       = isset($_GET['edad']) && $_GET['edad'] !== '' ? (int)$_GET['edad'] : null;
$idCat      = isset($_GET['id_categoria']) && $_GET['id_categoria'] !== '' ? (int)$_GET['id_categoria'] : null;
$municipio  = isset($_GET['municipio']) ? trim($_GET['municipio']) : '';
$precioMax  = isset($_GET['precio_max']) && $_GET['precio_max'] !== '' ? (float)$_GET['precio_max'] : null;
$inclusiva  = isset($_GET['es_inclusiva']) && $_GET['es_inclusiva'] === '1';

$where  = [];
$params = [];

if ($edad !== null) {
    $where[] = ':edad BETWEEN a.edad_min AND a.edad_max';
    $params[':edad'] = $edad;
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

// Imágenes por categoría (Deportes ahora con foto de voleibol)
$imagenesCategoria = [
    1 => 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?auto=format&fit=crop&w=800&q=80', // Deportes (Voleibol)
    2 => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=800&q=80', // Artes plásticas y Talleres
    3 => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=800&q=80', // Música y Danza
    4 => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&w=800&q=80', // Tecnología y Robótica
    5 => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=80', // Idiomas
    6 => 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=800&q=80', // Refuerzo Escolar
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

        <div style="display: grid; grid-template-columns: 260px 1fr; gap: 28px; align-items: start;">
            <!-- Columna izquierda: Filtros -->
            <aside style="background: var(--blanco); border: 1px solid var(--borde-suave); border-radius: 16px; padding: 20px;">
                <h2 style="font-size: 16px; color: var(--texto-oscuro); margin-bottom: 16px;">Filtros</h2>

                <form action="catalogo.php" method="GET" style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label for="edad" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Edad (años)</label>
                        <input type="number" name="edad" id="edad" min="0" max="18"
                               value="<?= $edad !== null ? $edad : '' ?>"
                               placeholder="Ej. 7"
                               style="width:100%; padding:8px 10px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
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
                    <a href="catalogo.php" style="text-align:center; font-size:13px; color:var(--texto-gris); text-decoration:none;">Limpiar filtros</a>
                </form>
            </aside>

            <!-- Columna derecha: Listado de actividades -->
            <div>
                <?php if (empty($actividades)): ?>
                    <div style="background: var(--blanco); border: 1px solid var(--borde-suave); border-radius: 16px; padding: 40px; text-align: center;">
                        <p style="color: var(--texto-gris); margin-bottom: 12px;">No se encontraron actividades con esos filtros.</p>
                        <a href="catalogo.php" class="btn btn-outline">Ver todas las actividades</a>
                    </div>
                <?php else: ?>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px;">
                        <?php foreach ($actividades as $act): ?>
                            <?php
                            $idAct = (int)$act['id_actividad'];
                            $idCatItem = (int)$act['id_categoria'];
                            $imgUrl = $imagenesCategoria[$idCatItem] ?? $imagenDefecto;
                            $estaGuardada = in_array($idAct, $seleccionActual, true);
                            ?>
                            <article style="background: var(--blanco); border: 1px solid var(--borde-suave); border-radius: 16px; overflow: hidden; display: flex; flex-direction: column;">
                                <div style="width: 100%; height: 180px; overflow: hidden; background: var(--bg-beige);">
                                    <img src="<?= htmlspecialchars($imgUrl) ?>"
                                         alt="<?= htmlspecialchars($act['categoria_nombre']) ?>"
                                         style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                </div>

                                <div style="padding: 18px; display: flex; flex-direction: column; flex: 1;">
                                    <div class="badges" style="margin-bottom: 10px;">
                                        <span class="badge"><?= (int)$act['edad_min'] ?> a <?= (int)$act['edad_max'] ?> años</span>
                                        <?php if (!empty($act['es_inclusiva'])): ?>
                                            <span class="badge badge-inclusiva">Adaptada NEE</span>
                                        <?php endif; ?>
                                    </div>

                                    <span style="font-size: 12px; color: var(--texto-gris); margin-bottom: 4px;"><?= htmlspecialchars($act['categoria_nombre']) ?></span>
                                    <h3 style="font-size: 18px; color: var(--terracota); margin-bottom: 6px;"><?= htmlspecialchars($act['titulo']) ?></h3>
                                    <p style="font-size: 13px; color: var(--texto-gris); margin-bottom: 12px;">
                                        <?= htmlspecialchars($act['municipio']) ?> · <?= htmlspecialchars($act['horario'] ?? 'Horario a consultar') ?>
                                    </p>
                                    <p style="font-size: 18px; font-weight: 700; color: var(--terracota); margin-top: auto; margin-bottom: 14px;">
                                        <?= number_format((float)$act['precio'], 0) ?> € <span style="font-size: 13px; font-weight: 400; color: var(--texto-gris);">/ mes</span>
                                    </p>

                                    <div style="display: flex; flex-direction: column; gap: 8px;">
                                        <a href="detalle.php?id=<?= $idAct ?>" class="btn btn-primary btn-full" style="text-align: center;">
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

<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$seleccionActual =$_SESSION['seleccion'] ?? [];

// Recoger filtros enviados por GET
$edad       = isset($_GET['edad']) && $_GET['edad'] !== '' ? (int)$_GET['edad'] : null;
$municipio  = isset($_GET['municipio']) ? trim($_GET['municipio']) : '';
$categoria  = isset($_GET['categoria']) && $_GET['categoria'] !== '' ? (int)$_GET['categoria'] : null;
$precioMax  = isset($_GET['precio_max']) && $_GET['precio_max'] !== '' ? (float)$_GET['precio_max'] : null;
$inclusiva  = isset($_GET['inclusiva']) &&$_GET['inclusiva'] === '1' ? 1 : 0;

// Construir consulta dinámica segura con PDO
$sql = "SELECT a.*, c.nombre AS categoria_nombre
        FROM actividades a
        INNER JOIN categorias c ON a.id_categoria = c.id_categoria
        WHERE 1=1";
$params = [];

if ($edad !== null) {$sql .= " AND a.edad_min <= :edad AND a.edad_max >= :edad2";
    $params[':edad']  =$edad;
    $params[':edad2'] =$edad;
}

if ($municipio !== '') {$sql .= " AND a.municipio = :municipio";
    $params[':municipio'] =$municipio;
}

if ($categoria !== null) {$sql .= " AND a.id_categoria = :categoria";
    $params[':categoria'] =$categoria;
}

if ($precioMax !== null) {$sql .= " AND a.precio <= :precio_max";
    $params[':precio_max'] =$precioMax;
}

if ($inclusiva === 1) {$sql .= " AND a.es_inclusiva = 1";
}

$sql .= " ORDER BY a.creado_en DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$actividades =$stmt->fetchAll();

// Obtener categorías para el panel lateral
$categorias =$pdo->query("SELECT id_categoria, nombre FROM categorias ORDER BY id_categoria ASC")->fetchAll();

$pageTitle = 'Famili App · Catálogo de actividades';
require_once __DIR__ . '/../includes/header.php';
?>

<main class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Catálogo de actividades</h2>
                <p><?= count($actividades) ?> actividad(es) encontrada(s)</p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 260px 1fr; gap: 28px; align-items: start;">
            <!-- Panel lateral de filtros -->
            <aside style="background: var(--blanco); border: 1px solid var(--borde-suave); border-radius: 16px; padding: 20px;">
                <h3 style="font-size: 16px; margin-bottom: 16px; color: var(--texto-oscuro);">Filtros</h3>

                <form action="catalogo.php" method="GET" style="display: flex; flex-direction: column; gap: 16px;">
                    <div>
                        <label for="edad" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:6px;">Edad (años)</label>
                        <input type="number" name="edad" id="edad" min="0" max="18" placeholder="Ej. 7"
                               value="<?= $edad !== null ? $edad : '' ?>"
                               style="width:100%; padding:8px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                    </div>

                    <div>
                        <label for="categoria" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:6px;">Categoría</label>
                        <select name="categoria" id="categoria" style="width:100%; padding:8px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit; background:var(--blanco);">
                            <option value="">Todas las categorías</option>
                            <?php foreach ($categorias as$cat): ?>
                                <option value="<?= $cat['id_categoria'] ?>" <?= $categoria === (int)$cat['id_categoria'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="municipio" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:6px;">Localidad</label>
                        <select name="municipio" id="municipio" style="width:100%; padding:8px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit; background:var(--blanco);">
                            <option value="">Todas (Maresme)</option>
                            <option value="Vilassar de Mar" <?= $municipio === 'Vilassar de Mar' ? 'selected' : '' ?>>Vilassar de Mar</option>
                        </select>
                    </div>

                    <div>
                        <label for="precio_max" style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:6px;">Precio máximo (€ / mes)</label>
                        <input type="number" name="precio_max" id="precio_max" min="0" step="5" placeholder="Ej. 50"
                               value="<?= $precioMax !== null ? $precioMax : '' ?>"
                               style="width:100%; padding:8px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                    </div>

                    <label style="display:flex; align-items:center; gap:8px; font-size:13px; cursor:pointer;">
                        <input type="checkbox" name="inclusiva" value="1" <?= $inclusiva === 1 ? 'checked' : '' ?>>
                        Solo adaptadas NEE
                    </label>

                    <button type="submit" class="btn btn-primary btn-full">Aplicar filtros</button>
                    <a href="catalogo.php" style="text-align:center; font-size:12px; color:var(--texto-gris);">Limpiar filtros</a>
                </form>
            </aside>

            <!-- Listado de resultados -->
            <div>
                <?php if (empty($actividades)): ?>
                    <div style="background: var(--blanco); border: 1px solid var(--borde-suave); border-radius: 16px; padding: 32px; text-align: center;">
                        <p style="color: var(--texto-gris); margin-bottom: 16px;">No encontramos actividades con los filtros seleccionados.</p>
                        <a href="catalogo.php" class="btn btn-outline">Ver todas las actividades</a>
                    </div>
                <?php else: ?>
                    <div class="grid-activities">
                        <?php foreach ($actividades as$act): ?>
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

                                    <?php $estaGuardada = in_array((int)$act['id_actividad'],$seleccionActual, true); ?>
                                    <form action="toggle_seleccion.php" method="POST" style="margin-top: 6px;">
                                        <input type="hidden" name="id_actividad" value="<?= (int)$act['id_actividad'] ?>">
                                        <input type="hidden" name="redirect" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
                                        <button type="submit" class="btn btn-outline btn-full">
                                            <?= $estaGuardada ? '♥ Guardada en selección' : '♡ Guardar en selección' ?>
                                        </button>
                                    </form>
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
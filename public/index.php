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
        1 => 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?auto=format&fit=crop&w=800&q=80', // Deportes (Voleibol)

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

<style>
    .hero-v3 {
        padding: 48px 0 40px;
        text-align: center;
    }
    .search-bar-v3 {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: flex-end;
        justify-content: center;
        background: var(--blanco);
        border: 1px solid var(--borde-suave);
        border-radius: 16px;
        padding: 16px 20px;
        max-width: 820px;
        margin: 24px auto 0;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
    }
    .search-field-v3 {
        display: flex;
        flex-direction: column;
        text-align: left;
        flex: 1;
        min-width: 170px;
    }
    .search-field-v3 label {
        font-size: 12px;
        font-weight: 600;
        color: var(--texto-gris);
        margin-bottom: 4px;
    }
    .search-field-v3 select {
        padding: 9px 12px;
        border: 1px solid var(--borde-suave);
        border-radius: 8px;
        font-family: inherit;
        background: var(--blanco);
    }
    .cards-grid-v3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }
    @media (max-width: 960px) {
        .cards-grid-v3 {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 640px) {
        .cards-grid-v3 {
            grid-template-columns: 1fr;
        }
    }
    .card-v3 {
        background: var(--blanco);
        border: 1px solid var(--borde-suave);
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .card-img-v3 {
        width: 100%;
        height: 180px;
        overflow: hidden;
        background: var(--bg-beige);
    }
    .card-img-v3 img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .card-body-v3 {
        padding: 18px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
</style>

<main>
    <section class="hero-v3">
        <div class="container">
            <span class="hero-tag" style="display: inline-block; font-size: 13px; color: var(--texto-gris); margin-bottom: 8px;">Un mundo por descubrir, cerca de casa</span>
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
                    <label for="edad">Edad</label>
                    <select name="edad" id="edad">
                        <option value="">Todas las edades</option>
                        <option value="3">3 años</option>
                        <option value="4">4 años</option>
                        <option value="5">5 años</option>
                        <option value="6">6 años</option>
                        <option value="7">7 años</option>
                        <option value="8">8 años</option>
                        <option value="9">9 años</option>
                        <option value="10">10 años</option>
                        <option value="11">11 años</option>
                        <option value="12">12 años</option>
                        <option value="13">13 años</option>
                        <option value="14">14 años</option>
                        <option value="15">15 años</option>
                        <option value="16">16 años</option>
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
            <div class="section-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h2 style="font-size: 22px; color: var(--terracota); margin-bottom: 4px;">Actividades destacadas en Vilassar de Mar</h2>
                    <p style="font-size: 14px; color: var(--texto-gris);">Propuestas verificadas cerca tuyo</p>
                </div>
                <a href="catalogo.php" style="font-size: 14px; font-weight: 600; color: var(--terracota); text-decoration: none;">Ver todo el catálogo →</a>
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
                        <div class="card-img-v3">
                            <img src="<?= htmlspecialchars($imgUrl) ?>"
                                 alt="<?= htmlspecialchars($act['categoria_nombre']) ?>">
                        </div>

                        <div class="card-body-v3">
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

                            <div style="display: flex; gap: 8px; align-items: center;">
                                <a href="detalle.php?id=<?= $idAct ?>" class="btn btn-primary" style="flex: 1; text-align: center;">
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

<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Control de acceso: solo rol Administrador (id_rol === 1)
if (!isset($_SESSION['id_usuario']) || (int)($_SESSION['id_rol'] ?? 0) !== 1) {
    header('Location: login.php');
    exit;
}

$mensajeExito = '';
$mensajeError = '';
$editando = null;

// 2. Eliminar actividad (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_actividad'])) {
    $idEliminar = isset($_POST['id_actividad']) ? (int)$_POST['id_actividad'] : 0;
    if ($idEliminar > 0) {
        $stmtDel = $pdo->prepare("DELETE FROM actividades WHERE id_actividad = :id");
        $stmtDel->execute([':id' => $idEliminar]);
        $mensajeExito = 'Actividad eliminada correctamente del catálogo.';
    }
}

// 3. Crear o Actualizar actividad (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['crear_actividad']) || isset($_POST['actualizar_actividad']))) {
    $idEditar    = isset($_POST['id_actividad']) ? (int)$_POST['id_actividad'] : 0;
    $titulo      = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $edadMin     = (int)($_POST['edad_min'] ?? 0);
    $edadMax     = (int)($_POST['edad_max'] ?? 18);
    $horario     = trim($_POST['horario'] ?? '');
    $municipio   = trim($_POST['municipio'] ?? 'Vilassar de Mar');
    $codigoPost  = trim($_POST['codigo_postal'] ?? '');
    $direccion   = trim($_POST['direccion'] ?? '');
    $precio      = (float)($_POST['precio'] ?? 0);
    $esInclusiva = isset($_POST['es_inclusiva']) ? 1 : 0;
    $organizador = trim($_POST['nombre_organizador'] ?? '');
    $emailOrg    = trim($_POST['email_organizador'] ?? '');
    $idCategoria = (int)($_POST['id_categoria'] ?? 0);

    if ($titulo === '' || $descripcion === '' || $organizador === '' || $emailOrg === '' || $idCategoria <= 0) {
        $mensajeError = 'Por favor, completá todos los campos obligatorios (*).';
    } elseif (!filter_var($emailOrg, FILTER_VALIDATE_EMAIL)) {
        $mensajeError = 'El correo electrónico de la entidad organizadora no es válido.';
    } elseif ($edadMin > $edadMax) {
        $mensajeError = 'La edad mínima no puede ser mayor que la edad máxima.';
    } elseif (isset($_POST['actualizar_actividad']) && $idEditar > 0) {
        $sqlUpdate = "UPDATE actividades SET
                        titulo = :titulo,
                        descripcion = :descripcion,
                        edad_min = :edad_min,
                        edad_max = :edad_max,
                        horario = :horario,
                        municipio = :municipio,
                        codigo_postal = :codigo_postal,
                        direccion = :direccion,
                        precio = :precio,
                        es_inclusiva = :es_inclusiva,
                        nombre_organizador = :nombre_organizador,
                        email_organizador = :email_organizador,
                        id_categoria = :id_categoria
                      WHERE id_actividad = :id_actividad";
        $stmtUpd = $pdo->prepare($sqlUpdate);
        $stmtUpd->execute([
            ':titulo'             => $titulo,
            ':descripcion'        => $descripcion,
            ':edad_min'           => $edadMin,
            ':edad_max'           => $edadMax,
            ':horario'            => $horario !== '' ? $horario : null,
            ':municipio'          => $municipio !== '' ? $municipio : 'Vilassar de Mar',
            ':codigo_postal'      => $codigoPost !== '' ? $codigoPost : null,
            ':direccion'          => $direccion !== '' ? $direccion : null,
            ':precio'             => $precio,
            ':es_inclusiva'       => $esInclusiva,
            ':nombre_organizador' => $organizador,
            ':email_organizador'  => $emailOrg,
            ':id_categoria'       => $idCategoria,
            ':id_actividad'       => $idEditar
        ]);
        $mensajeExito = 'Actividad actualizada correctamente.';
    } else {
        $sqlInsert = "INSERT INTO actividades (
                        titulo, descripcion, edad_min, edad_max, horario,
                        municipio, codigo_postal, direccion, precio, es_inclusiva,
                        nombre_organizador, email_organizador, id_categoria
                      ) VALUES (
                        :titulo, :descripcion, :edad_min, :edad_max, :horario,
                        :municipio, :codigo_postal, :direccion, :precio, :es_inclusiva,
                        :nombre_organizador, :email_organizador, :id_categoria
                      )";
        $stmtIns = $pdo->prepare($sqlInsert);
        $stmtIns->execute([
            ':titulo'             => $titulo,
            ':descripcion'        => $descripcion,
            ':edad_min'           => $edadMin,
            ':edad_max'           => $edadMax,
            ':horario'            => $horario !== '' ? $horario : null,
            ':municipio'          => $municipio !== '' ? $municipio : 'Vilassar de Mar',
            ':codigo_postal'      => $codigoPost !== '' ? $codigoPost : null,
            ':direccion'          => $direccion !== '' ? $direccion : null,
            ':precio'             => $precio,
            ':es_inclusiva'       => $esInclusiva,
            ':nombre_organizador' => $organizador,
            ':email_organizador'  => $emailOrg,
            ':id_categoria'       => $idCategoria
        ]);
        $mensajeExito = 'Nueva actividad publicada correctamente en el catálogo.';
    }
}

// 4. Si se pulsó "Editar", cargar los datos de esa actividad en el formulario
if (isset($_GET['editar'])) {
    $idEditGet = (int)$_GET['editar'];
    if ($idEditGet > 0) {
        $stmtEdit = $pdo->prepare("SELECT * FROM actividades WHERE id_actividad = :id");
        $stmtEdit->execute([':id' => $idEditGet]);
        $editando = $stmtEdit->fetch() ?: null;
    }
}

// 5. Consultas de lectura para el panel
$categorias = $pdo->query("SELECT id_categoria, nombre FROM categorias ORDER BY id_categoria ASC")->fetchAll();

$actividades = $pdo->query("SELECT a.*, c.nombre AS categoria_nombre
                            FROM actividades a
                            INNER JOIN categorias c ON a.id_categoria = c.id_categoria
                            ORDER BY a.creado_en DESC")->fetchAll();

$mensajes = $pdo->query("SELECT m.*, a.titulo AS actividad_titulo
                         FROM mensajes_contacto m
                         INNER JOIN actividades a ON m.id_actividad = a.id_actividad
                         ORDER BY m.enviado_en DESC")->fetchAll();

$pageTitle = 'Famili App · Panel de Administración';
require_once __DIR__ . '/../includes/header.php';
?>

<main class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Panel de Administración</h2>
                <p>Gestión de catálogo de actividades y consultas recibidas de familias</p>
            </div>
            <span class="badge badge-inclusiva">Rol: Administrador</span>
        </div>

        <?php if ($mensajeExito !== ''): ?>
            <div role="status" class="alert-success">
                <?= htmlspecialchars($mensajeExito) ?>
            </div>
        <?php endif; ?>

        <?php if ($mensajeError !== ''): ?>
            <div role="alert" class="alert-error">
                <?= htmlspecialchars($mensajeError) ?>
            </div>
        <?php endif; ?>

        <!-- BLOQUE 1: Formulario para publicar o editar actividad -->
        <section style="background: var(--blanco); border: 1px solid var(--borde-suave); border-radius: 16px; padding: 24px; margin-bottom: 36px;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 16px;">
                <h3 style="font-size: 18px; color: var(--terracota);">
                    <?= $editando ? '✎ Editar actividad #' . (int)$editando['id_actividad'] : '+ Publicar nueva actividad' ?>
                </h3>
                <?php if ($editando): ?>
                    <a href="admin.php" class="btn btn-outline" style="padding: 6px 14px; font-size: 12px;">Cancelar edición</a>
                <?php endif; ?>
            </div>

            <form action="admin.php" method="POST" novalidate style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                <?php if ($editando): ?>
                    <input type="hidden" name="id_actividad" value="<?= (int)$editando['id_actividad'] ?>">
                <?php endif; ?>

                <div>
                    <label style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Título de la actividad *</label>
                    <input type="text" name="titulo" required placeholder="Ej. Natación Infantil Iniciación"
                           value="<?= htmlspecialchars($editando['titulo'] ?? '') ?>"
                           style="width:100%; padding:9px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <div>
                    <label style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Categoría *</label>
                    <select name="id_categoria" required
                            style="width:100%; padding:9px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit; background:var(--blanco);">
                        <option value="">Seleccioná una categoría</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= (int)$cat['id_categoria'] ?>" <?= ($editando && (int)$editando['id_categoria'] === (int)$cat['id_categoria']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Edad mínima *</label>
                    <input type="number" name="edad_min" min="0" max="18" required
                           value="<?= htmlspecialchars((string)($editando['edad_min'] ?? 5)) ?>"
                           style="width:100%; padding:9px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <div>
                    <label style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Edad máxima *</label>
                    <input type="number" name="edad_max" min="0" max="18" required
                           value="<?= htmlspecialchars((string)($editando['edad_max'] ?? 12)) ?>"
                           style="width:100%; padding:9px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <div>
                    <label style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Precio (€ / mes) *</label>
                    <input type="number" name="precio" min="0" step="0.50" required
                           value="<?= htmlspecialchars((string)($editando['precio'] ?? 40)) ?>"
                           style="width:100%; padding:9px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <div>
                    <label style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Horario</label>
                    <input type="text" name="horario" placeholder="Ej. Martes y Jueves de 17:30 a 18:30"
                           value="<?= htmlspecialchars($editando['horario'] ?? '') ?>"
                           style="width:100%; padding:9px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <div>
                    <label style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Municipio *</label>
                    <input type="text" name="municipio" required
                           value="<?= htmlspecialchars($editando['municipio'] ?? 'Vilassar de Mar') ?>"
                           style="width:100%; padding:9px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <div>
                    <label style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Dirección</label>
                    <input type="text" name="direccion" placeholder="Ej. Carrer de Sant Joan, 20"
                           value="<?= htmlspecialchars($editando['direccion'] ?? '') ?>"
                           style="width:100%; padding:9px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <div>
                    <label style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Entidad organizadora *</label>
                    <input type="text" name="nombre_organizador" required placeholder="Ej. Club Esportiu Vilassar"
                           value="<?= htmlspecialchars($editando['nombre_organizador'] ?? '') ?>"
                           style="width:100%; padding:9px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <div>
                    <label style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Email de contacto *</label>
                    <input type="email" name="email_organizador" required placeholder="info@entidad.cat"
                           value="<?= htmlspecialchars($editando['email_organizador'] ?? '') ?>"
                           style="width:100%; padding:9px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;">
                </div>

                <div style="grid-column: 1 / -1;">
                    <label style="display:block; font-size:12px; font-weight:600; color:var(--texto-gris); margin-bottom:4px;">Descripción detallada *</label>
                    <textarea name="descripcion" rows="2" required placeholder="Objetivos, metodología y materiales incluidos..."
                              style="width:100%; padding:9px 12px; border:1px solid var(--borde-suave); border-radius:8px; font-family:inherit;"><?= htmlspecialchars($editando['descripcion'] ?? '') ?></textarea>
                </div>

                <div style="grid-column: 1 / -1; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                    <label style="display:flex; align-items:center; gap:8px; font-size:14px; cursor:pointer;">
                        <input type="checkbox" name="es_inclusiva" value="1" <?= !empty($editando['es_inclusiva']) ? 'checked' : '' ?>>
                        Actividad adaptada a Necesidades Educativas Especiales (NEE)
                    </label>

                    <button type="submit" name="<?= $editando ? 'actualizar_actividad' : 'crear_actividad' ?>" class="btn btn-primary">
                        <?= $editando ? 'Guardar cambios' : 'Guardar actividad en catálogo' ?>
                    </button>
                </div>
            </form>
        </section>

        <!-- BLOQUE 2: Listado de actividades activas -->
        <section style="background: var(--blanco); border: 1px solid var(--borde-suave); border-radius: 16px; padding: 24px; margin-bottom: 36px;">
            <h3 style="font-size: 18px; color: var(--terracota); margin-bottom: 16px;">
                Actividades publicadas (<?= count($actividades) ?>)
            </h3>

            <div class="table-responsive">
                <table style="width: 100%; border-collapse: collapse; font-size: 14px; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--borde-suave); color: var(--texto-gris);">
                            <th style="padding: 10px;">ID</th>
                            <th style="padding: 10px;">Actividad</th>
                            <th style="padding: 10px;">Categoría</th>
                            <th style="padding: 10px;">Edades</th>
                            <th style="padding: 10px;">Precio</th>
                            <th style="padding: 10px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($actividades as $act): ?>
                            <tr style="border-bottom: 1px solid var(--borde-suave);">
                                <td style="padding: 10px;">#<?= (int)$act['id_actividad'] ?></td>
                                <td style="padding: 10px;">
                                    <strong><?= htmlspecialchars($act['titulo']) ?></strong><br>
                                    <span style="font-size: 12px; color: var(--texto-gris);"><?= htmlspecialchars($act['nombre_organizador']) ?></span>
                                </td>
                                <td style="padding: 10px;"><?= htmlspecialchars($act['categoria_nombre']) ?></td>
                                <td style="padding: 10px; white-space: nowrap;"><?= (int)$act['edad_min'] ?>–<?= (int)$act['edad_max'] ?> años</td>
                                <td style="padding: 10px; white-space: nowrap;"><?= number_format((float)$act['precio'], 0) ?> €</td>
                                <td style="padding: 10px;">
                                    <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                        <a href="detalle.php?id=<?= (int)$act['id_actividad'] ?>" class="btn btn-outline" style="padding: 6px 12px; font-size: 12px;">Ver</a>
                                        <a href="admin.php?editar=<?= (int)$act['id_actividad'] ?>" class="btn btn-outline" style="padding: 6px 12px; font-size: 12px;">Editar</a>
                                        <form action="admin.php" method="POST" onsubmit="return confirm('¿Seguro que querés eliminar esta actividad?');">
                                            <input type="hidden" name="id_actividad" value="<?= (int)$act['id_actividad'] ?>">
                                            <button type="submit" name="eliminar_actividad" class="btn btn-outline" style="padding: 6px 12px; font-size: 12px; color: #9B1C1C;">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- BLOQUE 3: Consultas recibidas de familias -->
        <section style="background: var(--blanco); border: 1px solid var(--borde-suave); border-radius: 16px; padding: 24px;">
            <h3 style="font-size: 18px; color: var(--terracota); margin-bottom: 16px;">
                Consultas recibidas de familias (<?= count($mensajes) ?>)
            </h3>

            <?php if (empty($mensajes)): ?>
                <p style="font-size: 14px; color: var(--texto-gris);">Aún no hay mensajes de contacto registrados.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table style="width: 100%; border-collapse: collapse; font-size: 14px; text-align: left;">
                        <thead>
                            <tr style="border-bottom: 2px solid var(--borde-suave); color: var(--texto-gris);">
                                <th style="padding: 10px;">Fecha</th>
                                <th style="padding: 10px;">Actividad consultada</th>
                                <th style="padding: 10px;">Remitente</th>
                                <th style="padding: 10px;">Mensaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mensajes as $msg): ?>
                                <tr style="border-bottom: 1px solid var(--borde-suave);">
                                    <td style="padding: 10px; white-space: nowrap; font-size: 12px; color: var(--texto-gris);">
                                        <?= htmlspecialchars($msg['enviado_en']) ?>
                                    </td>
                                    <td style="padding: 10px;">
                                        <strong><?= htmlspecialchars($msg['actividad_titulo']) ?></strong>
                                    </td>
                                    <td style="padding: 10px;">
                                        <?= htmlspecialchars($msg['nombre_remitente']) ?><br>
                                        <span style="font-size: 12px; color: var(--texto-gris);">
                                            <?= htmlspecialchars($msg['email_remitente']) ?>
                                            <?= !empty($msg['telefono_remitente']) ? ' · ' . htmlspecialchars($msg['telefono_remitente']) : '' ?>
                                        </span>
                                    </td>
                                    <td style="padding: 10px; max-width: 360px;">
                                        <?= nl2br(htmlspecialchars($msg['mensaje'])) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

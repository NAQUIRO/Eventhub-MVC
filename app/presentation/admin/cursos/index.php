<?php
// Protección de rutas - Requerir autenticación y rol de administrador
require_once __DIR__ . '/../../../middleware/AdminMiddleware.php';
require_once __DIR__ . '/../../../business/CursoService.php';
require_once __DIR__ . '/../../../business/EventoService.php';
require_once __DIR__ . '/../../../utils/MessageHandler.php';

// Verificar que el usuario sea administrador
AdminMiddleware::requerirAdmin();

$cursoService = new CursoService();
$eventoService = new EventoService();
$mensajeFlash = MessageHandler::getFlash();

// Obtener filtro de evento si existe
$evento_id = isset($_GET['evento_id']) ? (int) $_GET['evento_id'] : null;

// LÓGICA: ELIMINAR
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $resultado = $cursoService->eliminarCurso($_GET['id']);
    if ($resultado['success']) {
        MessageHandler::setSuccess($resultado['msg']);
    } else {
        MessageHandler::setError(implode(' ', $resultado['errores']));
    }
    $redirect = $evento_id ? "&evento_id=$evento_id" : "";
    header("Location: index.php?view=admin/cursos/index$redirect");
    exit;
}

// LÓGICA: LISTAR
if ($evento_id) {
    $cursos = $cursoService->obtenerCursosPorEvento($evento_id);
    $evento = $eventoService->obtenerEvento($evento_id);
} else {
    $cursos = $cursoService->listarCursos();
    $evento = null;
}

$eventos = $eventoService->listarEventos();

// Calcular base_url para rutas de recursos
$path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$base_url = $path . '/public/';

$page = 'admin_cursos';
$title = 'Gestión de Cursos - EventHub';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>

    <link rel="stylesheet" href="public/css/admin-layout.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* Table Card */
        .table-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            overflow: hidden;
            margin-top: 1.5rem;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: var(--primary-color);
            color: var(--white);
        }

        thead th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tbody tr {
            border-bottom: 1px solid var(--border-color);
            transition: background 0.2s ease;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        tbody td {
            padding: 1rem;
            vertical-align: middle;
        }

        .curso-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid var(--border-color);
        }

        .curso-title {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.25rem;
        }

        .curso-evento {
            font-size: 0.875rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .curso-date {
            font-size: 0.875rem;
        }

        .badge {
            padding: 0.375rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .cupos-info {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .cupos-available {
            font-weight: 700;
            color: #10b981;
        }

        .cupos-full {
            font-weight: 700;
            color: #ef4444;
        }

        .price {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.1rem;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-sm {
            padding: 0.5rem 0.75rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.875rem;
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-info {
            background: #3b82f6;
        }

        .btn-info:hover {
            background: #2563eb;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: #ef4444;
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--border-color);
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            font-family: var(--font-heading);
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: #64748b;
            margin-bottom: 1.5rem;
        }

        /* Filter Section */
        .filter-section {
            background: var(--white);
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .filter-label {
            font-weight: 600;
            color: var(--primary-color);
        }

        .filter-select {
            padding: 0.5rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-family: var(--font-body);
            min-width: 250px;
        }

        .btn-filter {
            padding: 0.5rem 1rem;
            background: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
        }

        .btn-reset {
            padding: 0.5rem 1rem;
            background: transparent;
            color: #64748b;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
        }

        .btn-reset:hover {
            background: #f1f5f9;
            color: var(--primary-color);
        }
    </style>
</head>

<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <?php include __DIR__ . '/../components/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="page-title">
                    <h1><i class="fas fa-graduation-cap"></i> Gestión de Cursos</h1>
                    <p>Administra los cursos y talleres disponibles</p>
                </div>
                <div class="top-actions">
                    <a href="index.php?view=admin/cursos/crear<?php echo $evento_id ? "&evento_id=$evento_id" : ''; ?>"
                        class="btn-action">
                        <i class="fas fa-plus"></i>
                        Nuevo Curso
                    </a>
                </div>
            </div>

            <!-- Alert Messages -->
            <?php if ($mensajeFlash): ?>
                <div class="alert alert-<?php echo $mensajeFlash['tipo']; ?>">
                    <i
                        class="fas fa-<?php echo $mensajeFlash['tipo'] === 'error' ? 'exclamation-circle' : 'check-circle'; ?>"></i>
                    <span><?php echo htmlspecialchars($mensajeFlash['mensaje']); ?></span>
                </div>
            <?php endif; ?>

            <!-- Filter Section -->
            <div class="filter-section">
                <form action="index.php" method="GET"
                    style="display: flex; align-items: center; gap: 1rem; width: 100%;">
                    <input type="hidden" name="view" value="admin/cursos/index">
                    <span class="filter-label">Filtrar por Evento:</span>
                    <select name="evento_id" class="filter-select" onchange="this.form.submit()">
                        <option value="">Todos los eventos</option>
                        <?php foreach ($eventos as $ev): ?>
                            <option value="<?php echo $ev['id']; ?>" <?php echo ($evento_id == $ev['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($ev['titulo']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($evento_id): ?>
                        <a href="index.php?view=admin/cursos/index" class="btn-reset">
                            <i class="fas fa-times"></i> Limpiar filtro
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Table Card -->
            <div class="table-card">
                <?php if (empty($cursos)): ?>
                    <div class="empty-state">
                        <i class="fas fa-graduation-cap"></i>
                        <h3>No hay cursos registrados</h3>
                        <?php if ($evento_id): ?>
                            <p>No se encontraron cursos para el evento seleccionado.</p>
                        <?php else: ?>
                            <p>Comienza creando tu primer curso para el sistema.</p>
                        <?php endif; ?>
                        <a href="index.php?view=admin/cursos/crear<?php echo $evento_id ? "&evento_id=$evento_id" : ''; ?>"
                            class="btn-action">
                            <i class="fas fa-plus"></i>
                            Crear Primer Curso
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Imagen</th>
                                    <th>Curso</th>
                                    <th>Fecha</th>
                                    <th>Cupos</th>
                                    <th>Precio</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cursos as $curso): ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($curso['imagen'])): ?>
                                                <img src="<?php echo $base_url . htmlspecialchars($curso['imagen']); ?>"
                                                    alt="<?= htmlspecialchars($curso['nombre']) ?>" class="curso-image"
                                                    onerror="this.src='<?php echo $base_url; ?>img/cursos/default.jpg'">
                                            <?php else: ?>
                                                <img src="<?php echo $base_url; ?>img/cursos/default.jpg" alt="Sin imagen"
                                                    class="curso-image">
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="curso-title"><?= htmlspecialchars($curso['nombre']) ?></div>
                                            <div class="curso-evento">
                                                <i class="fas fa-calendar-alt"></i>
                                                <?= htmlspecialchars($curso['evento_titulo'] ?? 'Evento General') ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="curso-date">
                                                <i class="far fa-clock"></i>
                                                <?= htmlspecialchars($curso['horario'] ?? 'Por definir') ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="cupos-info">
                                                <?php
                                                $cupos_disponibles = $curso['cupos_disponibles'] ?? $curso['cupos_totales'] ?? 0;
                                                $cupos_totales = $curso['cupos_totales'] ?? 0;
                                                $cupoClass = ($cupos_disponibles > 0) ? 'cupos-available' : 'cupos-full';
                                                ?>
                                                <span class="<?= $cupoClass ?>">
                                                    <?= $cupos_disponibles ?> / <?= $cupos_totales ?>
                                                </span>
                                                <small style="color: #64748b;">disponibles</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="price">$<?= number_format($curso['precio'], 2) ?></div>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="index.php?view=admin/cursos/crear&id=<?= $curso['id'] ?>"
                                                    class="btn-sm btn-info" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="index.php?view=admin/cursos/index&action=delete&id=<?= $curso['id'] ?><?php echo $evento_id ? "&evento_id=$evento_id" : ''; ?>"
                                                    class="btn-sm btn-danger" title="Eliminar"
                                                    onclick="return confirm('¿Estás seguro de eliminar este curso? Esta acción no se puede deshacer.');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>

</html>
<?php
// Protección de rutas - Requerir autenticación y rol de administrador
require_once __DIR__ . '/../../../middleware/AdminMiddleware.php';
require_once __DIR__ . '/../../../business/DashboardService.php';
require_once __DIR__ . '/../../../business/EventoService.php';
require_once __DIR__ . '/../../../data/InscripcionDAO.php';
require_once __DIR__ . '/../../../utils/MessageHandler.php';

// Verificar que el usuario sea administrador
AdminMiddleware::requerirAdmin();

$dashboardService = new DashboardService();
$eventoService = new EventoService();
$inscripcionDAO = new InscripcionDAO();
$mensajeFlash = MessageHandler::getFlash();

// Obtener filtros
$evento_id = isset($_GET['evento_id']) ? (int) $_GET['evento_id'] : null;
$curso_id = isset($_GET['curso_id']) ? (int) $_GET['curso_id'] : null;
$tipo_filtro = isset($_GET['tipo']) ? $_GET['tipo'] : 'todas';

// LÓGICA: LISTAR
if ($evento_id && !$curso_id) {
    // Filtrar por evento
    $inscripciones = $dashboardService->obtenerInscripcionesPorEvento($evento_id);
    $titulo_filtro = "Evento: " . ($eventoService->obtenerEvento($evento_id)['titulo'] ?? '');
} elseif ($curso_id) {
    // Filtrar por curso
    require_once __DIR__ . '/../../../business/CursoService.php';
    $cursoService = new CursoService();
    $curso = $cursoService->obtenerCurso($curso_id);
    $inscripciones = $dashboardService->obtenerInscripcionesPorCurso($curso_id);
    $titulo_filtro = "Curso: " . ($curso['nombre'] ?? '');
} else {
    // Todas las inscripciones
    $inscripciones = $inscripcionDAO->obtenerTodas();
    $titulo_filtro = "Todas las Inscripciones";
}

// Obtener listas para filtros
$eventos = $eventoService->listarEventos();

// Calcular estadísticas
$total = count($inscripciones);
$confirmadas = count(array_filter($inscripciones, function ($i) {
    return $i['estado'] == 'confirmada'; }));
$canceladas = count(array_filter($inscripciones, function ($i) {
    return $i['estado'] == 'cancelada'; }));
$conCurso = count(array_filter($inscripciones, function ($i) {
    return !empty($i['curso_id']); }));

$page = 'admin_inscripciones';
$title = 'Gestión de Inscripciones - EventHub';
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
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: white;
        }

        .stat-info h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.25rem;
        }

        .stat-info p {
            font-size: 0.875rem;
            color: #64748b;
            margin: 0;
        }

        /* Filter Section */
        .filter-section {
            background: var(--white);
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            margin-bottom: 1.5rem;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: flex-end;
        }

        .filter-group {
            flex: 1;
            min-width: 200px;
        }

        .filter-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--primary-color);
            font-size: 0.875rem;
        }

        .filter-select {
            width: 100%;
            padding: 0.6rem;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-family: var(--font-body);
        }

        .btn-filter {
            padding: 0.6rem 1.5rem;
            background: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-filter:hover {
            background: var(--secondary-color);
        }

        /* Table Card */
        .table-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            overflow: hidden;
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

        .user-name {
            font-weight: 600;
            color: var(--primary-color);
            display: block;
        }

        .user-email {
            font-size: 0.875rem;
            color: #64748b;
        }

        .badge {
            padding: 0.375rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-success {
            background: #10b981;
            color: white;
        }

        .badge-secondary {
            background: #64748b;
            color: white;
        }

        .badge-info {
            background: #3b82f6;
            color: white;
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
                    <h1><i class="fas fa-clipboard-list"></i> Gestión de Inscripciones</h1>
                    <p>
                        <?php if ($evento_id || $curso_id): ?>
                            <?php echo htmlspecialchars($titulo_filtro); ?>
                        <?php else: ?>
                            Administra las inscripciones a eventos y cursos
                        <?php endif; ?>
                    </p>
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

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total; ?></h3>
                        <p>Total Inscripciones</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $confirmadas; ?></h3>
                        <p>Confirmadas</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $canceladas; ?></h3>
                        <p>Canceladas</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $conCurso; ?></h3>
                        <p>Con Curso</p>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <form method="GET" action="" class="filter-form">
                    <input type="hidden" name="view" value="admin/inscripciones/index">

                    <div class="filter-group">
                        <label class="filter-label">Filtrar por Evento</label>
                        <select name="evento_id" class="filter-select">
                            <option value="">Todos los eventos</option>
                            <?php foreach ($eventos as $ev): ?>
                                <option value="<?php echo $ev['id']; ?>" <?php echo ($evento_id == $ev['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($ev['titulo']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Tipo de Vista</label>
                        <select name="tipo" class="filter-select">
                            <option value="todas" <?php echo ($tipo_filtro == 'todas') ? 'selected' : ''; ?>>Todas las
                                inscripciones</option>
                            <option value="solo_evento" <?php echo ($tipo_filtro == 'solo_evento') ? 'selected' : ''; ?>>
                                Solo inscripciones a eventos</option>
                            <option value="con_curso" <?php echo ($tipo_filtro == 'con_curso') ? 'selected' : ''; ?>>Solo
                                inscripciones con curso</option>
                        </select>
                    </div>

                    <div class="filter-group" style="flex: 0 0 auto;">
                        <button type="submit" class="btn-filter">
                            <i class="fas fa-filter"></i> Filtrar
                        </button>
                    </div>
                </form>
            </div>

            <!-- Table Card -->
            <div class="table-card">
                <?php if (empty($inscripciones)): ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h3>No hay inscripciones registradas</h3>
                        <p><?php echo ($evento_id || $curso_id) ? "No se encontraron resultados con los filtros aplicados." : "Aún no hay usuarios inscritos en el sistema."; ?>
                        </p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Usuario</th>
                                    <th>Evento</th>
                                    <th>Curso</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($inscripciones as $inscripcion): ?>
                                    <?php
                                    // Aplicar filtro de tipo si está seleccionado (mantenemos esta lógica en la vista por ahora)
                                    if ($tipo_filtro == 'solo_evento' && !empty($inscripcion['curso_id']))
                                        continue;
                                    if ($tipo_filtro == 'con_curso' && empty($inscripcion['curso_id']))
                                        continue;
                                    ?>
                                    <tr>
                                        <td>
                                            <div style="font-size: 0.875rem; color: #64748b;">
                                                <i class="far fa-clock"></i>
                                                <?php echo date('d/m/Y H:i', strtotime($inscripcion['fecha_inscripcion'])); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="user-name"><?php echo htmlspecialchars($inscripcion['usuario_nombre'] ?? 'N/A'); ?></span>
                                            <span
                                                class="user-email"><?php echo htmlspecialchars($inscripcion['usuario_email'] ?? 'N/A'); ?></span>
                                        </td>
                                        <td>
                                            <div style="font-weight: 500;">
                                                <?php echo htmlspecialchars($inscripcion['evento_titulo'] ?? 'N/A'); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if (!empty($inscripcion['curso_id'])): ?>
                                                <span class="badge badge-info">
                                                    <i class="fas fa-graduation-cap"></i>
                                                    <?php echo htmlspecialchars($inscripcion['curso_nombre'] ?? 'N/A'); ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #94a3b8; font-size: 0.875rem;">Solo evento</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span
                                                class="badge badge-<?php echo ($inscripcion['estado'] == 'confirmada') ? 'success' : 'secondary'; ?>">
                                                <?php echo ucfirst($inscripcion['estado']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <!-- Nota: Asumo que detalle.php existe o se implementará, mantengo el enlace original -->
                                            <a href="detalle.php?id=<?php echo $inscripcion['id']; ?>" class="btn-sm btn-info"
                                                title="Ver Detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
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
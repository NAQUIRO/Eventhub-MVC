<?php
// Protección de rutas - Requerir autenticación y rol de administrador
require_once __DIR__ . '/../../../middleware/AdminMiddleware.php';
require_once __DIR__ . '/../../../business/LogService.php';
require_once __DIR__ . '/../../../utils/MessageHandler.php';

// Verificar que el usuario sea administrador
AdminMiddleware::requerirAdmin();

$logService = new LogService();
$mensajeFlash = MessageHandler::getFlash();

// Obtener filtros
$filtro_usuario = isset($_GET['usuario_id']) ? (int) $_GET['usuario_id'] : null;
$filtro_entidad = isset($_GET['entidad']) ? $_GET['entidad'] : null;
$limite = isset($_GET['limite']) ? (int) $_GET['limite'] : 100;

// Obtener logs según filtros
if ($filtro_usuario) {
    $logs = $logService->obtenerLogsPorUsuario($filtro_usuario, $limite);
} elseif ($filtro_entidad) {
    $logs = $logService->obtenerLogsPorEntidad($filtro_entidad);
} else {
    $logs = $logService->obtenerLogs($limite);
}

$page = 'admin_log';
$title = 'Log de Acciones - EventHub';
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

        .btn-reset {
            padding: 0.6rem 1.5rem;
            background: transparent;
            color: #64748b;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-reset:hover {
            background: #f1f5f9;
            color: var(--primary-color);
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
            font-size: 0.9rem;
        }

        .user-name {
            font-weight: 600;
            color: var(--primary-color);
            display: block;
        }

        .user-email {
            font-size: 0.8rem;
            color: #64748b;
        }

        .badge {
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-primary {
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }

        .badge-info {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .log-details {
            color: #475569;
            font-style: italic;
        }

        .ip-address {
            font-family: monospace;
            color: #64748b;
            background: #f1f5f9;
            padding: 0.1rem 0.3rem;
            border-radius: 4px;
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

        .table-footer {
            padding: 1rem;
            background: #f8fafc;
            border-top: 1px solid var(--border-color);
            color: #64748b;
            font-size: 0.875rem;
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
                    <h1><i class="fas fa-history"></i> Log de Acciones</h1>
                    <p>Registro de auditoría y actividad del sistema</p>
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
                <form method="GET" action="" class="filter-form">
                    <input type="hidden" name="view" value="admin/log/index">

                    <div class="filter-group">
                        <label class="filter-label">Filtrar por Entidad</label>
                        <select name="entidad" class="filter-select">
                            <option value="">Todas las entidades</option>
                            <option value="evento" <?php echo ($filtro_entidad == 'evento') ? 'selected' : ''; ?>>Eventos
                            </option>
                            <option value="curso" <?php echo ($filtro_entidad == 'curso') ? 'selected' : ''; ?>>Cursos
                            </option>
                            <option value="inscripcion" <?php echo ($filtro_entidad == 'inscripcion') ? 'selected' : ''; ?>>Inscripciones</option>
                            <option value="usuario" <?php echo ($filtro_entidad == 'usuario') ? 'selected' : ''; ?>>
                                Usuarios</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Límite de Registros</label>
                        <select name="limite" class="filter-select">
                            <option value="50" <?php echo ($limite == 50) ? 'selected' : ''; ?>>50</option>
                            <option value="100" <?php echo ($limite == 100) ? 'selected' : ''; ?>>100</option>
                            <option value="200" <?php echo ($limite == 200) ? 'selected' : ''; ?>>200</option>
                            <option value="500" <?php echo ($limite == 500) ? 'selected' : ''; ?>>500</option>
                        </select>
                    </div>

                    <div class="filter-group" style="flex: 0 0 auto;">
                        <button type="submit" class="btn-filter">
                            <i class="fas fa-filter"></i> Filtrar
                        </button>
                    </div>

                    <div class="filter-group" style="flex: 0 0 auto;">
                        <a href="index.php?view=admin/log/index" class="btn-reset">
                            <i class="fas fa-redo"></i> Limpiar
                        </a>
                    </div>
                </form>
            </div>

            <!-- Table Card -->
            <div class="table-card">
                <?php if (empty($logs)): ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h3>No hay registros disponibles</h3>
                        <p>No se encontraron acciones registradas con los filtros actuales.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Fecha y Hora</th>
                                    <th>Usuario</th>
                                    <th>Acción</th>
                                    <th>Entidad</th>
                                    <th>ID</th>
                                    <th>Detalles</th>
                                    <th>IP</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($logs as $log): ?>
                                    <tr>
                                        <td>
                                            <div style="color: #64748b;">
                                                <i class="far fa-clock"></i>
                                                <?php echo date('d/m/Y H:i:s', strtotime($log['fecha'])); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="user-name"><?php echo htmlspecialchars($log['usuario_nombre'] ?? 'N/A'); ?></span>
                                            <span
                                                class="user-email"><?php echo htmlspecialchars($log['usuario_email'] ?? ''); ?></span>
                                        </td>
                                        <td>
                                            <span class="badge badge-primary">
                                                <?php echo htmlspecialchars(str_replace('_', ' ', ucfirst($log['accion']))); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-info">
                                                <?php echo ucfirst($log['entidad']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($log['entidad_id']): ?>
                                                <code
                                                    style="background: #f1f5f9; padding: 2px 4px; border-radius: 4px; color: #ef4444;">#<?php echo $log['entidad_id']; ?></code>
                                            <?php else: ?>
                                                <span style="color: #94a3b8;">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span
                                                class="log-details"><?php echo htmlspecialchars($log['detalles'] ?? '-'); ?></span>
                                        </td>
                                        <td>
                                            <span
                                                class="ip-address"><?php echo htmlspecialchars($log['ip_address'] ?? '-'); ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-footer">
                        Mostrando los últimos <?php echo count($logs); ?> registros
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>

</html>
<?php
// Protección de rutas - Requerir autenticación y rol de administrador
require_once __DIR__ . '/../../../middleware/AdminMiddleware.php';
require_once __DIR__ . '/../../../business/EventoService.php';
require_once __DIR__ . '/../../../utils/MessageHandler.php';

// Verificar que el usuario sea administrador
AdminMiddleware::requerirAdmin();

$service = new EventoService();

// LÓGICA: CAMBIAR ESTADO
if (isset($_GET['action']) && $_GET['action'] == 'cambiar_estado' && isset($_GET['id']) && isset($_GET['estado'])) {
    $resultado = $service->cambiarEstado($_GET['id'], $_GET['estado']);
    if ($resultado['success']) {
        MessageHandler::setSuccess($resultado['mensaje']);
    } else {
        MessageHandler::setError($resultado['mensaje']);
    }
    header("Location: index.php?view=admin/eventos/index");
    exit;
}

// LÓGICA: ELIMINAR
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $res = $service->eliminarEvento($_GET['id']);
    if ($res) {
        MessageHandler::setSuccess('Evento eliminado correctamente.');
    } else {
        MessageHandler::setError('Error al eliminar el evento.');
    }
    header("Location: index.php?view=admin/eventos/index");
    exit;
}

// LÓGICA: LISTAR
$eventos = $service->listarEventos();

// Obtener mensaje flash si existe
$mensajeFlash = MessageHandler::getFlash();

// Calcular base_url para rutas de recursos
$path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$base_url = $path . '/public/';

$page = 'admin_eventos';
$title = 'Gestión de Eventos - EventHub';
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

        .event-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid var(--border-color);
        }

        .event-title {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.25rem;
        }

        .event-location {
            font-size: 0.875rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .event-date {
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

        .badge-success {
            background: #10b981;
            color: white;
        }

        .badge-secondary {
            background: #64748b;
            color: white;
        }

        .badge-warning {
            background: var(--secondary-color);
            color: white;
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

        .btn-warning {
            background: #f59e0b;
        }

        .btn-warning:hover {
            background: #d97706;
            transform: translateY(-2px);
        }

        .btn-success {
            background: #10b981;
        }

        .btn-success:hover {
            background: #059669;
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
                    <h1><i class="fas fa-calendar-alt"></i> Gestión de Eventos</h1>
                    <p>Administra todos los eventos del sistema</p>
                </div>
                <div class="top-actions">
                    <a href="index.php?view=admin/eventos/crear" class="btn-action">
                        <i class="fas fa-plus"></i>
                        Nuevo Evento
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

            <!-- Table Card -->
            <div class="table-card">
                <?php if (empty($eventos)): ?>
                    <div class="empty-state">
                        <i class="fas fa-calendar-times"></i>
                        <h3>No hay eventos registrados</h3>
                        <p>Comienza creando tu primer evento para el sistema</p>
                        <a href="index.php?view=admin/eventos/crear" class="btn-action">
                            <i class="fas fa-plus"></i>
                            Crear Primer Evento
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Imagen</th>
                                    <th>Evento</th>
                                    <th>Fecha</th>
                                    <th>Estado</th>
                                    <th>Cupos</th>
                                    <th>Precio</th>
                                    <th>Destacado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($eventos as $ev): ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($ev['imagen'])): ?>
                                                <img src="<?php echo $base_url . htmlspecialchars($ev['imagen']); ?>"
                                                    alt="<?= htmlspecialchars($ev['titulo']) ?>" class="event-image"
                                                    onerror="this.src='<?php echo $base_url; ?>img/eventos/evento1.jpg'">
                                            <?php else: ?>
                                                <img src="<?php echo $base_url; ?>img/eventos/evento1.jpg" alt="Sin imagen"
                                                    class="event-image">
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="event-title"><?= htmlspecialchars($ev['titulo']) ?></div>
                                            <?php if (!empty($ev['lugar'])): ?>
                                                <div class="event-location">
                                                    <i class="fas fa-map-marker-alt"></i>
                                                    <?= htmlspecialchars($ev['lugar']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="event-date">
                                                <?= htmlspecialchars($ev['fecha_texto'] ?? 'N/A') ?>
                                            </div>
                                            <?php if (!empty($ev['fecha_inicio'])): ?>
                                                <small style="color: #64748b;">
                                                    <?= date('d/m/Y', strtotime($ev['fecha_inicio'])) ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $estado = $ev['estado'] ?? 'activo';
                                            $badgeClass = ($estado == 'activo') ? 'badge-success' : 'badge-secondary';
                                            ?>
                                            <span class="badge <?= $badgeClass ?>"><?= ucfirst($estado) ?></span>
                                        </td>
                                        <td>
                                            <div class="cupos-info">
                                                <?php
                                                $cupos_disponibles = $ev['cupos_disponibles'] ?? $ev['cupos'] ?? 0;
                                                $cupos = $ev['cupos'] ?? 0;
                                                $cupoClass = ($cupos_disponibles > 0) ? 'cupos-available' : 'cupos-full';
                                                ?>
                                                <span class="<?= $cupoClass ?>">
                                                    <?= $cupos_disponibles ?> / <?= $cupos ?>
                                                </span>
                                                <small style="color: #64748b;">disponibles</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="price">$<?= number_format($ev['precio'], 2) ?></div>
                                        </td>
                                        <td>
                                            <?php if ($ev['destacado'] ?? 0): ?>
                                                <span class="badge badge-warning">
                                                    <i class="fas fa-star"></i> Destacado
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #94a3b8;">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="index.php?view=admin/eventos/crear&id=<?= $ev['id'] ?>"
                                                    class="btn-sm btn-info" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <?php
                                                $nuevoEstado = ($estado == 'activo') ? 'inactivo' : 'activo';
                                                $iconoEstado = ($estado == 'activo') ? 'pause' : 'play';
                                                $colorEstado = ($estado == 'activo') ? 'warning' : 'success';
                                                ?>
                                                <a href="index.php?view=admin/eventos/index&action=cambiar_estado&id=<?= $ev['id'] ?>&estado=<?= $nuevoEstado ?>"
                                                    class="btn-sm btn-<?= $colorEstado ?>" title="Cambiar a <?= $nuevoEstado ?>"
                                                    onclick="return confirm('¿Cambiar estado a <?= $nuevoEstado ?>?');">
                                                    <i class="fas fa-<?= $iconoEstado ?>"></i>
                                                </a>
                                                <a href="index.php?view=admin/eventos/index&action=delete&id=<?= $ev['id'] ?>"
                                                    class="btn-sm btn-danger" title="Eliminar"
                                                    onclick="return confirm('¿Estás seguro de eliminar este evento? Esta acción no se puede deshacer.');">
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
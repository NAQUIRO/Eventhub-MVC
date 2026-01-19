<?php
// Protección de rutas - Requerir autenticación y rol de administrador
require_once __DIR__ . '/../../../middleware/AdminMiddleware.php';
require_once __DIR__ . '/../../../business/NoticiaService.php';
require_once __DIR__ . '/../../../utils/MessageHandler.php';

// Verificar que el usuario sea administrador
AdminMiddleware::requerirAdmin();

$service = new NoticiaService();

// Lógica para eliminar si se recibe un ID
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $resultado = $service->eliminarNoticia($_GET['id']);
    if ($resultado) {
        MessageHandler::setSuccess('Noticia eliminada correctamente.');
    } else {
        MessageHandler::setError('Error al eliminar la noticia.');
    }
    header("Location: index.php?view=admin/noticias/index");
    exit;
}

$noticias = $service->listarNoticias();
$mensajeFlash = MessageHandler::getFlash();

$page = 'admin_noticias';
$title = 'Gestión de Noticias - EventHub';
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

        .noticia-title {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.25rem;
            display: block;
        }

        .noticia-summary {
            font-size: 0.875rem;
            color: #64748b;
        }

        .noticia-date {
            font-size: 0.875rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .badge {
            padding: 0.375rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-warning {
            background: var(--secondary-color);
            color: white;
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
                    <h1><i class="fas fa-newspaper"></i> Gestión de Noticias</h1>
                    <p>Administra las noticias y novedades del sistema</p>
                </div>
                <div class="top-actions">
                    <a href="index.php?view=admin/noticias/crear" class="btn-action">
                        <i class="fas fa-plus"></i>
                        Nueva Noticia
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
                <?php if (empty($noticias)): ?>
                    <div class="empty-state">
                        <i class="fas fa-newspaper"></i>
                        <h3>No hay noticias registradas</h3>
                        <p>Comienza publicando la primera noticia para el sistema</p>
                        <a href="index.php?view=admin/noticias/crear" class="btn-action">
                            <i class="fas fa-plus"></i>
                            Crear Primera Noticia
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Título y Resumen</th>
                                    <th>Destacada</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($noticias as $n): ?>
                                    <tr>
                                        <td>
                                            <div class="noticia-date">
                                                <i class="far fa-calendar-alt"></i>
                                                <?= htmlspecialchars($n['fecha_publicacion'] ?? 'N/A') ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="noticia-title"><?= htmlspecialchars($n['titulo']) ?></span>
                                            <?php if (!empty($n['resumen'])): ?>
                                                <span
                                                    class="noticia-summary"><?= htmlspecialchars(substr($n['resumen'], 0, 100)) ?>...</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($n['es_destacada'] ?? 0): ?>
                                                <span class="badge badge-warning">
                                                    <i class="fas fa-star"></i> Destacada
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #94a3b8;">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="index.php?view=admin/noticias/crear&id=<?= $n['id'] ?>"
                                                    class="btn-sm btn-info" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="index.php?view=admin/noticias/index&action=delete&id=<?= $n['id'] ?>"
                                                    class="btn-sm btn-danger" title="Eliminar"
                                                    onclick="return confirm('¿Estás seguro de eliminar esta noticia? Esta acción no se puede deshacer.');">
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
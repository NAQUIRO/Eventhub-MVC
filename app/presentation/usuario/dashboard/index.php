<?php
// Protección de rutas - Requerir autenticación
require_once __DIR__ . '/../../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../../data/InscripcionDAO.php';
require_once __DIR__ . '/../../../utils/MessageHandler.php';

// Verificar que el usuario esté autenticado
AuthMiddleware::requerirAutenticacion();

$usuario_id = $_SESSION['usuario_id'];
$usuario_nombre = $_SESSION['nombre'];

// Obtener inscripciones del usuario
$inscripcionDAO = new InscripcionDAO();
$inscripciones = $inscripcionDAO->obtenerPorUsuario($usuario_id);

// Calcular estadísticas
$total_inscripciones = count($inscripciones);
$eventos_proximos = 0; // Placeholder logic, could be refined with date comparison

$mensajeFlash = MessageHandler::getFlash();

$page = 'usuario_dashboard';
$title = 'Mi Cuenta - EventHub';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>

    <!-- Usamos el CSS del admin layout para mantener consistencia -->
    <link rel="stylesheet" href="public/css/admin-layout.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* Estilos específicos para el dashboard de usuario si son necesarios */
        .welcome-banner {
            background: linear-gradient(135deg, var(--primary-color) 0%, #1e293b 100%);
            color: white;
            padding: 2rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .welcome-banner h2 {
            font-family: var(--font-heading);
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }

        .welcome-banner p {
            color: #cbd5e1;
            font-size: 1rem;
            max-width: 600px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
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
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .stat-info h3 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.25rem;
            line-height: 1;
        }

        .stat-info p {
            font-size: 0.875rem;
            color: #64748b;
            margin: 0;
            font-weight: 500;
        }

        /* Table Card */
        .table-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            overflow: hidden;
        }

        .card-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h3 {
            font-family: var(--font-heading);
            font-size: 1.25rem;
            color: var(--primary-color);
            margin: 0;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f8fafc;
            color: var(--primary-color);
        }

        thead th {
            padding: 1rem 1.5rem;
            text-align: left;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border-color);
        }

        tbody tr {
            border-bottom: 1px solid var(--border-color);
            transition: background 0.2s ease;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        tbody td {
            padding: 1rem 1.5rem;
            vertical-align: middle;
            color: #334155;
            font-size: 0.95rem;
        }

        .event-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .event-thumb {
            width: 48px;
            height: 48px;
            border-radius: 6px;
            object-fit: cover;
            background: #e2e8f0;
        }

        .event-details {
            display: flex;
            flex-direction: column;
        }

        .event-title {
            font-weight: 600;
            color: var(--primary-color);
        }

        .event-date {
            font-size: 0.8rem;
            color: #64748b;
        }

        .badge {
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .badge-success {
            background: #dcfce7;
            color: #166534;
        }

        .badge-warning {
            background: #fef9c3;
            color: #854d0e;
        }

        .badge-info {
            background: #e0f2fe;
            color: #075985;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state i {
            font-size: 3.5rem;
            color: #cbd5e1;
            margin-bottom: 1rem;
        }

        .empty-state h4 {
            font-family: var(--font-heading);
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: #64748b;
            margin-bottom: 1.5rem;
        }

        .btn-primary {
            background: var(--secondary-color);
            color: white;
            padding: 0.6rem 1.25rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-primary:hover {
            background: #a8894d;
            transform: translateY(-2px);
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
                    <h1>Dashboard</h1>
                    <p>Bienvenido de nuevo, <?php echo htmlspecialchars($usuario_nombre); ?></p>
                </div>
                <div class="top-actions">
                    <a href="index.php?view=home" class="btn-action"
                        style="background: transparent; color: var(--primary-color); border: 1px solid var(--border-color);">
                        <i class="fas fa-globe"></i> Ver Sitio Web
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

            <!-- Welcome Banner -->
            <div class="welcome-banner">
                <h2>¡Hola, <?php echo htmlspecialchars($usuario_nombre); ?>!</h2>
                <p>Desde aquí puedes gestionar tus inscripciones a congresos y cursos, ver tu historial y mantenerte al
                    día con tus eventos.</p>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_inscripciones; ?></h3>
                        <p>Inscripciones Totales</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count(array_filter($inscripciones, function ($i) {
                            return $i['estado'] == 'confirmada'; })); ?>
                        </h3>
                        <p>Inscripciones Activas</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count(array_filter($inscripciones, function ($i) {
                            return !empty($i['curso_nombre']); })); ?>
                        </h3>
                        <p>Cursos Inscritos</p>
                    </div>
                </div>
            </div>

            <!-- Recent Inscriptions Table -->
            <div class="table-card" id="inscripciones">
                <div class="card-header">
                    <h3><i class="fas fa-clipboard-list" style="margin-right: 10px; color: var(--secondary-color);"></i>
                        Mis Inscripciones Recientes</h3>
                    <?php if (!empty($inscripciones)): ?>
                        <a href="index.php?view=eventos" class="btn-primary"
                            style="font-size: 0.85rem; padding: 0.4rem 1rem;">
                            <i class="fas fa-plus"></i> Explorar Eventos
                        </a>
                    <?php endif; ?>
                </div>

                <?php if (empty($inscripciones)): ?>
                    <div class="empty-state">
                        <i class="fas fa-calendar-plus"></i>
                        <h4>Aún no tienes inscripciones</h4>
                        <p>Explora nuestros congresos y cursos disponibles para empezar a aprender.</p>
                        <a href="index.php?view=eventos" class="btn-primary">
                            Ver Eventos Disponibles
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Evento / Curso</th>
                                    <th>Fecha de Inscripción</th>
                                    <th>Tipo</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($inscripciones as $inscripcion): ?>
                                    <tr>
                                        <td>
                                            <div class="event-info">
                                                <?php if (!empty($inscripcion['evento_imagen'])): ?>
                                                    <img src="public/<?php echo htmlspecialchars($inscripcion['evento_imagen']); ?>"
                                                        alt="" class="event-thumb">
                                                <?php else: ?>
                                                    <div class="event-thumb"
                                                        style="display: flex; align-items: center; justify-content: center; color: #94a3b8;">
                                                        <i class="fas fa-image"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="event-details">
                                                    <span
                                                        class="event-title"><?php echo htmlspecialchars($inscripcion['evento_titulo']); ?></span>
                                                    <?php if (!empty($inscripcion['curso_nombre'])): ?>
                                                        <span class="event-date"
                                                            style="color: var(--secondary-color); font-weight: 500;">
                                                            <i class="fas fa-graduation-cap"></i>
                                                            <?php echo htmlspecialchars($inscripcion['curso_nombre']); ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span
                                                            class="event-date"><?php echo htmlspecialchars($inscripcion['evento_fecha'] ?? 'Fecha por confirmar'); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <i class="far fa-clock" style="color: #94a3b8; margin-right: 5px;"></i>
                                            <?php echo date('d/m/Y', strtotime($inscripcion['fecha_inscripcion'])); ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($inscripcion['curso_nombre'])): ?>
                                                <span class="badge badge-info"><i class="fas fa-book"></i> Curso</span>
                                            <?php else: ?>
                                                <span class="badge badge-warning"><i class="fas fa-calendar-day"></i>
                                                    Congreso</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($inscripcion['estado'] == 'confirmada'): ?>
                                                <span class="badge badge-success">Confirmada</span>
                                            <?php else: ?>
                                                <span
                                                    class="badge badge-secondary"><?php echo ucfirst($inscripcion['estado']); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="#" class="btn-action" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;"
                                                title="Ver Detalles">
                                                <i class="fas fa-eye"></i> Ver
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
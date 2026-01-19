<?php
// Protección de rutas - Requerir autenticación
require_once __DIR__ . '/../../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../../business/InscripcionService.php';
require_once __DIR__ . '/../../../business/EventoService.php';
require_once __DIR__ . '/../../../business/CursoService.php';
require_once __DIR__ . '/../../../utils/MessageHandler.php';

// Verificar que el usuario esté autenticado
AuthMiddleware::requerirAutenticacion();

$usuario_id = $_SESSION['usuario_id'];
$usuario_nombre = $_SESSION['nombre'];

$inscripcionService = new InscripcionService();
$eventoService = new EventoService();
$cursoService = new CursoService();

// Obtener inscripciones del usuario
$misInscripciones = $inscripcionService->obtenerInscripcionesUsuario($usuario_id);

// Obtener eventos disponibles (activos con cupos)
$todosEventos = $eventoService->listarEventos();
$eventosDisponibles = array_filter($todosEventos, function($evento) {
    return $evento['estado'] === 'activo' && $evento['cupos_disponibles'] > 0;
});

// Obtener todos los cursos
$todosCursos = $cursoService->listarCursos();

$mensajeFlash = MessageHandler::getFlash();

$page = 'usuario_inscripciones';
$title = 'Mis Inscripciones - EventHub';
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
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* Tabs */
        .tabs-container {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .tabs-header {
            display: flex;
            border-bottom: 2px solid var(--border-color);
            background: #f8fafc;
        }
        
        .tab-button {
            flex: 1;
            padding: 1rem 1.5rem;
            background: transparent;
            border: none;
            border-bottom: 3px solid transparent;
            cursor: pointer;
            font-weight: 600;
            color: #64748b;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 0.95rem;
        }
        
        .tab-button:hover {
            background: #f1f5f9;
            color: var(--primary-color);
        }
        
        .tab-button.active {
            color: var(--secondary-color);
            border-bottom-color: var(--secondary-color);
            background: var(--white);
        }
        
        .tab-content {
            display: none;
            padding: 2rem;
        }
        
        .tab-content.active {
            display: block;
        }
        
        /* Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
        }
        
        .event-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .event-card-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            background: #e2e8f0;
        }
        
        .event-card-body {
            padding: 1.25rem;
        }
        
        .event-card-title {
            font-family: var(--font-heading);
            font-size: 1.15rem;
            color: var(--primary-color);
            margin-bottom: 0.75rem;
            font-weight: 600;
        }
        
        .event-card-info {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .event-card-info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: #64748b;
        }
        
        .event-card-info-item i {
            color: var(--secondary-color);
            width: 16px;
        }
        
        .event-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
        }
        
        .event-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--secondary-color);
        }
        
        .btn-enroll {
            padding: 0.5rem 1.25rem;
            background: var(--secondary-color);
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.875rem;
        }
        
        .btn-enroll:hover {
            background: #a8894d;
            transform: translateY(-2px);
        }
        
        .btn-enroll:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
            transform: none;
        }
        
        .btn-cancel {
            padding: 0.4rem 1rem;
            background: transparent;
            color: #ef4444;
            border: 1px solid #ef4444;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.85rem;
        }
        
        .btn-cancel:hover {
            background: #ef4444;
            color: white;
        }
        
        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-info { background: #e0f2fe; color: #075985; }
        .badge-warning { background: #fef9c3; color: #854d0e; }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }
        
        .empty-state i {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 1rem;
        }
        
        .empty-state h3 {
            font-family: var(--font-heading);
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .empty-state p {
            color: #64748b;
        }
        
        .curso-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .curso-item {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .curso-item:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        
        .curso-info h4 {
            font-family: var(--font-heading);
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .curso-details {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
            font-size: 0.875rem;
            color: #64748b;
        }
        
        .curso-details span {
            display: flex;
            align-items: center;
            gap: 0.35rem;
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
                    <h1><i class="fas fa-clipboard-list"></i> Mis Inscripciones</h1>
                    <p>Gestiona tus inscripciones a eventos y cursos</p>
                </div>
            </div>
            
            <!-- Alert Messages -->
            <?php if ($mensajeFlash): ?>
                <div class="alert alert-<?php echo $mensajeFlash['tipo']; ?>">
                    <i class="fas fa-<?php echo $mensajeFlash['tipo'] === 'error' ? 'exclamation-circle' : 'check-circle'; ?>"></i>
                    <span><?php echo htmlspecialchars($mensajeFlash['mensaje']); ?></span>
                </div>
            <?php endif; ?>
            
            <!-- Tabs Container -->
            <div class="tabs-container">
                <div class="tabs-header">
                    <button class="tab-button active" onclick="switchTab('mis-inscripciones')">
                        <i class="fas fa-list"></i> Mis Inscripciones
                    </button>
                    <button class="tab-button" onclick="switchTab('eventos-disponibles')">
                        <i class="fas fa-calendar-alt"></i> Eventos Disponibles
                    </button>
                    <button class="tab-button" onclick="switchTab('cursos-disponibles')">
                        <i class="fas fa-graduation-cap"></i> Cursos Disponibles
                    </button>
                </div>
                
                <!-- Tab 1: Mis Inscripciones -->
                <div id="mis-inscripciones" class="tab-content active">
                    <?php if (empty($misInscripciones)): ?>
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <h3>No tienes inscripciones activas</h3>
                            <p>Explora los eventos y cursos disponibles para comenzar tu aprendizaje</p>
                        </div>
                    <?php else: ?>
                        <div class="cards-grid">
                            <?php foreach ($misInscripciones as $inscripcion): ?>
                                <div class="event-card">
                                    <?php if (!empty($inscripcion['evento_imagen'])): ?>
                                        <img src="public/<?php echo htmlspecialchars($inscripcion['evento_imagen']); ?>" 
                                             alt="<?php echo htmlspecialchars($inscripcion['evento_titulo']); ?>" 
                                             class="event-card-image">
                                    <?php else: ?>
                                        <div class="event-card-image" style="display: flex; align-items: center; justify-content: center; color: #94a3b8;">
                                            <i class="fas fa-image" style="font-size: 3rem;"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="event-card-body">
                                        <h3 class="event-card-title"><?php echo htmlspecialchars($inscripcion['evento_titulo']); ?></h3>
                                        
                                        <?php if (!empty($inscripcion['curso_nombre'])): ?>
                                            <div style="margin-bottom: 1rem;">
                                                <span class="badge badge-info">
                                                    <i class="fas fa-graduation-cap"></i> <?php echo htmlspecialchars($inscripcion['curso_nombre']); ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="event-card-info">
                                            <div class="event-card-info-item">
                                                <i class="far fa-calendar"></i>
                                                <span><?php echo htmlspecialchars($inscripcion['evento_fecha'] ?? 'Fecha por confirmar'); ?></span>
                                            </div>
                                            <div class="event-card-info-item">
                                                <i class="far fa-clock"></i>
                                                <span>Inscrito: <?php echo date('d/m/Y', strtotime($inscripcion['fecha_inscripcion'])); ?></span>
                                            </div>
                                            <div class="event-card-info-item">
                                                <i class="fas fa-check-circle"></i>
                                                <span class="badge badge-success">Confirmada</span>
                                            </div>
                                        </div>
                                        
                                        <div class="event-card-footer">
                                            <span style="font-size: 0.875rem; color: #64748b;">ID: #<?php echo $inscripcion['id']; ?></span>
                                            <form method="POST" action="index.php?view=usuario/inscripciones/procesar" style="margin: 0;">
                                                <input type="hidden" name="action" value="cancelar">
                                                <input type="hidden" name="inscripcion_id" value="<?php echo $inscripcion['id']; ?>">
                                                <button type="submit" class="btn-cancel" 
                                                        onclick="return confirm('¿Estás seguro de cancelar esta inscripción?');">
                                                    <i class="fas fa-times"></i> Cancelar
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Tab 2: Eventos Disponibles -->
                <div id="eventos-disponibles" class="tab-content">
                    <?php if (empty($eventosDisponibles)): ?>
                        <div class="empty-state">
                            <i class="fas fa-calendar-times"></i>
                            <h3>No hay eventos disponibles</h3>
                            <p>Actualmente no hay eventos con cupos disponibles</p>
                        </div>
                    <?php else: ?>
                        <div class="cards-grid">
                            <?php foreach ($eventosDisponibles as $evento): ?>
                                <?php $yaInscrito = $inscripcionService->estaInscritoEnEvento($usuario_id, $evento['id']); ?>
                                <div class="event-card">
                                    <?php if (!empty($evento['imagen'])): ?>
                                        <img src="public/<?php echo htmlspecialchars($evento['imagen']); ?>" 
                                             alt="<?php echo htmlspecialchars($evento['titulo']); ?>" 
                                             class="event-card-image">
                                    <?php else: ?>
                                        <div class="event-card-image" style="display: flex; align-items: center; justify-content: center; color: #94a3b8;">
                                            <i class="fas fa-image" style="font-size: 3rem;"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="event-card-body">
                                        <h3 class="event-card-title"><?php echo htmlspecialchars($evento['titulo']); ?></h3>
                                        
                                        <div class="event-card-info">
                                            <div class="event-card-info-item">
                                                <i class="far fa-calendar"></i>
                                                <span><?php echo htmlspecialchars($evento['fecha_texto'] ?? 'Fecha por confirmar'); ?></span>
                                            </div>
                                            <div class="event-card-info-item">
                                                <i class="fas fa-map-marker-alt"></i>
                                                <span><?php echo htmlspecialchars($evento['lugar'] ?? 'Lugar por confirmar'); ?></span>
                                            </div>
                                            <div class="event-card-info-item">
                                                <i class="fas fa-users"></i>
                                                <span><?php echo $evento['cupos_disponibles']; ?> cupos disponibles</span>
                                            </div>
                                        </div>
                                        
                                        <div class="event-card-footer">
                                            <span class="event-price">$<?php echo number_format($evento['precio'], 2); ?></span>
                                            <?php if ($yaInscrito): ?>
                                                <button class="btn-enroll" disabled>
                                                    <i class="fas fa-check"></i> Ya Inscrito
                                                </button>
                                            <?php else: ?>
                                                <form method="POST" action="index.php?view=usuario/inscripciones/procesar" style="margin: 0;">
                                                    <input type="hidden" name="action" value="inscribir_evento">
                                                    <input type="hidden" name="evento_id" value="<?php echo $evento['id']; ?>">
                                                    <button type="submit" class="btn-enroll">
                                                        <i class="fas fa-plus"></i> Inscribirse
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Tab 3: Cursos Disponibles -->
                <div id="cursos-disponibles" class="tab-content">
                    <?php if (empty($todosCursos)): ?>
                        <div class="empty-state">
                            <i class="fas fa-book-open"></i>
                            <h3>No hay cursos disponibles</h3>
                            <p>Actualmente no hay cursos con cupos disponibles</p>
                        </div>
                    <?php else: ?>
                        <div class="curso-list">
                            <?php 
                            // Agrupar cursos por evento
                            $cursosPorEvento = [];
                            foreach ($todosCursos as $curso) {
                                if ($curso['cupos_disponibles'] > 0) {
                                    $eventoId = $curso['evento_id'];
                                    if (!isset($cursosPorEvento[$eventoId])) {
                                        $cursosPorEvento[$eventoId] = [
                                            'evento' => $eventoService->obtenerEvento($eventoId),
                                            'cursos' => []
                                        ];
                                    }
                                    $cursosPorEvento[$eventoId]['cursos'][] = $curso;
                                }
                            }
                            
                            foreach ($cursosPorEvento as $eventoId => $data):
                                $evento = $data['evento'];
                                $cursosEvento = $data['cursos'];
                                $inscritoEvento = $inscripcionService->estaInscritoEnEvento($usuario_id, $eventoId);
                            ?>
                                <div style="margin-bottom: 2rem;">
                                    <h3 style="font-family: var(--font-heading); color: var(--primary-color); margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid var(--secondary-color);">
                                        <i class="fas fa-calendar-alt" style="color: var(--secondary-color);"></i>
                                        <?php echo htmlspecialchars($evento['titulo']); ?>
                                    </h3>
                                    
                                    <?php if (!$inscritoEvento): ?>
                                        <div style="background: #fef9c3; border: 1px solid #fde047; padding: 1rem; border-radius: 6px; margin-bottom: 1rem; color: #854d0e;">
                                            <i class="fas fa-info-circle"></i>
                                            <strong>Nota:</strong> Debes inscribirte primero al evento para poder acceder a sus cursos.
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php foreach ($cursosEvento as $curso): 
                                        $yaInscritoCurso = $inscripcionService->estaInscritoEnCurso($usuario_id, $eventoId, $curso['id']);
                                    ?>
                                        <div class="curso-item">
                                            <div class="curso-info">
                                                <h4><?php echo htmlspecialchars($curso['nombre']); ?></h4>
                                                <div class="curso-details">
                                                    <span><i class="far fa-calendar"></i> <?php echo htmlspecialchars($curso['fecha'] ?? 'Fecha por confirmar'); ?></span>
                                                    <span><i class="far fa-clock"></i> <?php echo htmlspecialchars($curso['horario'] ?? 'Horario por confirmar'); ?></span>
                                                    <span><i class="fas fa-users"></i> <?php echo $curso['cupos_disponibles']; ?> cupos</span>
                                                    <span><i class="fas fa-dollar-sign"></i> $<?php echo number_format($curso['precio'], 2); ?></span>
                                                </div>
                                            </div>
                                            
                                            <?php if ($yaInscritoCurso): ?>
                                                <button class="btn-enroll" disabled>
                                                    <i class="fas fa-check"></i> Ya Inscrito
                                                </button>
                                            <?php elseif (!$inscritoEvento): ?>
                                                <button class="btn-enroll" disabled title="Inscríbete primero al evento">
                                                    <i class="fas fa-lock"></i> Bloqueado
                                                </button>
                                            <?php else: ?>
                                                <form method="POST" action="index.php?view=usuario/inscripciones/procesar" style="margin: 0;">
                                                    <input type="hidden" name="action" value="inscribir_curso">
                                                    <input type="hidden" name="evento_id" value="<?php echo $eventoId; ?>">
                                                    <input type="hidden" name="curso_id" value="<?php echo $curso['id']; ?>">
                                                    <button type="submit" class="btn-enroll">
                                                        <i class="fas fa-plus"></i> Inscribirse
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        function switchTab(tabId) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active from all buttons
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabId).classList.add('active');
            
            // Activate corresponding button
            event.target.closest('.tab-button').classList.add('active');
        }
    </script>
</body>
</html>

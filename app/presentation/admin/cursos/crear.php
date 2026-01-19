<?php
// Protección de rutas - Requerir autenticación y rol de administrador
require_once __DIR__ . '/../../../middleware/AdminMiddleware.php';
require_once __DIR__ . '/../../../business/CursoService.php';
require_once __DIR__ . '/../../../business/EventoService.php';
require_once __DIR__ . '/../../../data/PonenteDAO.php';
require_once __DIR__ . '/../../../utils/MessageHandler.php';

// Verificar que el usuario sea administrador
AdminMiddleware::requerirAdmin();

$cursoService = new CursoService();
$eventoService = new EventoService();
$ponenteDAO = new PonenteDAO();

$errores = [];
$curso = null;
$eventoPredefinido = null;

// Obtener evento predefinido si viene por GET
$evento_id_get = isset($_GET['evento_id']) ? (int) $_GET['evento_id'] : null;
if ($evento_id_get) {
    $eventoPredefinido = $eventoService->obtenerEvento($evento_id_get);
}

// 1. DETECTAR SI ESTAMOS EDITANDO (Viene un ID por GET)
if (isset($_GET['id'])) {
    $curso = $cursoService->obtenerCurso($_GET['id']);
    if (!$curso) {
        MessageHandler::setError('El curso no existe.');
        header("Location: index.php");
        exit;
    }
}

// 2. PROCESAR FORMULARIO (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ¿Es actualización o creación?
    if (!empty($_POST['id'])) {
        // ACTUALIZAR
        $resultado = $cursoService->actualizarCurso($_POST['id'], $_POST);
    } else {
        // CREAR
        $resultado = $cursoService->crearCurso($_POST);
    }

    if ($resultado['success']) {
        MessageHandler::setSuccess($resultado['msg']);
        $evento_id_redirect = $_POST['evento_id'] ?? $evento_id_get;
        $redirect = $evento_id_redirect ? "&evento_id=$evento_id_redirect" : "";
        header("Location: index.php?view=admin/cursos/index$redirect");
        exit;
    } else {
        $errores = $resultado['errores'];
        // Si falló, mantenemos los datos que el usuario escribió
        $curso = $_POST;
        if (!isset($curso['id']) && isset($_POST['id'])) {
            $curso['id'] = $_POST['id'];
        }
    }
}

// Obtener listas para selects
$eventos = $eventoService->listarEventos();
$ponentes = $ponenteDAO->obtenerTodos();

$mensajeFlash = MessageHandler::getFlash();
$page = 'admin_cursos';
$title = isset($curso['id']) ? 'Editar Curso - EventHub' : 'Nuevo Curso - EventHub';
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
        .form-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 2rem;
            max-width: 800px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--primary-color);
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-family: var(--font-body);
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(191, 161, 95, 0.1);
        }

        .form-text {
            display: block;
            margin-top: 0.25rem;
            font-size: 0.8rem;
            color: #64748b;
        }

        .row {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .col {
            flex: 1;
        }

        .btn-submit {
            background: var(--secondary-color);
            color: var(--white);
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-submit:hover {
            background: #a8894d;
            transform: translateY(-2px);
        }

        .btn-cancel {
            background: transparent;
            color: #64748b;
            padding: 0.75rem 2rem;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-cancel:hover {
            background: #f1f5f9;
            color: var(--primary-color);
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-color);
        }

        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
        }

        .alert-danger ul {
            margin: 0;
            padding-left: 1.5rem;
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
                    <h1>
                        <i class="fas fa-graduation-cap"></i>
                        <?php echo isset($curso['id']) ? 'Editar Curso' : 'Nuevo Curso'; ?>
                    </h1>
                    <p>Complete el formulario para
                        <?php echo isset($curso['id']) ? 'actualizar el' : 'crear un nuevo'; ?> curso</p>
                </div>
                <div class="top-actions">
                    <a href="index.php?view=admin/cursos/index<?php echo $eventoPredefinido ? "&evento_id={$eventoPredefinido['id']}" : ''; ?>"
                        class="btn-cancel">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </div>

            <!-- Form Card -->
            <div class="form-card">
                <?php if (!empty($errores)): ?>
                    <div class="alert alert-danger">
                        <strong><i class="fas fa-exclamation-triangle"></i> Por favor corrige los siguientes
                            errores:</strong>
                        <ul>
                            <?php foreach ($errores as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form
                    action="index.php?view=admin/cursos/crear<?php echo isset($_GET['id']) ? '&id=' . $_GET['id'] : ''; ?>"
                    method="POST">
                    <?php if (isset($curso['id'])): ?>
                        <input type="hidden" name="id" value="<?php echo $curso['id']; ?>">
                    <?php endif; ?>

                    <!-- Evento Selection -->
                    <div class="form-group">
                        <label class="form-label">Evento Asociado *</label>
                        <?php if (isset($curso['id'])): ?>
                            <!-- Si estamos editando, mostramos el evento pero no permitimos cambiarlo fácilmente para evitar inconsistencias, o lo permitimos con cuidado -->
                            <select name="evento_id" class="form-control" required>
                                <?php foreach ($eventos as $ev): ?>
                                    <option value="<?php echo $ev['id']; ?>" <?php echo ($curso['evento_id'] == $ev['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($ev['titulo']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php elseif ($eventoPredefinido): ?>
                            <!-- Si venimos de un evento específico, lo preseleccionamos y readonly visualmente -->
                            <input type="text" class="form-control"
                                value="<?php echo htmlspecialchars($eventoPredefinido['titulo']); ?>" readonly
                                style="background-color: #f8fafc;">
                            <input type="hidden" name="evento_id" value="<?php echo $eventoPredefinido['id']; ?>">
                        <?php else: ?>
                            <select name="evento_id" class="form-control" required>
                                <option value="">-- Seleccione un Evento --</option>
                                <?php foreach ($eventos as $ev): ?>
                                    <option value="<?php echo $ev['id']; ?>" <?php echo (isset($curso['evento_id']) && $curso['evento_id'] == $ev['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($ev['titulo']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php endif; ?>
                        <small class="form-text">El evento al que pertenece este curso o taller.</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nombre del Curso *</label>
                        <input type="text" name="nombre" class="form-control"
                            value="<?php echo htmlspecialchars($curso['nombre'] ?? ''); ?>" required
                            placeholder="Ej: Taller de Inteligencia Artificial">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="4"
                            placeholder="Breve descripción del contenido del curso..."><?php echo htmlspecialchars($curso['descripcion'] ?? ''); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col">
                            <label class="form-label">Ponente</label>
                            <select name="ponente_id" class="form-control">
                                <option value="">-- Seleccione (Opcional) --</option>
                                <?php foreach ($ponentes as $ponente): ?>
                                    <option value="<?php echo $ponente['id']; ?>" <?php echo (isset($curso['ponente_id']) && $curso['ponente_id'] == $ponente['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($ponente['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col">
                            <label class="form-label">Horario</label>
                            <input type="text" name="horario" class="form-control"
                                value="<?php echo htmlspecialchars($curso['horario'] ?? ''); ?>"
                                placeholder="Ej: 10:00 AM - 12:00 PM">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <label class="form-label">Cupos Totales *</label>
                            <input type="number" name="cupos_totales" class="form-control"
                                value="<?php echo htmlspecialchars($curso['cupos_totales'] ?? 30); ?>" min="1" required>
                        </div>
                        <div class="col">
                            <label class="form-label">Precio ($) *</label>
                            <input type="number" name="precio" class="form-control"
                                value="<?php echo htmlspecialchars($curso['precio'] ?? 0); ?>" min="0" step="0.01"
                                required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">URL de Imagen (Opcional)</label>
                        <input type="text" name="imagen" class="form-control"
                            value="<?php echo htmlspecialchars($curso['imagen'] ?? ''); ?>"
                            placeholder="img/cursos/ejemplo.jpg">
                        <small class="form-text">Ruta relativa desde la carpeta public/</small>
                    </div>

                    <div class="form-actions">
                        <a href="index.php?view=admin/cursos/index<?php echo $eventoPredefinido ? "&evento_id={$eventoPredefinido['id']}" : ''; ?>"
                            class="btn-cancel">
                            Cancelar
                        </a>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i>
                            <?php echo isset($curso['id']) ? 'Guardar Cambios' : 'Crear Curso'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>

</html>
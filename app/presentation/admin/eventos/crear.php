<?php
// Protección de rutas - Requerir autenticación y rol de administrador
require_once __DIR__ . '/../../../middleware/AdminMiddleware.php';
require_once __DIR__ . '/../../../business/EventoService.php';
require_once __DIR__ . '/../../../utils/MessageHandler.php';

// Verificar que el usuario sea administrador
AdminMiddleware::requerirAdmin();

$service = new EventoService();
$errores = [];
$evento = null; // Datos vacíos por defecto
$esEdicion = false;

// 1. DETECTAR SI ESTAMOS EDITANDO (Viene un ID por GET)
if (isset($_GET['id'])) {
    $evento = $service->obtenerEvento($_GET['id']);
    if ($evento) {
        $esEdicion = true;
    } else {
        MessageHandler::setError('Evento no encontrado.');
        header("Location: index.php?view=admin/eventos/index");
        exit;
    }
}

// 2. PROCESAR FORMULARIO (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // ¿Es actualización o creación?
    if (!empty($_POST['id'])) {
        // ACTUALIZAR
        $res = $service->actualizarEvento($_POST['id'], $_POST, $_FILES);
    } else {
        // CREAR
        $res = $service->registrarEvento($_POST, $_FILES);
    }

    if ($res['success']) {
        MessageHandler::setSuccess($res['msg'] ?? 'Evento guardado correctamente.');
        header("Location: index.php?view=admin/eventos/index");
        exit;
    } else {
        $errores = $res['errores'] ?? ['Error desconocido al guardar el evento.'];
        // Si falló, mantenemos los datos que el usuario escribió para que no los pierda
        $evento = $_POST;
        $esEdicion = !empty($_POST['id']);
    }
}

// Obtener mensaje flash si existe
$mensajeFlash = MessageHandler::getFlash();

// Calcular base_url para rutas de recursos
$path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$base_url = $path . '/public/';

$page = 'admin_eventos';
$title = ($esEdicion ? 'Editar' : 'Nuevo') . ' Evento - EventHub';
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
            max-width: 900px;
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

        .form-label .required {
            color: #ef4444;
            margin-left: 3px;
        }

        .form-control,
        .form-select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-family: var(--font-body);
            font-size: 1rem;
            transition: border-color 0.3s ease;
            background-color: #fff;
        }

        .form-control:focus,
        .form-select:focus {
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

        .col-md-6 {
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

        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            margin-top: 10px;
            border: 1px solid var(--border-color);
            padding: 4px;
        }

        .input-group {
            display: flex;
            align-items: stretch;
        }

        .input-group-text {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            border-right: none;
            border-radius: 6px 0 0 6px;
            padding: 0.75rem;
            color: #64748b;
            font-weight: 600;
        }

        .input-group .form-control {
            border-radius: 0 6px 6px 0;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background: #f8fafc;
        }

        .form-check-input {
            width: 1.2rem;
            height: 1.2rem;
            cursor: pointer;
        }

        .form-check-label {
            cursor: pointer;
            font-weight: 500;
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
                    <h1>
                        <i class="fas fa-<?= $esEdicion ? 'edit' : 'plus-circle' ?>"></i>
                        <?= $esEdicion ? 'Editar Evento' : 'Nuevo Evento' ?>
                    </h1>
                    <p><?= $esEdicion ? 'Modifica la información del evento' : 'Completa el formulario para crear un nuevo evento' ?>
                    </p>
                </div>
                <div class="top-actions">
                    <a href="index.php?view=admin/eventos/index" class="btn-cancel">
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
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($evento['id'] ?? '') ?>">
                    <input type="hidden" name="imagen_actual" value="<?= htmlspecialchars($evento['imagen'] ?? '') ?>">

                    <!-- Título -->
                    <div class="form-group">
                        <label class="form-label">
                            Título del Evento <span class="required">*</span>
                        </label>
                        <input type="text" name="titulo" class="form-control"
                            placeholder="Ej: Congreso de Tecnología Digital" required maxlength="150"
                            value="<?= htmlspecialchars($evento['titulo'] ?? '') ?>">
                        <small class="form-text">Máximo 150 caracteres</small>
                    </div>

                    <!-- Fechas -->
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">
                                Fecha (Texto) <span class="required">*</span>
                            </label>
                            <input type="text" name="fecha_texto" class="form-control"
                                placeholder="Ej: 15-17 de marzo, 2025" required
                                value="<?= htmlspecialchars($evento['fecha_texto'] ?? '') ?>">
                            <small class="form-text">Formato libre para mostrar</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">
                                Fecha de Inicio
                            </label>
                            <input type="date" name="fecha_inicio" class="form-control"
                                value="<?= htmlspecialchars($evento['fecha_inicio'] ?? '') ?>">
                            <small class="form-text">Fecha real del evento (opcional)</small>
                        </div>
                    </div>

                    <!-- Lugar y Horario -->
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">
                                Lugar <span class="required">*</span>
                            </label>
                            <input type="text" name="lugar" class="form-control"
                                placeholder="Ej: Centro de Convenciones Madrid" required maxlength="150"
                                value="<?= htmlspecialchars($evento['lugar'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Horario</label>
                            <input type="text" name="horario" class="form-control" placeholder="Ej: 9:00 - 18:00"
                                value="<?= htmlspecialchars($evento['horario'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- Descripción -->
                    <div class="form-group">
                        <label class="form-label">Descripción Breve</label>
                        <textarea name="descripcion_breve" class="form-control" rows="4"
                            placeholder="Descripción breve del evento..."><?= htmlspecialchars($evento['descripcion_breve'] ?? '') ?></textarea>
                    </div>

                    <!-- Precio y Cupos -->
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">
                                Precio ($) <span class="required">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="precio" step="0.01" class="form-control" placeholder="0.00"
                                    required min="0" value="<?= htmlspecialchars($evento['precio'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cupos Totales</label>
                            <input type="number" name="cupos" class="form-control" placeholder="100" min="1"
                                value="<?= htmlspecialchars($evento['cupos'] ?? '100') ?>">
                            <small class="form-text">Por defecto: 100</small>
                        </div>
                    </div>

                    <!-- Estado y Destacado -->
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Estado</label>
                            <select name="estado" class="form-select">
                                <option value="activo" <?= ($evento['estado'] ?? 'activo') == 'activo' ? 'selected' : '' ?>>
                                    Activo
                                </option>
                                <option value="inactivo" <?= ($evento['estado'] ?? 'activo') == 'inactivo' ? 'selected' : '' ?>>
                                    Inactivo
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Opciones</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="destacado" id="destacado"
                                    value="1" <?= ($evento['destacado'] ?? 1) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="destacado">
                                    <i class="fas fa-star text-warning"></i> Evento Destacado
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Imagen -->
                    <div class="form-group">
                        <label class="form-label">
                            Imagen <?= $esEdicion ? '' : '<span class="required">*</span>' ?>
                        </label>
                        <input type="file" name="imagen" class="form-control" accept="image/*" <?= $esEdicion ? '' : 'required' ?>>
                        <small class="form-text">Formatos permitidos: JPG, PNG, WEBP. Tamaño máximo: 2MB</small>
                        <?php if (!empty($evento['imagen'])): ?>
                            <div class="mt-3">
                                <p class="mb-2" style="font-size: 0.9rem; font-weight: 600;">Imagen actual:</p>
                                <img src="<?php echo $base_url . htmlspecialchars($evento['imagen']); ?>"
                                    alt="Imagen actual" class="preview-image" onerror="this.style.display='none'">
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Botones -->
                    <div class="form-actions">
                        <a href="index.php?view=admin/eventos/index" class="btn-cancel">
                            Cancelar
                        </a>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> <?= $esEdicion ? 'Actualizar Evento' : 'Crear Evento' ?>
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>

</html>
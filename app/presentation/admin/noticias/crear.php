<?php
// Protección de rutas - Requerir autenticación y rol de administrador
require_once __DIR__ . '/../../../middleware/AdminMiddleware.php';
require_once __DIR__ . '/../../../business/NoticiaService.php';
require_once __DIR__ . '/../../../utils/MessageHandler.php';

// Verificar que el usuario sea administrador
AdminMiddleware::requerirAdmin();

$service = new NoticiaService();
$errores = [];
$noticia = null;
$esEdicion = false;

// Detectar si estamos editando
if (isset($_GET['id'])) {
    $noticia = $service->obtenerPorId($_GET['id']);
    if ($noticia) {
        $esEdicion = true;
    } else {
        MessageHandler::setError('Noticia no encontrada.');
        header("Location: index.php?view=admin/noticias/index");
        exit;
    }
}

// Si es POST, estamos guardando
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $res = $service->guardarNoticia($_POST, $_FILES['imagen'] ?? null);
    if ($res) {
        MessageHandler::setSuccess('Noticia guardada correctamente.');
        header("Location: index.php?view=admin/noticias/index");
        exit;
    } else {
        MessageHandler::setError('Error al guardar la noticia.');
        $errores = ['Error al guardar la noticia.'];
        $noticia = $_POST;
        $esEdicion = !empty($_POST['id']);
    }
}

$mensajeFlash = MessageHandler::getFlash();
$page = 'admin_noticias';
$title = ($esEdicion ? 'Editar' : 'Nueva') . ' Noticia - EventHub';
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
                        <?= $esEdicion ? 'Editar Noticia' : 'Nueva Noticia' ?>
                    </h1>
                    <p><?= $esEdicion ? 'Modifica la información de la noticia' : 'Completa el formulario para publicar una nueva noticia' ?>
                    </p>
                </div>
                <div class="top-actions">
                    <a href="index.php?view=admin/noticias/index" class="btn-cancel">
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
                        <ul class="mb-0">
                            <?php foreach ($errores as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" enctype="multipart/form-data">
                    <?php if ($esEdicion && isset($noticia['id'])): ?>
                        <input type="hidden" name="id" value="<?= htmlspecialchars($noticia['id']) ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label class="form-label">Título <span class="required">*</span></label>
                        <input type="text" name="titulo" class="form-control" required
                            value="<?= htmlspecialchars($noticia['titulo'] ?? '') ?>"
                            placeholder="Título de la noticia">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Resumen <span class="required">*</span></label>
                        <textarea name="resumen" class="form-control" rows="3" required
                            placeholder="Breve resumen de la noticia..."><?= htmlspecialchars($noticia['resumen'] ?? '') ?></textarea>
                        <small class="form-text">Se mostrará en la lista de noticias.</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Contenido Completo <span class="required">*</span></label>
                        <textarea name="contenido" class="form-control" rows="8" required
                            placeholder="Desarrollo completo de la noticia..."><?= htmlspecialchars($noticia['contenido_completo'] ?? '') ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Imagen</label>
                            <input type="file" name="imagen" class="form-control" accept="image/*" <?= $esEdicion ? '' : 'required' ?>>
                            <small class="form-text">Formatos permitidos: JPG, PNG, WEBP</small>
                            <?php if (!empty($noticia['imagen'])): ?>
                                <div class="mt-3">
                                    <p class="mb-2" style="font-size: 0.9rem; font-weight: 600;">Imagen actual:</p>
                                    <img src="public/<?= htmlspecialchars($noticia['imagen']) ?>" alt="Imagen actual"
                                        class="preview-image" onerror="this.style.display='none'">
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Opciones</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="es_destacada" id="es_destacada"
                                    value="1" <?= ($noticia['es_destacada'] ?? 0) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="es_destacada">
                                    <i class="fas fa-star text-warning"></i> Noticia Destacada
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="index.php?view=admin/noticias/index" class="btn-cancel">
                            Cancelar
                        </a>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> <?= $esEdicion ? 'Actualizar Noticia' : 'Publicar Noticia' ?>
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>

</html>
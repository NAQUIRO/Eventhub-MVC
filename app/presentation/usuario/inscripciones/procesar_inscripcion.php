<?php
// Protección de rutas - Requerir autenticación
require_once __DIR__ . '/../../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../../business/InscripcionService.php';
require_once __DIR__ . '/../../../utils/MessageHandler.php';

// Verificar que el usuario esté autenticado
AuthMiddleware::requerirAutenticacion();

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php?view=usuario/inscripciones");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$action = $_POST['action'] ?? '';

$inscripcionService = new InscripcionService();

switch ($action) {
    case 'inscribir_evento':
        $evento_id = $_POST['evento_id'] ?? null;

        if (!$evento_id) {
            MessageHandler::setError('Datos incompletos para la inscripción.');
            break;
        }

        $resultado = $inscripcionService->inscribirAEvento($usuario_id, $evento_id);

        if ($resultado['success']) {
            MessageHandler::setSuccess($resultado['mensaje']);
        } else {
            MessageHandler::setError($resultado['mensaje']);
        }
        break;

    case 'inscribir_curso':
        $evento_id = $_POST['evento_id'] ?? null;
        $curso_id = $_POST['curso_id'] ?? null;

        if (!$evento_id || !$curso_id) {
            MessageHandler::setError('Datos incompletos para la inscripción.');
            break;
        }

        $resultado = $inscripcionService->inscribirACurso($usuario_id, $evento_id, $curso_id);

        if ($resultado['success']) {
            MessageHandler::setSuccess($resultado['mensaje']);
        } else {
            MessageHandler::setError($resultado['mensaje']);
        }
        break;

    case 'cancelar':
        $inscripcion_id = $_POST['inscripcion_id'] ?? null;

        if (!$inscripcion_id) {
            MessageHandler::setError('Datos incompletos para cancelar la inscripción.');
            break;
        }

        $resultado = $inscripcionService->cancelarInscripcion($inscripcion_id, $usuario_id);

        if ($resultado['success']) {
            MessageHandler::setSuccess($resultado['mensaje']);
        } else {
            MessageHandler::setError($resultado['mensaje']);
        }
        break;

    default:
        MessageHandler::setError('Acción no válida.');
        break;
}

// Redirigir de vuelta a la página de inscripciones
header("Location: index.php?view=usuario/inscripciones");
exit;
?>
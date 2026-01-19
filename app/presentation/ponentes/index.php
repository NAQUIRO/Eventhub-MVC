<?php
// Vista pública de ponentes
require_once __DIR__ . '/../../data/PonenteDAO.php';

$ponenteDAO = new PonenteDAO();
$ponentes = $ponenteDAO->obtenerTodos();

$page = 'ponentes';
$title = 'Ponentes - EventHub';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>

    <link rel="stylesheet" href="public/css/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* Hero Section - Estilo académico */
        .ponentes-hero {
            padding: 6rem 0;
            background-color: var(--light-bg);
            border-bottom: 1px solid var(--border-color);
            text-align: center;
        }

        .ponentes-hero p.subtitle {
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--secondary-color);
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .ponentes-hero h1 {
            font-family: var(--font-heading);
            font-size: 3rem;
            max-width: 800px;
            margin: 0 auto 1.5rem;
            line-height: 1.2;
            color: var(--primary-color);
        }

        .ponentes-hero p.description {
            font-size: 1.25rem;
            color: #64748b;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Stats Section */
        .stats-section {
            background: var(--white);
            padding: 3rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 2.5rem;
            color: var(--secondary-color);
            font-family: var(--font-heading);
            margin-bottom: 0.5rem;
        }

        .stat-item p {
            font-size: 0.95rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Ponentes Grid */
        .ponentes-container {
            padding: 4rem 0;
            background: #f8fafc;
        }

        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title h2 {
            font-family: var(--font-heading);
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .section-title p {
            color: #64748b;
            font-size: 1.1rem;
        }

        .ponentes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
        }

        .ponente-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .ponente-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
            border-color: var(--secondary-color);
        }

        .ponente-image {
            width: 100%;
            height: 320px;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .ponente-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .ponente-image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }

        .ponente-image-placeholder i {
            font-size: 80px;
            color: var(--border-color);
        }

        .ponente-content {
            padding: 2rem;
        }

        .ponente-nombre {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .ponente-cargo {
            font-size: 0.95rem;
            color: var(--secondary-color);
            font-weight: 600;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .ponente-tema {
            font-size: 0.95rem;
            color: #64748b;
            line-height: 1.6;
            border-top: 1px solid var(--border-color);
            padding-top: 1rem;
        }

        .ponente-tema strong {
            color: var(--text-color);
            display: block;
            margin-bottom: 0.5rem;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
        }

        .empty-state i {
            font-size: 80px;
            color: var(--border-color);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            color: var(--text-color);
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #94a3b8;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .ponentes-hero h1 {
                font-size: 2rem;
            }

            .ponentes-grid {
                grid-template-columns: 1fr;
            }

            .stat-item h3 {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/../templates/header.php'; ?>

    <!-- Hero Section -->
    <section class="ponentes-hero reveal">
        <div class="container">
            <p class="subtitle reveal-delay-1">— EXPERTOS DE CLASE MUNDIAL —</p>
            <h1 class="reveal-delay-2">Nuestros Ponentes</h1>
            <p class="description reveal-delay-3">Profesionales destacados que comparten su conocimiento y experiencia
                en eventos de excelencia académica</p>
        </div>
    </section>

    <!-- Stats Section -->
    <?php if (!empty($ponentes)): ?>
        <section class="stats-section reveal">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-item reveal-delay-1">
                        <h3><?php echo count($ponentes); ?></h3>
                        <p>Ponentes Expertos</p>
                    </div>
                    <div class="stat-item reveal-delay-2">
                        <h3>15+</h3>
                        <p>Años de Experiencia</p>
                    </div>
                    <div class="stat-item reveal-delay-3">
                        <h3>50+</h3>
                        <p>Conferencias Dictadas</p>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Ponentes Grid -->
    <section class="ponentes-container">
        <div class="container">
            <?php if (empty($ponentes)): ?>
                <div class="empty-state reveal">
                    <i class="fas fa-user-tie"></i>
                    <h3>No hay ponentes disponibles</h3>
                    <p>Pronto agregaremos expertos destacados a nuestra plataforma</p>
                </div>
            <?php else: ?>
                <div class="section-title reveal">
                    <h2>Expertos en sus Áreas</h2>
                    <p>Conozca a los profesionales que lideran nuestros eventos académicos</p>
                </div>

                <div class="ponentes-grid">
                    <?php foreach ($ponentes as $index => $ponente): ?>
                        <div class="ponente-card reveal reveal-delay-<?php echo ($index % 3) + 1; ?>">
                            <div class="ponente-image">
                                <?php if (!empty($ponente['imagen']) && file_exists('public/' . $ponente['imagen'])): ?>
                                    <img src="public/<?php echo htmlspecialchars($ponente['imagen']); ?>"
                                        alt="<?php echo htmlspecialchars($ponente['nombre']); ?>">
                                <?php else: ?>
                                    <div class="ponente-image-placeholder">
                                        <i class="fas fa-user-tie"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="ponente-content">
                                <h3 class="ponente-nombre"><?php echo htmlspecialchars($ponente['nombre']); ?></h3>

                                <?php if (!empty($ponente['cargo'])): ?>
                                    <div class="ponente-cargo">
                                        <?php echo htmlspecialchars($ponente['cargo']); ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($ponente['tema'])): ?>
                                    <div class="ponente-tema">
                                        <strong>Especialización:</strong>
                                        <?php echo htmlspecialchars($ponente['tema']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include __DIR__ . '/../templates/footer.php'; ?>

    <script src="public/js/main.js"></script>
</body>

</html>
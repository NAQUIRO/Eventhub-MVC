<?php
// Vista pública de patrocinadores
require_once __DIR__ . '/../../data/PatrocinadorDAO.php';

$patrocinadorDAO = new PatrocinadorDAO();

// Obtener patrocinadores por tipo
$principales = $patrocinadorDAO->obtenerPorTipo('Principal');
$oficiales = $patrocinadorDAO->obtenerPorTipo('Oficial');
$colaboradores = $patrocinadorDAO->obtenerPorTipo('Colaborador');

$page = 'patrocinadores';
$title = 'Patrocinadores - EventHub';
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
    .patrocinadores-hero {
      padding: 6rem 0;
      background-color: var(--light-bg);
      border-bottom: 1px solid var(--border-color);
      text-align: center;
    }

    .patrocinadores-hero p.subtitle {
      font-size: 0.875rem;
      text-transform: uppercase;
      letter-spacing: 2px;
      color: var(--secondary-color);
      font-weight: 600;
      margin-bottom: 1rem;
    }

    .patrocinadores-hero h1 {
      font-family: var(--font-heading);
      font-size: 3rem;
      max-width: 800px;
      margin: 0 auto 1.5rem;
      line-height: 1.2;
      color: var(--primary-color);
    }

    .patrocinadores-hero p.description {
      font-size: 1.25rem;
      color: #64748b;
      max-width: 600px;
      margin: 0 auto;
    }

    /* Patrocinadores Section */
    .patrocinadores-section {
      padding: 4rem 0;
    }

    .patrocinadores-section:nth-child(even) {
      background: #f8fafc;
    }

    .section-header {
      text-align: center;
      margin-bottom: 3rem;
    }

    .category-badge {
      display: inline-block;
      padding: 0.5rem 1.5rem;
      border-radius: 50px;
      font-size: 0.875rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 1rem;
    }

    .badge-principal {
      background: var(--secondary-color);
      color: var(--white);
    }

    .badge-oficial {
      background: var(--primary-color);
      color: var(--white);
    }

    .badge-colaborador {
      background: #64748b;
      color: var(--white);
    }

    .section-header h2 {
      font-family: var(--font-heading);
      font-size: 2.5rem;
      color: var(--primary-color);
      margin-bottom: 0.5rem;
    }

    .section-header p {
      color: #64748b;
      font-size: 1.1rem;
    }

    /* Patrocinadores Grid */
    .patrocinadores-grid {
      display: grid;
      gap: 2rem;
    }

    .patrocinadores-grid.principal {
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    }

    .patrocinadores-grid.oficial {
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    }

    .patrocinadores-grid.colaborador {
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    }

    .patrocinador-card {
      background: var(--white);
      border: 1px solid var(--border-color);
      border-radius: var(--radius);
      padding: 2rem;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .patrocinador-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-md);
      border-color: var(--secondary-color);
    }

    .logo-container {
      width: 100%;
      height: 150px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1.5rem;
      background: #f8fafc;
      border-radius: var(--radius);
      padding: 1.5rem;
      transition: background 0.3s ease;
    }

    .patrocinador-card:hover .logo-container {
      background: #f1f5f9;
    }

    .logo-container img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }

    .logo-placeholder {
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
      border-radius: var(--radius);
    }

    .logo-placeholder i {
      font-size: 60px;
      color: var(--border-color);
    }

    .patrocinador-nombre {
      font-family: var(--font-heading);
      font-size: 1.3rem;
      font-weight: 700;
      color: var(--primary-color);
      margin-bottom: 0.5rem;
    }

    .patrocinador-sector {
      font-size: 0.875rem;
      color: var(--secondary-color);
      font-weight: 600;
      margin-bottom: 1rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .patrocinador-descripcion {
      font-size: 0.9rem;
      color: #64748b;
      line-height: 1.6;
      border-top: 1px solid var(--border-color);
      padding-top: 1rem;
    }

    /* CTA Section */
    .cta-patrocinio {
      background: var(--primary-color);
      color: var(--white);
      padding: 5rem 0;
      text-align: center;
    }

    .cta-content h2 {
      font-family: var(--font-heading);
      font-size: 2.5rem;
      margin-bottom: 1rem;
      color: var(--white);
    }

    .cta-content p {
      font-size: 1.2rem;
      opacity: 0.9;
      margin-bottom: 2rem;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }

    .btn-cta {
      display: inline-block;
      padding: 1rem 2.5rem;
      background: var(--secondary-color);
      color: var(--white);
      text-decoration: none;
      border-radius: var(--radius);
      font-weight: 600;
      font-size: 1rem;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .btn-cta:hover {
      background: #a8894d;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(191, 161, 95, 0.3);
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 60px 20px;
    }

    .empty-state i {
      font-size: 60px;
      color: var(--border-color);
      margin-bottom: 15px;
    }

    .empty-state p {
      color: #94a3b8;
      font-size: 1.1rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .patrocinadores-hero h1 {
        font-size: 2rem;
      }

      .patrocinadores-grid.principal,
      .patrocinadores-grid.oficial,
      .patrocinadores-grid.colaborador {
        grid-template-columns: 1fr;
      }

      .cta-content h2 {
        font-size: 1.8rem;
      }
    }
  </style>
</head>

<body>
  <?php include __DIR__ . '/../templates/header.php'; ?>

  <!-- Hero Section -->
  <section class="patrocinadores-hero reveal">
    <div class="container">
      <p class="subtitle reveal-delay-1">— ALIANZAS ESTRATÉGICAS —</p>
      <h1 class="reveal-delay-2">Nuestros Patrocinadores</h1>
      <p class="description reveal-delay-3">Empresas e instituciones líderes que hacen posible la realización de eventos
        académicos de excelencia</p>
    </div>
  </section>

  <!-- Patrocinadores Principales -->
  <?php if (!empty($principales)): ?>
    <section class="patrocinadores-section reveal">
      <div class="container">
        <div class="section-header">
          <span class="category-badge badge-principal reveal-delay-1">
            <i class="fas fa-crown"></i> Principales
          </span>
          <h2 class="reveal-delay-2">Patrocinadores Principales</h2>
          <p class="reveal-delay-3">Organizaciones líderes que impulsan la excelencia académica</p>
        </div>

        <div class="patrocinadores-grid principal">
          <?php foreach ($principales as $index => $patrocinador): ?>
            <div class="patrocinador-card reveal reveal-delay-<?php echo ($index % 3) + 1; ?>">
              <div class="logo-container">
                <?php if (!empty($patrocinador['imagen']) && file_exists('public/' . $patrocinador['imagen'])): ?>
                  <img src="public/<?php echo htmlspecialchars($patrocinador['imagen']); ?>"
                    alt="<?php echo htmlspecialchars($patrocinador['nombre']); ?>">
                <?php else: ?>
                  <div class="logo-placeholder">
                    <i class="fas fa-building"></i>
                  </div>
                <?php endif; ?>
              </div>
              <h3 class="patrocinador-nombre"><?php echo htmlspecialchars($patrocinador['nombre']); ?></h3>

              <?php if (!empty($patrocinador['sector'])): ?>
                <div class="patrocinador-sector">
                  <?php echo htmlspecialchars($patrocinador['sector']); ?>
                </div>
              <?php endif; ?>

              <?php if (!empty($patrocinador['descripcion'])): ?>
                <p class="patrocinador-descripcion"><?php echo htmlspecialchars($patrocinador['descripcion']); ?></p>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <!-- Patrocinadores Oficiales -->
  <?php if (!empty($oficiales)): ?>
    <section class="patrocinadores-section reveal">
      <div class="container">
        <div class="section-header">
          <span class="category-badge badge-oficial reveal-delay-1">
            <i class="fas fa-star"></i> Oficiales
          </span>
          <h2 class="reveal-delay-2">Patrocinadores Oficiales</h2>
          <p class="reveal-delay-3">Empresas comprometidas con el desarrollo del conocimiento</p>
        </div>

        <div class="patrocinadores-grid oficial">
          <?php foreach ($oficiales as $index => $patrocinador): ?>
            <div class="patrocinador-card reveal reveal-delay-<?php echo ($index % 3) + 1; ?>">
              <div class="logo-container">
                <?php if (!empty($patrocinador['imagen']) && file_exists('public/' . $patrocinador['imagen'])): ?>
                  <img src="public/<?php echo htmlspecialchars($patrocinador['imagen']); ?>"
                    alt="<?php echo htmlspecialchars($patrocinador['nombre']); ?>">
                <?php else: ?>
                  <div class="logo-placeholder">
                    <i class="fas fa-building"></i>
                  </div>
                <?php endif; ?>
              </div>
              <h3 class="patrocinador-nombre"><?php echo htmlspecialchars($patrocinador['nombre']); ?></h3>

              <?php if (!empty($patrocinador['sector'])): ?>
                <div class="patrocinador-sector">
                  <?php echo htmlspecialchars($patrocinador['sector']); ?>
                </div>
              <?php endif; ?>

              <?php if (!empty($patrocinador['descripcion'])): ?>
                <p class="patrocinador-descripcion"><?php echo htmlspecialchars($patrocinador['descripcion']); ?></p>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <!-- Patrocinadores Colaboradores -->
  <?php if (!empty($colaboradores)): ?>
    <section class="patrocinadores-section reveal">
      <div class="container">
        <div class="section-header">
          <span class="category-badge badge-colaborador reveal-delay-1">
            <i class="fas fa-handshake"></i> Colaboradores
          </span>
          <h2 class="reveal-delay-2">Patrocinadores Colaboradores</h2>
          <p class="reveal-delay-3">Socios estratégicos en la difusión del conocimiento científico</p>
        </div>

        <div class="patrocinadores-grid colaborador">
          <?php foreach ($colaboradores as $index => $patrocinador): ?>
            <div class="patrocinador-card reveal reveal-delay-<?php echo ($index % 3) + 1; ?>">
              <div class="logo-container">
                <?php if (!empty($patrocinador['imagen']) && file_exists('public/' . $patrocinador['imagen'])): ?>
                  <img src="public/<?php echo htmlspecialchars($patrocinador['imagen']); ?>"
                    alt="<?php echo htmlspecialchars($patrocinador['nombre']); ?>">
                <?php else: ?>
                  <div class="logo-placeholder">
                    <i class="fas fa-building"></i>
                  </div>
                <?php endif; ?>
              </div>
              <h3 class="patrocinador-nombre"><?php echo htmlspecialchars($patrocinador['nombre']); ?></h3>

              <?php if (!empty($patrocinador['sector'])): ?>
                <div class="patrocinador-sector">
                  <?php echo htmlspecialchars($patrocinador['sector']); ?>
                </div>
              <?php endif; ?>

              <?php if (!empty($patrocinador['descripcion'])): ?>
                <p class="patrocinador-descripcion"><?php echo htmlspecialchars($patrocinador['descripcion']); ?></p>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <!-- CTA Section -->
  <section class="cta-patrocinio reveal">
    <div class="container">
      <div class="cta-content">
        <h2 class="reveal-delay-1">¿Desea ser nuestro patrocinador?</h2>
        <p class="reveal-delay-2">Únase a las empresas líderes que apoyan el desarrollo del conocimiento y la
          investigación científica</p>
        <a href="index.php?view=contacto" class="btn-cta reveal-delay-3">
          Contáctenos
        </a>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/../templates/footer.php'; ?>

  <script src="public/js/main.js"></script>
</body>

</html>
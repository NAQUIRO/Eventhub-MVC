<?php
// Sidebar component for admin pages
$currentView = $_GET['view'] ?? '';
?>

<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-shield-alt"></i>
            <span>EventHub</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Principal</div>
        <ul>
            <li class="nav-item">
                <a href="index.php?view=admin/dashboard"
                    class="<?php echo ($currentView == 'admin/dashboard') ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
        </ul>

        <div class="nav-section-label">Gestión</div>
        <ul>
            <li class="nav-item">
                <a href="index.php?view=admin/eventos/index"
                    class="<?php echo (strpos($currentView, 'admin/eventos') !== false) ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Eventos</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="index.php?view=admin/cursos/index"
                    class="<?php echo (strpos($currentView, 'admin/cursos') !== false) ? 'active' : ''; ?>">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Cursos</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="index.php?view=admin/noticias/index"
                    class="<?php echo (strpos($currentView, 'admin/noticias') !== false) ? 'active' : ''; ?>">
                    <i class="fas fa-newspaper"></i>
                    <span>Noticias</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="index.php?view=admin/inscripciones/index"
                    class="<?php echo (strpos($currentView, 'admin/inscripciones') !== false) ? 'active' : ''; ?>">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Inscripciones</span>
                </a>
            </li>
        </ul>

        <div class="nav-section-label">Sistema</div>
        <ul>
            <li class="nav-item">
                <a href="index.php?view=admin/log/index"
                    class="<?php echo (strpos($currentView, 'admin/log') !== false) ? 'active' : ''; ?>">
                    <i class="fas fa-history"></i>
                    <span>Log de Acciones</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="index.php?view=home">
                    <i class="fas fa-globe"></i>
                    <span>Volver al Sitio</span>
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                <?php echo strtoupper(substr($_SESSION['nombre'] ?? 'A', 0, 1)); ?>
            </div>
            <div class="user-details">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['nombre'] ?? 'Administrador'); ?></span>
                <span class="user-role">Administrador</span>
            </div>
        </div>
    </div>
</aside>
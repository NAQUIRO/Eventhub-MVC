<?php
// Obtener datos del usuario de la sesión
$usuario_nombre = $_SESSION['nombre'] ?? 'Usuario';
$usuario_email = $_SESSION['email'] ?? '';
$usuario_rol = $_SESSION['rol'] ?? 'usuario';

// Obtener la página actual para marcar el enlace activo
$current_view = $_GET['view'] ?? 'usuario/dashboard';
?>

<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-calendar-alt"></i>
            <span>EventHub</span>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-section-label">Menu Principal</div>
        <ul>
            <li class="nav-item">
                <a href="index.php?view=usuario/dashboard" class="<?php echo ($current_view == 'usuario/dashboard') ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="index.php?view=usuario/inscripciones" class="<?php echo ($current_view == 'usuario/inscripciones' || strpos($current_view, 'usuario/inscripciones') !== false) ? 'active' : ''; ?>">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Mis Inscripciones</span>
                </a>
            </li>
        </ul>
        
        <div class="nav-section-label">Cuenta</div>
        <ul>
            <li class="nav-item">
                <a href="#" class="disabled-link" title="Próximamente">
                    <i class="fas fa-user-circle"></i>
                    <span>Mi Perfil</span>
                </a>
            </li>
        </ul>
        
        <div class="nav-section-label">Sistema</div>
        <ul>
            <li class="nav-item">
                <a href="index.php?view=home">
                    <i class="fas fa-arrow-left"></i>
                    <span>Volver al Sitio</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="index.php?view=logout" style="color: #fca5a5;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Cerrar Sesión</span>
                </a>
            </li>
        </ul>
    </nav>
    
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                <span><?php echo strtoupper(substr($usuario_nombre, 0, 1)); ?></span>
            </div>
            <div class="user-details">
                <span class="user-name"><?php echo htmlspecialchars($usuario_nombre); ?></span>
                <span class="user-role"><?php echo ucfirst($usuario_rol); ?></span>
            </div>
        </div>
    </div>
</aside>

<style>
    .disabled-link {
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>
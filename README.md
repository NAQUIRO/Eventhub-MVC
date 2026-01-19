# EventHub MVC

Sistema de gestión de eventos desarrollado en PHP puro implementando el patrón de arquitectura Modelo-Vista-Controlador (MVC).

## Descripción

EventHub es una plataforma integral para la administración, difusión y gestión de inscripciones a eventos académicos y profesionales. La aplicación está construida con una arquitectura modular que separa la lógica de negocio, la presentación y el acceso a datos, facilitando su mantenimiento y escalabilidad.

## Características

### 🌐 Área Pública
- **Inicio**: Página principal con eventos destacados.
- **Eventos**: Catálogo detallado de eventos disponibles.
- **Ponentes**: Perfiles de los expositores y conferencistas.
- **Patrocinadores**: Espacio para aliados estratégicos.
- **Noticias**: Actualizaciones y blog del sitio.
- **Contacto**: Canal de comunicación directo.

### 👤 Área de Usuario
- **Autenticación**: Registro y login seguro de usuarios.
- **Dashboard Personal**: Panel de control para el usuario.
- **Mis Inscripciones**: Historial y estado de las inscripciones a eventos.

### 🛡️ Área de Administración
- **Dashboard Admin**: Resumen métrico del sistema.
- **Gestión de Eventos**: Crear, editar y eliminar eventos.
- **Gestión de Noticias**: Publicación y edición de noticias.
- **Gestión de Cursos**: Administración de cursos asociados.
- **Control de Inscripciones**: Supervisión de los participantes registrados.
- **Auditoría (Logs)**: Registro de actividades cruciales del sistema.

## Tecnologías Utilizadas
- **Lenguaje**: PHP (Vanilla)
- **Base de Datos**: MySQL / MariaDB
- **Frontend**: HTML5, CSS3
- **Servidor Web**: Apache (XAMPP/WAMP)

## Instalación y Configuración

1. **Clonar el repositorio** o descargar los archivos en tu carpeta de servidor web (ej. `htdocs` en XAMPP).

2. **Base de Datos**:
   - Crear una base de datos local (por defecto `eventhub_db`).
   - Importar el script SQL ubicado en la raíz: `eventhub_db.sql`.

3. **Configuración**:
   - Abrir el archivo `app/config/config.php`.
   - Verificar que las credenciales de base de datos coincidan con tu entorno local:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'eventhub_db');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     ```


## Estructura del Proyecto

```
/
├── app/
│   ├── business/      # Lógica de negocio
│   ├── config/        # Archivos de configuración
│   ├── data/          # Acceso a datos y modelos
│   ├── middleware/    # Middlewares de autenticación
│   ├── presentation/  # Vistas y controladores (Pages)
│   └── utils/         # Utilidades generales
├── public/            # Assets públicos (CSS, JS, IMGs)
├── index.php          # Punto de entrada y enrutador
└── eventhub_db.sql    # Script de base de datos
```

## Autor

**Antony Jampol Aquino Rumualdo**

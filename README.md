# CRM Ligero y Gestor de Leads (PHP 8 + MySQL)

Sistema web modular diseñado para operaciones remotas y asistencia virtual, enfocado en registrar prospectos, dar seguimiento por WhatsApp o correo, filtrar oportunidades y exportar información en CSV.

🔗 **Demo en vivo:** https://juanvivas92.rf.gd/crm/login.php  
⚡ **Acceso rápido:** Usa el botón **"Acceso Demo con 1 Clic"** en la pantalla de inicio de sesión para probar el sistema al instante.

## Funcionalidades principales
- **Panel de métricas (KPIs):** Resumen de total de leads, pipeline activo en USD y valor cerrado ganado.
- **Gestión completa (CRUD):** Crear, editar y eliminar prospectos con origen, estado, valor estimado, fecha de próximo seguimiento y notas operativas.
- **Filtros y búsqueda:** Búsqueda por nombre, empresa o correo y filtrado por estado (*Nuevo, Contactado, En seguimiento, Cerrado, Perdido*).
- **Contacto directo por WhatsApp:** Generación de enlace `wa.me` con mensaje inicial prearmado a partir del número registrado.
- **Exportación a CSV:** Descarga de la base de leads lista para análisis o respaldo.
- **Seguridad y arquitectura:** Conexión con PDO y consultas preparadas, escape de salida contra XSS y estructura modular en carpetas (`config`, `includes`, `modules/leads`, `sql`).

## Stack tecnológico
- **Backend:** PHP 8+ con PDO
- **Base de datos:** MySQL
- **Frontend:** HTML5, Bootstrap 5
- **Despliegue:** GitHub + InfinityFree

## Instalación local rápida
1. Clona o descarga el repositorio y copia `config/db.example.php` hacia `config/db.php` con tus credenciales locales de MySQL.
2. Crea la base de datos e importa las tablas y registros de ejemplo desde `sql/database.sql` (en hostings compartidos como InfinityFree, ejecuta directamente las sentencias `CREATE TABLE` e `INSERT` dentro de tu base de datos ya creada).
3. Sirve la carpeta del proyecto en un servidor con soporte para PHP y MySQL.

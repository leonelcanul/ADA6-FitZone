FITZONE - ADA 7 | Proyecto integrador final

ACTUALIZACIÓN DE UN SITIO EXISTENTE
1. Respalda los archivos y exporta la base de datos desde phpMyAdmin.
2. Conserva el config.php que ya funciona en el hosting. No lo reemplaces con el del ZIP.
3. Reemplaza admin.php, vista.php y css/admin.css en sus ubicaciones actuales.
4. No necesitas importar el SQL de nuevo ni borrar registros.
5. Abre el sitio con HTTPS y realiza las pruebas indicadas abajo.

INSTALACIÓN NUEVA
Requisitos: PHP 7.4+ (preferentemente 8.x), PDO MySQL y MySQL/MariaDB.
Crea una base y un usuario MySQL, importa base_datos.sql y configura config.php.
Sube los HTML, PHP de aplicación y carpetas css y js al directorio público.
No subas los README, SQL, .gitignore ni config.ejemplo.php al directorio público.
Correo inicial: admin@fitzone.com
Contraseña inicial: FitZone-55a0f8e263c9
Cambia inmediatamente la contraseña inicial desde el panel.

FUNCIONALIDADES
CRUD de miembros, inicio y cierre de sesión, cambio de contraseña,
búsqueda por nombre o correo, filtros combinables por plan y estado,
contadores generales y número de resultados filtrados.
PHP utiliza PDO, consultas preparadas, tokens CSRF y contraseñas con hash.
El formulario de contacto original no almacena mensajes en MySQL.

PRUEBAS PENDIENTES EN HOSTING
1. Iniciar sesión y registrar un miembro ficticio con correo único.
2. Consultar el listado y buscar por nombre y correo.
3. Filtrar por plan y estado, combinar filtros y limpiar filtros.
4. Editar el miembro y verificar que se guardaron los cambios.
5. Eliminar el miembro de prueba y comprobar que desaparece.
6. Cerrar sesión y comprobar que admin.php redirige al login.
7. Comprobar el diseño en escritorio y móvil.

GITHUB
No subir config.php real ni este README privado. Usar config.ejemplo.php
como referencia. Si ya se publicaron credenciales, cambiarlas y revisar el historial.
No publicar la contraseña inicial; cambiarla en toda instalación activa.

SISTEMA DE GESTION ESCOLAR - PHP, MYSQL, HTML, CSS Y JAVASCRIPT

ESTRUCTURA:
- frontend: pantalla del sistema (index.html), estilos (estilos.css) y funciones del navegador (scripts.js).
- backend: conexión y operaciones PHP para estudiantes, profesores y reporte.
- database: script SQL con SOLO las dos tablas solicitadas.

INSTALACION EN XAMPP:
1. Copie la carpeta Sistema_Gestion_Escolar_Frontend_Backend a C:\xampp\htdocs\
2. Abra XAMPP e inicie Apache y MySQL.
3. Entre a http://localhost/phpmyadmin
4. Importe el archivo database/gestion_escolar.sql
5. Abra en el navegador:
   http://localhost/Sistema_Gestion_Escolar_Frontend_Backend/frontend/

IMPORTANTE:
Si cambia el nombre de la carpeta, use ese mismo nombre en la dirección del navegador.
La conexión predeterminada es usuario root y contraseña vacía. Si su MySQL tiene otra contraseña, edite backend/conexion.php.

FUNCIONES:
- Registrar, consultar, actualizar y eliminar estudiantes.
- Registrar, consultar, actualizar y eliminar profesores.
- Reporte con el total de estudiantes.

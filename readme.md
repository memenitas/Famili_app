# Famili App · Buscador de Actividades Infantiles y Extraescolares

Plataforma web responsive diseñada para centralizar y facilitar la búsqueda de actividades infantiles, talleres y extraescolares en **Vilassar de Mar y la comarca del Maresme**, conectando a las familias con las entidades organizadoras locales.

**Autora:** Romina Lorena Rusconi Uber  
**Ciclo:** CFGS Desenvolupament d'Aplicacions Web (DAW) – Escola Pia  
**Asignatura:** 0616 - Projecte intermodular (Activitat 8 · Iteració V1)

---

## Estado del proyecto (Iteraciones)

- **V1 (09/12/2026) – Planificación y primera versión funcional:** Base de datos relacional en MySQL, estructura modular en PHP con conexión PDO, diseño visual aplicado según el Manual de Estilo, página de inicio dinámica, catálogo con filtros multicriterio (edad, categoría, municipio, precio e inclusión NEE) y ficha detallada de cada actividad.
- **V2 (16/12/2026) – Seguiment i evolució:** Formulario funcional de contacto/solicitud de plaza conectado a `mensajes_contacto`, listado «Mi Selección», registro/inicio de sesión por roles y panel de administración (Backoffice).
- **V3 (23/12/2026) – Validación y versión final:** Integración de mapa interactivo (Leaflet/OpenStreetMap), imágenes dinámicas clickeables por categoría, filtro por rango etario (`0-2`, `3-5`, `6-8`, `9-12`, `12+`), edición completa de actividades desde el panel de administración, validación de formularios en español (`novalidate` + PHP), diseño responsive en todas las páginas (incluyendo navegación móvil visible), auditoría de accesibilidad (WCAG) y pruebas de usuario final.


---

## Tecnologías utilizadas

- **Frontend:** HTML5 semántico, CSS3 (variables personalizadas y diseño responsive mobile-first).
- **Backend:** PHP 8+ con conexión segura a base de datos mediante **PDO** y sentencias preparadas.
- **Base de datos:** MySQL / MariaDB (`famili_app`, modelo normalizado en 3FN con 5 tablas).
- **Entorno local:** XAMPP (Apache + MySQL), VSCodium y Git/GitHub.

---

## Estructura del proyecto

- `assets/css/styles.css` — Hoja de estilos según Manual de Estilo
- `assets/img/` — Recursos gráficos
- `config/db.php` — Configuración y conexión PDO a MySQL
- `database/famili_app.sql` — Script SQL de creación de tablas y datos iniciales
- `includes/header.php` — Cabecera y navegación común
- `includes/footer.php` — Pie de página común
- `public/index.php` — Página de inicio con buscador y destacadas
- `public/catalogo.php` — Catálogo con filtros multicriterio
- `public/detalle.php` — Ficha detallada de cada actividad
- `README.md` — Documentación e instrucciones de ejecución

---

## Instrucciones de instalación y ejecución en local

1. **Clonar o descargar el repositorio** dentro de la carpeta pública del servidor web local (`htdocs` en XAMPP): `git clone https://github.com/memenitas/Famili_app.git`
2. **Iniciar los servicios** **Apache** y **MySQL** desde el panel de control de XAMPP.
3. **Importar la base de datos:** Abrir `http://localhost/phpmyadmin` en el navegador, ir a la pestaña **Importar** (o **SQL**) y ejecutar el archivo `database/famili_app.sql`. Esto creará automáticamente la base de datos `famili_app` con las 5 tablas (`roles`, `usuarios`, `categorias`, `actividades`, `mensajes_contacto`) y los registros de ejemplo.
4. **Verificar credenciales de conexión** en `config/db.php` (configurado por defecto para XAMPP local: usuario `root` y contraseña vacía `""`).
5. **Abrir la aplicación en el navegador:** `http://localhost/famili_app/public/index.php`
   
------------------------

## Novedades Iteración V2
- **Formulario de contacto funcional (`detalle.php`):** Guarda las consultas directamente en la tabla `mensajes_contacto`.
- **Mi Selección (`seleccion.php`):** Gestión de actividades favoritas en sesión (`$_SESSION`) con contador dinámico en cabecera.
- **Autenticación por roles (`login.php`, `registro.php`, `logout.php`):** Registro con contraseñas encriptadas (`password_hash`) y acceso diferenciado (`Administrador` / `Familia`).
- **Panel de Administración (`admin.php`):** Alta y baja de actividades y lectura de consultas recibidas.

### Usuarios de prueba (V2)
- **Administrador:** `admin@famili.app` · Contraseña: `Admin1234`
- **Familia:** `laura.familia@gmail.com` · Contraseña: `Admin1234`

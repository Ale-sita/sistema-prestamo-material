# Préstamo de material · versión 1.3

 Aplicación web para controlar el material que el laboratorio de cómputo presta a los alumnos: quién 
se llevó qué, cuándo y si ya lo devolvió.

 > Proyecto del Submódulo 2 Implementa aplicaciones web · 5AM PRG · CBTIS 200.
 > Equipo: OTS. Historial de versiones en [CHANGELOG.md](CHANGELOG.md).

 ## 1. ¿Qué hace?

 | Clave | Función |
 |-------|---------|
 | RF-01 | Registrar un préstamo con material, matrícula del alumno y fecha. |
 | RF-02 | Mostrar la lista de préstamos, del más reciente al más antiguo. |
 | RF-03 | Buscar por material o por alumno. |
 | RF-04 | Marcar un préstamo como devuelto. |
 | RF-05 | Eliminar un préstamo, pidiendo confirmación. |
 | RF-06 | Pedir usuario y contraseña antes de capturar. |
 | RF-07 | Registrar alumnos y buscar sus préstamos por número de matrícula. |
 | RF-08 | Filtrar préstamos por todos, pendientes o devueltos. |
 | RF-09 | Bloquear un préstamo nuevo cuando el alumno tiene uno pendiente. |
 | RF-10 | Elegir objetos del catálogo y registrar su condición al devolverlos. |
 ## 2. Requisitos

 - XAMPP 8.x con **Apache** y **MySQL/MariaDB** encendidos.
 - PHP **8.0 o superior** con la extensión **pdo_mysql** (la revisa `diagnostico.php`).
 - Un navegador actualizado (Chrome, Edge o Firefox).
 - Visual Studio Code para leer y editar el código.

 ## 3. Instalación paso a paso

 1. Copia la carpeta `prestamos-dev_OTS` (desarrollo) y la carpeta `prestamos_OTS` (producción) a `C:\xampp\htdocs`.
 2. En el panel de XAMPP da **Start** a Apache y a MySQL.
 3. Abre `http://localhost/phpmyadmin` → pestaña **Importar** e importa, **en este orden**, los
archivos de `prestamos-dev_OTS/sql/`:

 | # | Archivo | Qué hace |
 |---|---------|----------|
 | 1 | `estructura.sql` | Crea la base `prestamos` y la tabla `prestamos` con 5 ejemplos. |
 | 2 | `usuarios.sql` | Crea la tabla `usuarios` con el usuario `admin`. |
 | 3 | `alumnos.sql` | Crea la tabla `alumnos` con 8 alumnos de prueba. |
 | 4 | `migracion_1_expandir.sql` | Agrega la matrícula a cada préstamo. |
 | 5 | `migracion_2_cerrar.sql` | Hace obligatoria la matrícula y crea la llave foránea. |
 | 6 | `migracion_3_catalogo_devolucion.sql` | Crea el catálogo de objetos y el campo de condición de devolución. |

 Antes del archivo 5 ejecuta en la pestaña SQL `SELECT * FROM prestamos WHERE matricula IS NULL;` — debe salir **vacío**.
 4. Abre `http://localhost/prestamos-dev_OTS/diagnostico.php`: todas las revisiones deben salir en **verde**.
 5. Entra con usuario **admin** y contraseña **admin123**.

 Si la base ya tiene las migraciones 1 y 2, importa únicamente `migracion_3_catalogo_devolucion.sql`. Haz un respaldo antes de aplicar cambios. Las devoluciones anteriores conservarán la condición sin especificar. La migración 3 se ejecuta una sola vez.

 ## 4. Configuración

 Todo vive en `config.php`. Lo único que cambia entre carpetas es `APP_ENTORNO`.

 | Constante | Desarrollo | Producción | Para qué sirve |
 |-----------|-----------|------------|----------------|
 | `APP_VERSION` | `1.3` | `1.2` | La copia de desarrollo incluye esta versión; producción queda pendiente de despliegue. |
 | `APP_ENTORNO` | `desarrollo` | `produccion` | En producción los errores NO se muestran: van a `logs/errores.log`. |
 | `DB_HOST` | `127.0.0.1` | `127.0.0.1` | Dónde está MySQL. |
 | `DB_NOMBRE` | `prestamos` | `prestamos` | Nombre de la base de datos. |
 | `DB_USUARIO` / `DB_CLAVE` | `root` / vacía | `root` / vacía | Usuario de MySQL (los de XAMPP). |+
 ## 5. Estructura de carpetas

 ```text
 prestamos-dev_OTS/ ← DESARROLLO: aquí se programa y se documenta
 ├── README.md ← este archivo (presentación del proyecto)
 ├── CHANGELOG.md ← historial de cambios por versión
 ├── config.php ← configuración en un solo lugar
 ├── conexion.php ← abre la conexión PDO ($conexion)
 ├── funciones.php ← e(), exigir_sesion(), matricula_valida()
 ├── encabezado.php · pie.php ← parte de arriba y de abajo de cada página
 ├── estilos.css ← diseño de todas las páginas
 ├── index.php ← inicio
 ├── lista.php ← préstamos: ver, buscar, devolver, eliminar
 ├── nuevo.php ← registrar préstamo
 ├── alumnos.php ← registrar alumnos
 ├── objetos.php ← administrar el catálogo
 ├── devolver.php · eliminar.php
 ├── login.php · salir.php ← acceso con sesión
 ├── requerimientos.php · diagnostico.php
 ├── info.php ← SOLO en desarrollo (nunca en producción)
 ├── logs/ ← errores.log
 └── sql/ ← guiones de la base de datos
 prestamos_OTS/ ← PRODUCCIÓN: lo que se ejecuta (sin info.php ni documentos)
 ``` +
 ## 6. Base de datos

 | Tabla | Columnas | Notas |
 |-------|----------|-------|
 | `alumnos` | matricula CHAR(14) **PK**, nombre, grupo | Un renglón por alumno. |
 | `prestamos` | id **PK**, material, matricula **FK**, fecha, estado, condicion_devolucion | `matricula` debe existir en `alumnos`; la condición se guarda al devolver. |
 | `objetos` | id **PK**, nombre **UNIQUE**, activo | Los objetos archivados dejan de ofrecerse para nuevos préstamos. |
 | `usuarios` | id **PK**, usuario UNIQUE, clave | La clave se guarda con `password_hash()`. |
 ## 7. Decisiones técnicas

 | Decisión | Por qué |
 |----------|---------|
 | Consultas preparadas (`prepare` + `execute`) | El dato viaja separado de la instrucción SQL: evita la inyección de SQL. |
 | `e()` en cada `echo` de un dato del usuario | Evita que el navegador ejecute etiquetas escritas por el usuario (XSS). |
 | `exigir_sesion()` en cada pantalla que captura o modifica | Nadie entra a capturar escribiendo la dirección. |
 | Eliminar solo por POST y revisar `rowCount()` | Un enlace no puede borrar sin confirmar y el aviso dice la verdad. |
 | Contraseñas con `password_hash()` / `password_verify()` | Ni quien lee la base puede ver la
contraseña. |
 | Matrícula `CHAR(14)` como llave | Puede empezar con 0, no se suma y no cabe en un INT. |
| Bloqueo por préstamo pendiente | Un alumno debe devolver el objeto antes de registrar otro préstamo. |
 | Búsqueda exacta si son 14 dígitos | Usa el índice: sigue rápida aunque la base crezca durante años. |
 | Errores ocultos en producción | El visitante no ve rutas ni nombres de archivos; el equipo lee `logs/errores.log`. |
 | Producción sin `info.php`, `README.md` ni `CHANGELOG.md` | En el servidor solo va lo que la
aplicación necesita para funcionar. |

 ## 8. Pruebas

 33 casos de prueba (CP-01 a CP-33) ejecutados en la versión 1.1 con resultado **Aprobado**. Después de documentar (1.2) se repitió la prueba rápida de la sección Comprobación de la práctica D1.

 ## 9. Cómo leer el código

 - Cada archivo empieza con un **encabezado** `/** ... */` que dice qué hace, qué recibe y desde qué versión existe (`@since`).
 - Cada página PHP tiene 5 secciones: `SECCIÓN 1 · CONFIGURACIÓN`, `2 · DATOS`, `3 · ENCABEZADO`, `4 · CONTENIDO`, `5 · PIE`.
 - Busca **AJUSTE** en VS Code (`Ctrl + Shift + F`) para ver cada punto que se corrigió, con su
problema y su solución.
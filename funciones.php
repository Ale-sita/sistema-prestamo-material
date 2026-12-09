<?php
/**
 * funciones.php · Funciones propias que usan varias páginas.
 *
 * Cada página lo carga con: require 'funciones.php';
* Aquí viven las tareas que se repiten: mostrar texto seguro,
 * proteger pantallas y validar la matrícula.
 *
 * @package PrestamoMaterial
 * @author Equipo IAJO · 5AM PRG · CBTIS 200
 * @version 1.2
 * @since 0.7
 */
 // ===== SECCIÓN 1 · MOSTRAR TEXTO SEGURO (paso 7) =====
 /**
 * Prepara un texto para mostrarlo en la página sin que el navegador lo ejecute.
 *
 * Convierte los caracteres < > " ' & en su forma de texto (&lt; &gt; ...).
 * Se usa en CADA echo de un dato que escribió el usuario.
*
 * AJUSTE v0.7 · Paso 7 (experimento del material <b>Hola</b>)
 * Problema: el material <b>Hola</b> salía en negritas: el navegador
 * obedecía las etiquetas que escribió el usuario (riesgo XSS).
 * Solución: htmlspecialchars() las convierte en texto y se ven tal cual.
 *
 * @param mixed $texto Lo que se va a mostrar (texto o número).
 * @return string El mismo texto, seguro para ponerlo en HTML.
 */
 function e($texto)
 {
 return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
 }

 // ===== SECCIÓN 2 · PROTEGER PANTALLAS (paso 9) =====
 /**
 * Detiene la página si nadie ha iniciado sesión y lo manda a login.php.
 *
 * Se llama al inicio de cada pantalla que captura o modifica datos.
 *
 * * AJUSTE v1.0 · Paso 9 (lo comprueba el caso CP-16)
 * Problema: sin esta revisión, nuevo.php se abre escribiendo su
 * dirección, sin usuario ni contraseña.
 * Solución: si $_SESSION['usuario'] no existe, header() redirige y
 * exit detiene la página antes de mostrar o guardar algo.
 *
 * @return void No devuelve nada: deja pasar o detiene la página.
 */
 function exigir_sesion()
 {
 if (!isset($_SESSION['usuario'])) {
 header('Location: login.php');
exit;
 }
 }
 // ===== SECCIÓN 3 · VALIDACIONES (mantenimiento v1.1) =====
/**
 * Dice si un texto tiene la forma de una matrícula: 14 dígitos exactos.
 *
 * Solo revisa la FORMA. Si el alumno existe lo revisa la base de datos
 * (consulta en nuevo.php y llave foránea fk_prestamo_alumno).
 *
 * AJUSTE v1.1 · SC-01
 * Problema: el alumno se escribía a mano y un error de dedo
 * (Hernandes) lo convertía en otra persona.
 * Solución: cada alumno se identifica con su matrícula; esta función
 * rechaza las que tienen otra longitud, letras o espacios.
 *
 * @param string $texto Lo que escribió el usuario, por ejemplo '24313061200101'.
 * @return bool true si son 14 caracteres y todos son dígitos; si no, false.
 */
 function matricula_valida($texto)
 {
 return strlen($texto) == 14 && ctype_digit($texto);
 }
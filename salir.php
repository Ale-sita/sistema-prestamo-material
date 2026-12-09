<?php
/**
 * salir.php · Cierra la sesión y regresa a la pantalla de acceso.
 *
 * No tiene pantalla propia: destruye los datos de la sesión activa y
 * redirige automáticamente a login.php.
 *
 * @package PrestamoMaterial
 * @author  Equipo ___ · 5AM PRG · CBTIS 200
 * @version 1.2
 * @since   1.0
 */
 // ===== SECCIÓN 1 · CONFIGURACIÓN =====
 require 'config.php'; // inicia la sesión para poder cerrarla

 // ===== SECCIÓN 2 · DATOS: CERRAR LA SESIÓN =====
 session_destroy(); // el servidor «olvida» quién había entrado
 header('Location: login.php');
 exit;
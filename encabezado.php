<?php
/**
 * encabezado.php · La parte de ARRIBA de todas las páginas.
 *
 * La página que lo incluye crea $titulo antes; contiene la etiqueta head,
 * la barra de menú de navegación y la apertura de <main>.
 *
 * @package PrestamoMaterial
 * @author  Equipo ___ · 5AM PRG · CBTIS 200
 * @version 1.2
 * @since   0.4
 */
 // ===== SECCIÓN 1 · INICIO DEL DOCUMENTO Y HEAD =====
 require_once 'funciones.php'; // paso 9: e() para mostrar el usuario
 ?>
 <!DOCTYPE html>
 <html lang="es">
 <head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <!-- El texto de la pestaña cambia en cada página gracias a $titulo -->
 <title><?php echo $titulo; ?> · <?php echo APP_NOMBRE; ?></title>
 <!-- Una sola hoja de estilos para todas las páginas -->
 <link rel="stylesheet" href="estilos.css?v=<?php echo filemtime('estilos.css'); ?>">
 </head>
 <body>

 <!-- ===== SECCIÓN 2 · MENÚ (un enlace por página) ===== -->
 <nav>
 <strong><?php echo APP_NOMBRE; ?></strong>
 <a href="index.php">Inicio</a>
 <a href="lista.php">Préstamos</a>
 <a href="nuevo.php">Nuevo préstamo</a>
 <a href="alumnos.php">Alumnos</a>
 <a href="objetos.php">Catálogo</a>
 <a href="requerimientos.php">Requerimientos</a>
 <a href="diagnostico.php">Diagnóstico</a>
 <?php // Paso 9: si alguien inició sesión, se muestra quién es y el enlace Salir
 if (isset($_SESSION['usuario'])) { ?>
 <span class="usuario">Usuario: <?php echo e($_SESSION['usuario']); ?></span>
 <a href="salir.php">Salir</a>
 <?php } else { ?>
 <a href="login.php" class="usuario">Entrar</a>
 <?php } ?>
 </nav>

 <!-- ===== SECCIÓN 3 · INICIO DEL CONTENIDO (se cierra en pie.php) ===== -->
 <main>
<?php
require 'config.php';
require 'conexion.php';

$resumen = $conexion->query(
    "SELECT COUNT(*) AS total,
            SUM(CASE WHEN estado = 'prestado' THEN 1 ELSE 0 END) AS pendientes,
            SUM(CASE WHEN estado = 'devuelto' THEN 1 ELSE 0 END) AS devueltos
     FROM prestamos"
)->fetch();

$titulo = 'Inicio';
require 'encabezado.php';
?>
<h1>Control de préstamos</h1>
<p class="intro">Consulta el material prestado, registra devoluciones y administra el catálogo.</p>

<section class="stats" aria-label="Resumen de préstamos">
    <a class="stat" href="lista.php?estado=todos"><span>Todos los préstamos</span><strong><?php echo e($resumen['total'] ?? 0); ?></strong></a>
    <a class="stat" href="lista.php?estado=prestado"><span>Pendientes</span><strong><?php echo e($resumen['pendientes'] ?? 0); ?></strong></a>
    <a class="stat" href="lista.php?estado=devuelto"><span>Devueltos</span><strong><?php echo e($resumen['devueltos'] ?? 0); ?></strong></a>
</section>

<section class="panel">
    <h2>Accesos rápidos</h2>
    <p><a class="boton" href="nuevo.php">Registrar préstamo</a>
       <a class="boton secundario" href="objetos.php">Administrar catálogo</a></p>
</section>
<?php require 'pie.php'; ?>

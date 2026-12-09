<?php
require 'config.php';
require 'conexion.php';
require 'funciones.php';
exigir_sesion();

$busca = trim($_GET['busca'] ?? '');
$estado = $_GET['estado'] ?? 'todos';
if (!in_array($estado, ['todos', 'prestado', 'devuelto'], true)) {
    $estado = 'todos';
}

$condiciones = [];
$parametros = [];
if ($estado !== 'todos') {
    $condiciones[] = 'p.estado = ?';
    $parametros[] = $estado;
}
if ($busca !== '') {
    if (matricula_valida($busca)) {
        $condiciones[] = 'p.matricula = ?';
        $parametros[] = $busca;
    } else {
        $condiciones[] = '(p.material LIKE ? OR a.nombre LIKE ?)';
        $parametros[] = '%' . $busca . '%';
        $parametros[] = '%' . $busca . '%';
    }
}
$sql = 'SELECT p.*, a.nombre, a.grupo FROM prestamos p JOIN alumnos a ON a.matricula = p.matricula';
if ($condiciones) {
    $sql .= ' WHERE ' . implode(' AND ', $condiciones);
}
$sql .= ' ORDER BY p.id DESC';
$consulta = $conexion->prepare($sql);
$consulta->execute($parametros);
$prestamos = $consulta->fetchAll();

$resumen = $conexion->query(
    "SELECT COUNT(*) AS total,
            SUM(CASE WHEN estado = 'prestado' THEN 1 ELSE 0 END) AS pendientes,
            SUM(CASE WHEN estado = 'devuelto' THEN 1 ELSE 0 END) AS devueltos
     FROM prestamos"
)->fetch();

$avisos = [
    'registrado' => 'Préstamo registrado.',
    'devuelto' => 'Préstamo marcado como devuelto.',
    'eliminado' => 'Préstamo eliminado.',
    'noexiste' => 'Ese préstamo no existe.',
];
$aviso = $_GET['aviso'] ?? '';
$titulo = 'Préstamos';
require 'encabezado.php';
?>
<h1>Préstamos</h1>
<p class="intro">Filtra el historial, consulta su estado y registra las devoluciones.</p>

<?php if (isset($avisos[$aviso])) { ?><p class="ok"><?php echo e($avisos[$aviso]); ?></p><?php } ?>

<section class="stats" aria-label="Resumen de préstamos">
    <a class="stat" href="lista.php?estado=todos"><span>Todos</span><strong><?php echo e($resumen['total'] ?? 0); ?></strong></a>
    <a class="stat" href="lista.php?estado=prestado"><span>Pendientes</span><strong><?php echo e($resumen['pendientes'] ?? 0); ?></strong></a>
    <a class="stat" href="lista.php?estado=devuelto"><span>Devueltos</span><strong><?php echo e($resumen['devueltos'] ?? 0); ?></strong></a>
</section>

<div class="filtros" aria-label="Filtrar préstamos">
    <a class="<?php echo $estado === 'todos' ? 'activo' : ''; ?>" href="lista.php?estado=todos">Todos</a>
    <a class="<?php echo $estado === 'prestado' ? 'activo' : ''; ?>" href="lista.php?estado=prestado">Pendientes</a>
    <a class="<?php echo $estado === 'devuelto' ? 'activo' : ''; ?>" href="lista.php?estado=devuelto">Devueltos</a>
</div>

<form method="get" action="lista.php" class="buscador">
    <input type="hidden" name="estado" value="<?php echo e($estado); ?>">
    <input type="search" name="busca" placeholder="Material, alumno o matrícula" value="<?php echo e($busca); ?>">
    <button type="submit">Buscar</button>
    <?php if ($busca !== '') { ?><a class="boton secundario" href="lista.php?estado=<?php echo e($estado); ?>">Limpiar</a><?php } ?>
</form>

<p class="muted"><?php echo count($prestamos); ?> resultado(s).</p>
<?php if (!$prestamos) { ?>
    <p class="panel">No hay préstamos que coincidan con el filtro.</p>
<?php } else { ?>
<div class="tabla">
    <table>
        <thead><tr>
            <th>#</th><th>Objeto</th><th>Alumno</th><th>Matrícula</th><th>Grupo</th>
            <th>Fecha</th><th>Estado</th><th>Condición al devolver</th><th>Acciones</th>
        </tr></thead>
        <tbody>
        <?php foreach ($prestamos as $prestamo) { ?>
            <tr>
                <td><?php echo e($prestamo['id']); ?></td>
                <td><?php echo e($prestamo['material']); ?></td>
                <td><?php echo e($prestamo['nombre']); ?></td>
                <td><?php echo e($prestamo['matricula']); ?></td>
                <td><?php echo e($prestamo['grupo']); ?></td>
                <td><?php echo e($prestamo['fecha']); ?></td>
                <td class="<?php echo e($prestamo['estado']); ?>"><?php echo $prestamo['estado'] === 'prestado' ? 'Pendiente' : 'Devuelto'; ?></td>
                <td class="<?php echo $prestamo['condicion_devolucion'] === 'malo' ? 'condicion-malo' : 'condicion-bueno'; ?>">
                    <?php
                    if ($prestamo['condicion_devolucion'] === 'bueno') {
                        echo 'Buen estado';
                    } elseif ($prestamo['condicion_devolucion'] === 'malo') {
                        echo 'Mal estado';
                    } else {
                        echo '—';
                    }
                    ?>
                </td>
                <td class="acciones">
                    <?php if ($prestamo['estado'] === 'prestado') { ?>
                        <a class="boton" href="devolver.php?id=<?php echo e($prestamo['id']); ?>">Devolver</a>
                    <?php } ?>
                    <a href="eliminar.php?id=<?php echo e($prestamo['id']); ?>">Eliminar</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
<?php } ?>
<?php require 'pie.php'; ?>

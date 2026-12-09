<?php
/**
 * alumnos.php · Registra alumnos con su matrícula y los lista (RF-07).
 *
 * Recibe: POST 'matricula', 'nombre' y 'grupo' para dar de alta un alumno.
 * Usa las tablas: alumnos y prestamos.
 *
 * @package PrestamoMaterial
 * @author  Equipo ___ · 5AM PRG · CBTIS 200
 * @version 1.2
 * @since   1.1
 */
// ===== SECCIÓN 1 · CONFIGURACIÓN Y CONEXIÓN =====
require 'config.php';
require 'conexion.php';
require 'funciones.php'; // e(), exigir_sesion() y matricula_valida()
exigir_sesion();

// ===== SECCIÓN 2 · DATOS: REGISTRAR Y LISTAR =====
$matricula = '';
$nombre = '';
$grupo = '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $matricula = trim($_POST['matricula'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $grupo = trim($_POST['grupo'] ?? '');

    // Reglas de la pantalla Requerimientos
    if ($matricula == '') {
        $errores[] = 'La matrícula es obligatoria.';
    } elseif (!matricula_valida($matricula)) {
        $errores[] = 'La matrícula debe tener exactamente 14 dígitos.';
    } else {
        // ¿Ya existe? COUNT(*) dice cuántos alumnos tienen esa matrícula
        $sql = $conexion->prepare('SELECT COUNT(*) FROM alumnos WHERE matricula = ?');
        $sql->execute([$matricula]);
        if ($sql->fetchColumn() > 0) {
            $errores[] = 'Ya existe un alumno con esa matrícula.';
        }
    }

    if ($nombre == '') {
        $errores[] = 'El nombre es obligatorio.';
    } elseif (mb_strlen($nombre) > 80) {
        $errores[] = 'El nombre no debe pasar de 80 caracteres.';
    }

    if ($grupo == '') {
        $errores[] = 'El grupo es obligatorio.';
    } elseif (mb_strlen($grupo) > 10) {
        $errores[] = 'El grupo no debe pasar de 10 caracteres.';
    }

    if (count($errores) == 0) {
        $sql = $conexion->prepare('INSERT INTO alumnos (matricula, nombre, grupo) VALUES (?, ?, ?)');
        $sql->execute([$matricula, $nombre, $grupo]);
        header('Location: alumnos.php?aviso=registrado');
        exit;
    }
}

// La lista: total de préstamos y préstamos pendientes por alumno.
// LEFT JOIN conserva también a los alumnos que todavía no tienen préstamos (0).
$alumnos = $conexion->query(
    "SELECT a.matricula, a.nombre, a.grupo, COUNT(p.id) AS total,
            SUM(CASE WHEN p.estado = 'prestado' THEN 1 ELSE 0 END) AS pendientes
     FROM alumnos a LEFT JOIN prestamos p ON p.matricula = a.matricula
     GROUP BY a.matricula, a.nombre, a.grupo
     ORDER BY a.nombre"
)->fetchAll();

$aviso = $_GET['aviso'] ?? '';

// ===== SECCIÓN 3 · ENCABEZADO =====
$titulo = 'Alumnos';
require 'encabezado.php';
?>
<!-- ===== SECCIÓN 4 · CONTENIDO DE LA PÁGINA ===== -->
<h1>Alumnos</h1>

<?php if ($aviso == 'registrado') { ?>
    <p class="ok">Alumno registrado.</p>
<?php } ?>

<?php if (count($errores) > 0) { ?>
    <div class="error">
        <p>No se guardó. Revisa lo siguiente:</p>
        <ul>
            <?php foreach ($errores as $error) { ?>
                <li><?php echo e($error); ?></li>
            <?php } ?>
        </ul>
    </div>
<?php } ?>

<h2>Registrar alumno</h2>
<form method="post" action="alumnos.php" class="formulario">
    <label>Matrícula (14 dígitos)
        <input type="text" name="matricula" inputmode="numeric" value="<?php echo e($matricula); ?>">
    </label>
    <label>Nombre
        <input type="text" name="nombre" value="<?php echo e($nombre); ?>">
    </label>
    <label>Grupo
        <input type="text" name="grupo" value="<?php echo e($grupo); ?>">
    </label>
    <button type="submit">Registrar alumno</button>
</form>

<h2>Alumnos registrados</h2>
<p><?php echo count($alumnos); ?> alumno(s).</p>
<div class="tabla">
    <table>
        <tr><th>Matrícula</th><th>Nombre</th><th>Grupo</th><th>Préstamos</th><th>Adeudo</th></tr>
        <?php foreach ($alumnos as $alumno) { ?>
            <tr>
                <td><?php echo e($alumno['matricula']); ?></td>
                <td><?php echo e($alumno['nombre']); ?></td>
                <td><?php echo e($alumno['grupo']); ?></td>
                <!-- El enlace busca en la lista por matrícula (búsqueda exacta) -->
                <td><a href="lista.php?busca=<?php echo e($alumno['matricula']); ?>"><?php echo e($alumno['total']); ?> · ver</a></td>
                <td class="<?php echo (int) $alumno['pendientes'] > 0 ? 'prestado' : 'devuelto'; ?>">
                    <?php echo (int) $alumno['pendientes'] > 0 ? 'Sí · ' . e($alumno['pendientes']) . ' pendiente(s)' : 'No'; ?>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

<!-- ===== SECCIÓN 5 · PIE ===== -->
<?php require 'pie.php'; ?>
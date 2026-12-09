<?php
require 'config.php';
require 'conexion.php';
require 'funciones.php';
exigir_sesion();

$material = '';
$matricula = trim($_GET['matricula'] ?? '');
$fecha = date('Y-m-d');
$errores = [];
$bloqueado = false;
$objetos = $conexion->query('SELECT nombre FROM objetos WHERE activo = 1 ORDER BY nombre')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $material = trim($_POST['material'] ?? '');
    $matricula = trim($_POST['matricula'] ?? '');
    $fecha = trim($_POST['fecha'] ?? '');

    if ($material === '') {
        $errores[] = 'Selecciona un objeto del catálogo.';
    } elseif (mb_strlen($material) > 80) {
        $errores[] = 'El objeto no debe pasar de 80 caracteres.';
    } else {
        $sql = $conexion->prepare('SELECT COUNT(*) FROM objetos WHERE nombre = ? AND activo = 1');
        $sql->execute([$material]);
        if ((int) $sql->fetchColumn() === 0) {
            $errores[] = 'El objeto no está disponible en el catálogo.';
        }
    }

    if ($matricula === '') {
        $errores[] = 'La matrícula es obligatoria.';
    } elseif (!matricula_valida($matricula)) {
        $errores[] = 'La matrícula debe tener exactamente 14 dígitos.';
    } else {
        $sql = $conexion->prepare('SELECT COUNT(*) FROM alumnos WHERE matricula = ?');
        $sql->execute([$matricula]);
        if ((int) $sql->fetchColumn() === 0) {
            $errores[] = 'No hay ningún alumno con esa matrícula. Regístralo primero en Alumnos.';
        }
    }

    if ($fecha === '') {
        $errores[] = 'La fecha es obligatoria.';
    } else {
        $partes = explode('-', $fecha);
        if (count($partes) !== 3 || !checkdate((int) $partes[1], (int) $partes[2], (int) $partes[0])) {
            $errores[] = 'La fecha no es válida.';
        }
    }

    if (!$errores) {
        $conexion->beginTransaction();
        try {
            // Serializa las altas del mismo alumno para no permitir adeudos simultáneos.
            $sql = $conexion->prepare('SELECT matricula FROM alumnos WHERE matricula = ? FOR UPDATE');
            $sql->execute([$matricula]);
            if (!$sql->fetch()) {
                $errores[] = 'El alumno ya no está registrado.';
            } else {
                $sql = $conexion->prepare("SELECT COUNT(*) FROM prestamos WHERE matricula = ? AND estado = 'prestado'");
                $sql->execute([$matricula]);
                if ((int) $sql->fetchColumn() > 0) {
                    $errores[] = 'Préstamo bloqueado: el alumno tiene un préstamo pendiente. Registra primero su devolución.';
                    $bloqueado = true;
                } else {
                    $sql = $conexion->prepare(
                        'INSERT INTO prestamos (material, matricula, fecha) VALUES (?, ?, ?)'
                    );
                    $sql->execute([$material, $matricula, $fecha]);
                }
            }

            if ($errores) {
                $conexion->rollBack();
            } else {
                $conexion->commit();
                header('Location: lista.php?aviso=registrado');
                exit;
            }
        } catch (Throwable $error) {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }
            throw $error;
        }
    }
}

$titulo = 'Nuevo préstamo';
require 'encabezado.php';
?>
<h1>Registrar préstamo</h1>
<p class="intro">El alumno debe estar registrado y no tener préstamos pendientes.</p>

<?php if ($errores) { ?>
    <div class="<?php echo $bloqueado ? 'aviso' : 'error'; ?>">
        <p>No se pudo registrar el préstamo:</p>
        <ul><?php foreach ($errores as $error) { ?><li><?php echo e($error); ?></li><?php } ?></ul>
    </div>
<?php } ?>

<?php if (!$objetos) { ?>
    <p class="aviso">El catálogo no tiene objetos activos. <a href="objetos.php">Agrega un objeto</a> antes de registrar préstamos.</p>
<?php } ?>

<form method="post" action="nuevo.php" class="formulario">
    <label>Objeto del catálogo
        <select name="material">
            <option value="">Selecciona un objeto</option>
            <?php foreach ($objetos as $objeto) { ?>
                <option value="<?php echo e($objeto['nombre']); ?>" <?php echo $material === $objeto['nombre'] ? 'selected' : ''; ?>>
                    <?php echo e($objeto['nombre']); ?>
                </option>
            <?php } ?>
        </select>
    </label>
    <label>Matrícula del alumno (14 dígitos)
        <input type="text" name="matricula" inputmode="numeric" maxlength="14" value="<?php echo e($matricula); ?>">
    </label>
    <label>Fecha del préstamo
        <input type="date" name="fecha" value="<?php echo e($fecha); ?>">
    </label>
    <div><button type="submit" <?php echo !$objetos ? 'disabled' : ''; ?>>Registrar préstamo</button>
        <a class="boton secundario" href="lista.php">Cancelar</a></div>
</form>
<p class="nota">¿El alumno no aparece? Regístralo en <a href="alumnos.php">Alumnos</a>.</p>
<?php require 'pie.php'; ?>

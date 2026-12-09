<?php
require 'config.php';
require 'conexion.php';
require 'funciones.php';
exigir_sesion();

$nombre = '';
$errores = [];
$aviso = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'alternar') {
        $id = (int) ($_POST['id'] ?? 0);
        $activo = (int) ($_POST['activo'] ?? -1);
        if ($id < 1 || !in_array($activo, [0, 1], true)) {
            $errores[] = 'No se pudo actualizar el objeto.';
        } else {
            $sql = $conexion->prepare('UPDATE objetos SET activo = ? WHERE id = ?');
            $sql->execute([$activo, $id]);
            if ($sql->rowCount() > 0) {
                header('Location: objetos.php?aviso=actualizado');
                exit;
            }
            $aviso = 'El objeto ya tenía ese estado o no existe.';
        }
    } elseif ($accion === 'crear') {
        $nombre = trim($_POST['nombre'] ?? '');
        if ($nombre === '') {
            $errores[] = 'El nombre del objeto es obligatorio.';
        } elseif (mb_strlen($nombre) > 80) {
            $errores[] = 'El nombre no debe pasar de 80 caracteres.';
        } else {
            $sql = $conexion->prepare('SELECT COUNT(*) FROM objetos WHERE nombre = ?');
            $sql->execute([$nombre]);
            if ((int) $sql->fetchColumn() > 0) {
                $errores[] = 'Ya existe un objeto con ese nombre.';
            } else {
                try {
                    $sql = $conexion->prepare('INSERT INTO objetos (nombre) VALUES (?)');
                    $sql->execute([$nombre]);
                    header('Location: objetos.php?aviso=registrado');
                    exit;
                } catch (PDOException $error) {
                    if ($error->getCode() !== '23000') {
                        throw $error;
                    }
                    $errores[] = 'Ya existe un objeto con ese nombre.';
                }
            }
        }
    } else {
        $errores[] = 'La acción solicitada no es válida.';
    }
}

$objetos = $conexion->query('SELECT id, nombre, activo FROM objetos ORDER BY activo DESC, nombre')->fetchAll();
$avisoGet = $_GET['aviso'] ?? '';
$titulo = 'Catálogo de objetos';
require 'encabezado.php';
?>
<h1>Catálogo de objetos</h1>
<p class="intro">Agrega objetos disponibles para préstamo. Los que se archivan dejan de aparecer en el formulario de préstamo, pero permanecen en el historial.</p>

<?php if ($avisoGet === 'registrado') { ?><p class="ok">Objeto agregado al catálogo.</p><?php } ?>
<?php if ($avisoGet === 'actualizado') { ?><p class="ok">Estado del objeto actualizado.</p><?php } ?>
<?php if ($aviso !== '') { ?><p class="aviso"><?php echo e($aviso); ?></p><?php } ?>
<?php if ($errores) { ?>
    <div class="error"><ul><?php foreach ($errores as $error) { ?><li><?php echo e($error); ?></li><?php } ?></ul></div>
<?php } ?>

<h2>Agregar objeto</h2>
<form method="post" action="objetos.php" class="formulario">
    <input type="hidden" name="accion" value="crear">
    <label>Nombre del objeto
        <input type="text" name="nombre" maxlength="80" value="<?php echo e($nombre); ?>">
    </label>
    <button type="submit">Agregar al catálogo</button>
</form>

<h2>Objetos registrados</h2>
<?php if (!$objetos) { ?>
    <p class="panel">Aún no hay objetos en el catálogo.</p>
<?php } else { ?>
<div class="tabla">
    <table>
        <thead><tr><th>Objeto</th><th>Estado</th><th>Acción</th></tr></thead>
        <tbody>
        <?php foreach ($objetos as $objeto) { ?>
            <tr>
                <td><?php echo e($objeto['nombre']); ?></td>
                <td><?php echo $objeto['activo'] ? 'Disponible' : 'Archivado'; ?></td>
                <td>
                    <form method="post" action="objetos.php">
                        <input type="hidden" name="accion" value="alternar">
                        <input type="hidden" name="id" value="<?php echo e($objeto['id']); ?>">
                        <input type="hidden" name="activo" value="<?php echo $objeto['activo'] ? 0 : 1; ?>">
                        <button class="secundario" type="submit"><?php echo $objeto['activo'] ? 'Archivar' : 'Reactivar'; ?></button>
                    </form>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
<?php } ?>
<?php require 'pie.php'; ?>

<?php
require 'config.php';
require 'conexion.php';
require 'funciones.php';
exigir_sesion();

$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$errores = [];
$condicion = $_POST['condicion'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!in_array($condicion, ['bueno', 'malo'], true)) {
        $errores[] = 'Selecciona si el objeto regresó en buen o mal estado.';
    } else {
        $sql = $conexion->prepare(
            "UPDATE prestamos SET estado = 'devuelto', condicion_devolucion = ?
             WHERE id = ? AND estado = 'prestado'"
        );
        $sql->execute([$condicion, $id]);
        if ($sql->rowCount() > 0) {
            header('Location: lista.php?aviso=devuelto');
            exit;
        }
        $errores[] = 'El préstamo ya fue devuelto o no existe.';
    }
}

$sql = $conexion->prepare(
    'SELECT p.id, p.material, p.fecha, a.nombre, a.matricula
     FROM prestamos p JOIN alumnos a ON a.matricula = p.matricula
     WHERE p.id = ? AND p.estado = ?'
);
$sql->execute([$id, 'prestado']);
$prestamo = $sql->fetch();
if (!$prestamo) {
    header('Location: lista.php?aviso=noexiste');
    exit;
}

$titulo = 'Registrar devolución';
require 'encabezado.php';
?>
<h1>Registrar devolución</h1>
<p class="intro">Confirma la condición del objeto para completar la devolución.</p>

<?php if ($errores) { ?>
    <div class="error"><ul><?php foreach ($errores as $error) { ?><li><?php echo e($error); ?></li><?php } ?></ul></div>
<?php } ?>

<section class="panel">
    <p><strong>Objeto:</strong> <?php echo e($prestamo['material']); ?></p>
    <p><strong>Alumno:</strong> <?php echo e($prestamo['nombre']); ?> · <?php echo e($prestamo['matricula']); ?></p>
    <p><strong>Fecha del préstamo:</strong> <?php echo e($prestamo['fecha']); ?></p>
</section>

<form method="post" action="devolver.php" class="formulario">
    <input type="hidden" name="id" value="<?php echo e($prestamo['id']); ?>">
    <fieldset>
        <legend>¿En qué estado regresó?</legend>
        <div class="opciones">
            <label><input type="radio" name="condicion" value="bueno" <?php echo $condicion === 'bueno' ? 'checked' : ''; ?>> Buen estado</label>
            <label><input type="radio" name="condicion" value="malo" <?php echo $condicion === 'malo' ? 'checked' : ''; ?>> Mal estado</label>
        </div>
    </fieldset>
    <div><button type="submit">Confirmar devolución</button>
        <a class="boton secundario" href="lista.php">Cancelar</a></div>
</form>
<?php require 'pie.php'; ?>

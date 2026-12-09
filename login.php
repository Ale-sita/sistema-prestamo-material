<?php
/**
 * login.php · Acceso con usuario y contraseña (RF-06).
 *
 * Recibe: POST 'usuario' y 'clave' para validar credenciales e iniciar sesión.
 * Usa la tabla: usuarios.
 *
 * @package PrestamoMaterial
 * @author  Equipo ___ · 5AM PRG · CBTIS 200
 * @version 1.2
 * @since   1.0
 */
 // ===== SECCIÓN 1 · CONFIGURACIÓN Y CONEXIÓN =====
 require 'config.php'; // aquí se inicia la sesión (session_start)
 require 'conexion.php';
 require 'funciones.php';

 // ===== SECCIÓN 2 · DATOS: REVISAR USUARIO Y CONTRASEÑA =====
 $usuario = '';
 $error = '';

 if ($_SERVER['REQUEST_METHOD'] == 'POST') {
 $usuario = trim($_POST['usuario'] ?? '');
 $clave = $_POST['clave'] ?? '';

 // Se busca al usuario por su nombre (consulta preparada)
 $sql = $conexion->prepare('SELECT * FROM usuarios WHERE usuario = ?');
 $sql->execute([$usuario]);
 $fila = $sql->fetch(); // la fila del usuario, o false si no existe

 // La contraseña NO se guarda tal cual: se guarda un «resumen» cifrado.
 // password_verify() compara lo que se escribió con ese resumen.
 if ($fila && password_verify($clave, $fila['clave'])) {
 $_SESSION['usuario'] = $fila['usuario']; // el servidor ya «recuerda» quién es
 header('Location: lista.php');
 exit;
 }
 $error = 'Usuario o contraseña incorrectos.';
 }

 // ===== SECCIÓN 3 · ENCABEZADO =====
 $titulo = 'Acceso';
 require 'encabezado.php';
 ?>
 <!-- ===== SECCIÓN 4 · CONTENIDO DE LA PÁGINA ===== -->
 <h1>Acceso</h1>

 <?php if ($error != '') { ?>
 <p class="error"><?php echo e($error); ?></p>
 <?php } ?>

 <form method="post" action="login.php" class="formulario">
 <label>Usuario
 <input type="text" name="usuario" value="<?php echo e($usuario); ?>">
 </label>
 <label>Contraseña
 <!-- type="password" muestra puntos en lugar de las letras -->
 <input type="password" name="clave">
 </label>
 <button type="submit">Entrar</button>
 </form>

 <!-- ===== SECCIÓN 5 · PIE ===== -->
 <?php require 'pie.php'; ?>
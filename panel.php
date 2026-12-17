<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';
if (!isset($_SESSION['usuario_id'])) { header('Location: login.php'); exit; }
$stmt = $conexion->prepare('SELECT id, nombre, apellido, dni, email, rol, creado_en FROM usuarios WHERE id = :id AND archivado_en IS NULL');
$stmt->execute(['id'=>$_SESSION['usuario_id']]);
$usuario = $stmt->fetch();
if (!$usuario) { session_destroy(); header('Location: login.php'); exit; }
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Mi cuenta</title><link rel="stylesheet" href="css/estilos.css"></head><body>
<header class="encabezado"><a class="marca" href="index.php">DIOR <span>BEAUTY</span></a><nav><a href="index.php">Catálogo</a><a href="cerrar_sesion.php">Cerrar sesión</a></nav></header>
<main class="formulario"><h1>Mi cuenta</h1><p>Hola, <?= escapar($usuario['nombre']) ?>.</p>
<p><b>Nombre:</b> <?= escapar($usuario['nombre']) ?></p><p><b>Apellido:</b> <?= escapar($usuario['apellido']) ?></p><p><b>DNI:</b> <?= escapar($usuario['dni']) ?></p><p><b>Correo:</b> <?= escapar($usuario['email']) ?></p><p><b>Rol:</b> <?= escapar($usuario['rol']) ?></p>
<?php if ($usuario['rol'] === 'admin'): ?><a class="boton" href="admin_usuarios.php">Administrar usuarios</a><a class="boton secundario" href="admin_productos.php">Administrar productos</a><?php endif; ?>
</main></body></html>

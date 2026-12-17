<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';
$id = filter_input(INPUT_POST, 'producto_id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { header('Location: index.php'); exit; }
$stmt = $conexion->prepare('SELECT id, nombre, descripcion, precio, imagen FROM productos WHERE id = :id');
$stmt->execute(['id'=>$id]);
$producto = $stmt->fetch();
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Mi compra</title><link rel="stylesheet" href="css/estilos.css"></head><body>
<header class="encabezado"><a class="marca" href="index.php">DIOR <span>BEAUTY</span></a><nav><a href="index.php">Volver al catálogo</a></nav></header>
<main class="formulario"><h1>Mi compra</h1>
<?php if ($producto): ?>
<?php if ($producto['imagen']): ?><img class="compra-img" src="<?= escapar($producto['imagen']) ?>" alt="<?= escapar($producto['nombre']) ?>"><?php endif; ?>
<h2><?= escapar($producto['nombre']) ?></h2><p><?= escapar($producto['descripcion'] ?? '') ?></p><p><b>Precio: $ <?= number_format((float)$producto['precio'], 2, ',', '.') ?></b></p>
<p>Producto agregado a tu selección.</p>
<?php else: ?><p>No se encontró el producto.</p><?php endif; ?>
<a class="boton" href="index.php">Seguir mirando</a>
<p class="nota">Esta página muestra la selección de compra y no procesa pagos.</p>
</main></body></html>

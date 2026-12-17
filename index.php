<?php
session_start();
require_once 'conexion.php';

$productos = [];
$error_bd = '';

try {
$consulta = $conexion->query("SELECT id, nombre, descripcion, precio, imagen FROM productos ORDER BY id DESC");
$productos = $consulta->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
$error_bd = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dior Beauty | Maquillaje</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header id="inicio">
<h1>DIOR</h1>
<p>BEAUTY COLLECTION</p>
</header>

<nav>
<a href="#inicio">Inicio</a>
<a href="#productos">Productos</a>

<?php if (isset($_SESSION['usuario_id'])): ?>
<a href="admin_productos.php">Administrar productos</a>
<a href="panel.php">Mi cuenta</a>
<a href="cerrar_sesion.php">Cerrar sesión</a>
<?php else: ?>
<a href="registro.php">Registrarse</a>
<a href="login.php">Iniciar sesión</a>
<?php endif; ?>
</nav>

<main>
<section class="portada">
<img
src="uploads/dior-portada.png"
alt="Colección Dior Beauty"
onerror="this.style.display='none';"
>
<h2>Descubrí Dior Beauty</h2>
<p>Elegancia, belleza y sofisticación en cada detalle.</p>
</section>

<section id="productos">
<h2>Nuestra colección</h2>

<?php if (!empty($error_bd)): ?>
<p class="mensaje">Error de base de datos: <?php echo htmlspecialchars($error_bd); ?></p>
<?php elseif (!empty($productos)): ?>
<div class="productos">
<?php foreach ($productos as $producto): ?>
<?php
$imagen_raw = trim((string)($producto['imagen'] ?? ''));
if ($imagen_raw === '') {
$ruta_img = 'uploads/dior-portada.png';
} elseif (str_contains($imagen_raw, '/')) {
$ruta_img = $imagen_raw;
} else {
$ruta_img = 'uploads/' . $imagen_raw;
}
?>
<article class="producto">
<img
src="<?php echo htmlspecialchars($ruta_img); ?>"
alt="<?php echo htmlspecialchars($producto['nombre']); ?>"
onerror="this.style.display='none';"
>
<h3><?php echo htmlspecialchars($producto['nombre']); ?></h3>
<p><?php echo htmlspecialchars($producto['descripcion'] ?? ''); ?></p>
<p>$<?php echo number_format((float)$producto['precio'], 2, ',', '.'); ?></p>
</article>
<?php endforeach; ?>
</div>
<?php else: ?>
<p class="mensaje">Próximamente vas a encontrar nuestros productos.</p>
<?php endif; ?>
</section>
</main>

<footer>
<p>DIOR BEAUTY</p>
<p>Elegancia y belleza en un solo lugar.</p>
<p>&copy; 2026 Dior Beauty. Proyecto educativo.</p>
</footer>

</body>
</html>
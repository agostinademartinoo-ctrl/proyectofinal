<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';

if (function_exists('requiere_admin')) {
requiere_admin();
}

$db = $pdo ?? $conexion ?? null;
$mensaje = '';
$productos = [];

if (!$db) {
$mensaje = 'No se encontró la conexión a la base de datos ($pdo o $conexion).';
} else {
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$nombre = trim($_POST['nombre'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$precio = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
$imagen_guardada = null;

if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
$maximoBytes = 2 * 1024 * 1024;
if ($_FILES['imagen']['size'] > $maximoBytes) {
$mensaje = 'La imagen supera el máximo de 2 MB.';
} else {
$finfo = new finfo(FILEINFO_MIME_TYPE);
$tipoReal = $finfo->file($_FILES['imagen']['tmp_name']);
$tiposPermitidos = [
'image/png' => 'png',
'image/jpeg' => 'jpg',
];

if (!isset($tiposPermitidos[$tipoReal])) {
$mensaje = 'Formato no permitido. Usá una imagen PNG o JPG.';
} else {
$extension = $tiposPermitidos[$tipoReal];
$nombreArchivo = bin2hex(random_bytes(8)) . '.' . $extension;
$carpetaUploads = __DIR__ . '/uploads/';

if (!is_dir($carpetaUploads)) {
mkdir($carpetaUploads, 0777, true);
}

$destino = $carpetaUploads . $nombreArchivo;
if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
$imagen_guardada = 'uploads/' . $nombreArchivo;
} else {
$mensaje = 'No se pudo guardar la imagen.';
}
}
}
}

if ($mensaje === '' && $nombre !== '' && $precio !== false && $precio >= 0) {
try {
$stmt = $db->prepare(
'INSERT INTO productos (nombre, descripcion, precio, imagen) VALUES (:nombre, :descripcion, :precio, :imagen)'
);
$stmt->execute([
'nombre' => $nombre,
'descripcion' => $descripcion,
'precio' => $precio,
'imagen' => $imagen_guardada,
]);
$mensaje = 'Producto guardado.';
} catch (PDOException $e) {
$mensaje = 'Error al guardar: ' . $e->getMessage();
}
} elseif ($mensaje === '') {
$mensaje = 'Completá correctamente nombre y precio.';
}
}

try {
$consulta = $db->query('SELECT id, nombre, precio, imagen FROM productos ORDER BY id DESC');
$productos = $consulta->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
$mensaje = 'Error al listar productos: ' . $e->getMessage();
}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Administrar productos | Dior Beauty</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header class="encabezado">
<a class="marca" href="index.php">DIOR <span>BEAUTY</span></a>
</header>

<main class="formulario ancho">
<h1>Administrar productos</h1>

<?php if ($mensaje !== ''): ?>
<p class="mensaje"><?php echo htmlspecialchars($mensaje); ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
<label>Nombre del producto
<input type="text" name="nombre" maxlength="120" required>
</label>

<label>Descripción
<textarea name="descripcion"></textarea>
</label>

<label>Precio
<input type="number" name="precio" min="0" step="0.01" required>
</label>

<label>Imagen (PNG o JPG)
<input type="file" name="imagen" accept="image/png,image/jpeg">
</label>

<button type="submit">Guardar producto</button>
</form>

<h2>Productos cargados</h2>
<table>
<thead>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Precio</th>
</tr>
</thead>
<tbody>
<?php foreach ($productos as $p): ?>
<tr>
<td><?php echo (int)$p['id']; ?></td>
<td><?php echo htmlspecialchars($p['nombre']); ?></td>
<td>$<?php echo number_format((float)$p['precio'], 2, ',', '.'); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</main>
</body>
</html>
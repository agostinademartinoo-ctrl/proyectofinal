<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';
requiere_admin();
$buscar = trim($_GET['buscar'] ?? '');
$sql = 'SELECT id, nombre, apellido, dni, email, rol, creado_en FROM usuarios WHERE archivado_en IS NULL';
$parametros = [];
if ($buscar !== '') {
    $sql .= ' AND (nombre LIKE :nombre OR apellido LIKE :apellido OR dni LIKE :dni OR email LIKE :email)';
    $termino = '%' . $buscar . '%';
    $parametros = ['nombre'=>$termino, 'apellido'=>$termino, 'dni'=>$termino, 'email'=>$termino];
}
$sql .= ' ORDER BY id DESC';
$stmt = $conexion->prepare($sql);
$stmt->execute($parametros);
$usuarios = $stmt->fetchAll();
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Usuarios</title><link rel="stylesheet" href="css/estilos.css"></head><body>
<header class="encabezado"><a class="marca" href="index.php">DIOR <span>BEAUTY</span></a><nav><a href="panel.php">Mi cuenta</a><a href="usuarios_archivados.php">Archivados</a></nav></header>
<main class="formulario ancho"><h1>Administración de usuarios</h1>
<form method="GET"><label>Buscar por nombre, apellido, DNI o correo<input type="search" name="buscar" maxlength="100" value="<?= escapar($buscar) ?>"></label><button type="submit">Buscar</button></form>
<table><thead><tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>DNI</th><th>Correo</th><th>Rol</th><th>Acciones</th></tr></thead><tbody>
<?php foreach ($usuarios as $u): ?><tr><td><?= (int)$u['id'] ?></td><td><?= escapar($u['nombre']) ?></td><td><?= escapar($u['apellido']) ?></td><td><?= escapar($u['dni']) ?></td><td><?= escapar($u['email']) ?></td><td><?= escapar($u['rol']) ?></td><td><a href="editar_usuario.php?id=<?= (int)$u['id'] ?>">Editar</a> · <a href="archivar_usuario.php?id=<?= (int)$u['id'] ?>" onclick="return confirm('¿Archivar este usuario?')">Archivar</a></td></tr><?php endforeach; ?>
</tbody></table><?php if (!$usuarios): ?><p>No se encontraron usuarios.</p><?php endif; ?>
</main></body></html>

<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';
requiere_admin();
$usuarios = $conexion->query('SELECT id, nombre, apellido, dni, email, rol FROM usuarios WHERE archivado_en IS NOT NULL ORDER BY archivado_en DESC')->fetchAll();
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Usuarios archivados</title><link rel="stylesheet" href="css/estilos.css"></head><body><main class="formulario ancho"><h1>Usuarios archivados</h1><table><thead><tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>DNI</th><th>Correo</th><th>Acción</th></tr></thead><tbody><?php foreach ($usuarios as $u): ?><tr><td><?= (int)$u['id'] ?></td><td><?= escapar($u['nombre']) ?></td><td><?= escapar($u['apellido']) ?></td><td><?= escapar($u['dni']) ?></td><td><?= escapar($u['email']) ?></td><td><a href="reactivar_usuario.php?id=<?= (int)$u['id'] ?>">Reactivar</a></td></tr><?php endforeach; ?></tbody></table><?php if (!$usuarios): ?><p>No hay usuarios archivados.</p><?php endif; ?><a href="admin_usuarios.php">Volver</a></main></body></html>

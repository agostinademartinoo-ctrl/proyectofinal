<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';
requiere_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('ID inválido.'); }
$stmt = $conexion->prepare('SELECT id, nombre, apellido, dni, email, rol FROM usuarios WHERE id = :id AND archivado_en IS NULL');
$stmt->execute(['id'=>$id]);
$u = $stmt->fetch();
if (!$u) { exit('Usuario no encontrado.'); }
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $dni = trim($_POST['dni'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $rol = ($_POST['rol'] ?? '') === 'admin' ? 'admin' : 'usuario';
    if ($nombre === '' || $apellido === '' || $dni === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = 'Revisá los datos ingresados.';
    } else {
        try {
            $q = $conexion->prepare('UPDATE usuarios SET nombre=:nombre, apellido=:apellido, dni=:dni, email=:email, rol=:rol WHERE id=:id');
            $q->execute(['nombre'=>$nombre,'apellido'=>$apellido,'dni'=>$dni,'email'=>$email,'rol'=>$rol,'id'=>$id]);
            header('Location: admin_usuarios.php'); exit;
        } catch (PDOException $e) { $mensaje = 'El DNI o el correo ya están registrados.'; }
    }
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Editar usuario</title><link rel="stylesheet" href="css/estilos.css"></head><body><main class="formulario"><h1>Editar usuario</h1><?php if ($mensaje): ?><p class="mensaje"><?= escapar($mensaje) ?></p><?php endif; ?><form method="POST">
<label>Nombre<input name="nombre" value="<?= escapar($u['nombre']) ?>" required></label><label>Apellido<input name="apellido" value="<?= escapar($u['apellido']) ?>" required></label><label>DNI<input name="dni" value="<?= escapar($u['dni']) ?>" required></label><label>Correo<input type="email" name="email" value="<?= escapar($u['email']) ?>" required></label><label>Rol<select name="rol"><option value="usuario" <?= $u['rol']==='usuario'?'selected':'' ?>>Usuario</option><option value="admin" <?= $u['rol']==='admin'?'selected':'' ?>>Administrador</option></select></label><button>Guardar cambios</button></form><a href="admin_usuarios.php">Volver</a></main></body></html>

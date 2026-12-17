<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $conexion->prepare('SELECT id, nombre, email, password_hash, rol FROM usuarios WHERE email = :email AND archivado_en IS NULL LIMIT 1');
    $stmt->execute(['email'=>$email]);
    $usuario = $stmt->fetch();
    if ($usuario && password_verify($password, $usuario['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        $_SESSION['usuario_rol'] = $usuario['rol'];
        header('Location: panel.php');
        exit;
    }
    $mensaje = 'Correo o contraseña incorrectos.';
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Ingresar</title><link rel="stylesheet" href="css/estilos.css"></head><body>
<header class="encabezado"><a class="marca" href="index.php">DIOR <span>BEAUTY</span></a><nav><a href="index.php">Volver</a><a href="registro.php">Crear cuenta</a></nav></header>
<main class="formulario"><h1>Iniciar sesión</h1><?php if ($mensaje): ?><p class="mensaje"><?= escapar($mensaje) ?></p><?php endif; ?>
<form method="POST"><label>Correo electrónico<input type="email" name="email" required></label><label>Contraseña<input type="password" name="password" required></label><button type="submit">Ingresar</button></form></main></body></html>

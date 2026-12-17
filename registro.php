<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $dni = trim($_POST['dni'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($nombre === '' || $apellido === '' || $dni === '' || $email === '' || $password === '') {
        $mensaje = 'Completá todos los campos.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = 'El correo no es válido.';
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = 'INSERT INTO usuarios (nombre, apellido, dni, email, password_hash, rol)
                    VALUES (:nombre, :apellido, :dni, :email, :password_hash, :rol)';
            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                'nombre'=>$nombre, 'apellido'=>$apellido, 'dni'=>$dni,
                'email'=>$email, 'password_hash'=>$hash, 'rol'=>'usuario'
            ]);
            $mensaje = 'Cuenta creada. Ya podés iniciar sesión.';
        } catch (PDOException $e) {
            $mensaje = 'No se pudo crear la cuenta. Revisá que el DNI y el correo no estén registrados.';
        }
    }
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Crear cuenta</title><link rel="stylesheet" href="css/estilos.css"></head><body>
<header class="encabezado"><a class="marca" href="index.php">DIOR <span>BEAUTY</span></a><nav><a href="index.php">Volver</a></nav></header>
<main class="formulario"><h1>Crear cuenta</h1><?php if ($mensaje): ?><p class="mensaje"><?= escapar($mensaje) ?></p><?php endif; ?>
<form method="POST">
<label>Nombre<input name="nombre" maxlength="80" required></label>
<label>Apellido<input name="apellido" maxlength="80" required></label>
<label>DNI<input name="dni" maxlength="20" required></label>
<label>Correo electrónico<input type="email" name="email" maxlength="254" required></label>
<label>Contraseña<input type="password" name="password" required></label>
<button type="submit">Crear cuenta</button>
</form></main></body></html>

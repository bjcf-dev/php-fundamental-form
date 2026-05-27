<?php
require "validaciones.php";
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Tienda Online</title>
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>
    <div class="container">
        <h2>Formulario de Registro</h2>
        <?php if (!empty($mensaje)): ?>
            <p class="success"><?= $mensaje ?></p>
        <?php endif; ?>
        <form method="POST">
            <label>Nombre: <input type="text" name="nombre" value="<?= htmlspecialchars($datos['nombre']) ?>"></label>
            <span class="error"><?= $errores['nombre'] ?? '' ?></span>

            <label>Apellidos: <input type="text" name="apellidos" value="<?= htmlspecialchars($datos['apellidos']) ?>"></label>
            <span class="error"><?= $errores['apellidos'] ?? '' ?></span>

            <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($datos['email']) ?>"></label>
            <span class="error"><?= $errores['email'] ?? '' ?></span>

            <label>Contraseña: <input type="password" name="password"></label>
            <span class="error"><?= $errores['password'] ?? '' ?></span>

            <label>Confirmar Contraseña: <input type="password" name="confirm_password"></label>
            <span class="error"><?= $errores['confirm_password'] ?? '' ?></span>

            <label>Fecha de Nacimiento: <input type="date" name="fecha_nacimiento" value="<?= htmlspecialchars($datos['fecha_nacimiento']) ?>"></label>

            <label>Número de Tarjeta: <input type="text" name="tarjeta" value="<?= htmlspecialchars($datos['tarjeta']) ?>"></label>
            <span class="error"><?= $errores['tarjeta'] ?? '' ?></span>

            <label>Fecha de Caducidad: <input type="date" name="fecha_caducidad" value="<?= htmlspecialchars($datos['fecha_caducidad']) ?>"></label>
            <span class="error"><?= $errores['fecha_caducidad'] ?? '' ?></span>

            <label>Código de Seguridad: <input type="text" name="codigo_seguridad" value="<?= htmlspecialchars($datos['codigo_seguridad']) ?>"></label>
            <span class="error"><?= $errores['codigo_seguridad'] ?? '' ?></span>

            <button type="submit">Registrarse</button>
        </form>
    </div>
</body>

</html>
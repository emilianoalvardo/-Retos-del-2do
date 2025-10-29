<?php
$archivo = 'usuarios.json';
$usuarios = file_exists($archivo) ? json_decode(file_get_contents($archivo), true) : [];

$email = $_GET['email'] ?? '';
$usuario = null;

foreach ($usuarios as $u) {
    if ($u['email'] === $email) {
        $usuario = $u;
        break;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tu Perfil</title>
</head>
<body>
    <?php if ($usuario): ?>
        <h1>👤 Perfil de <?= htmlspecialchars($usuario['nombre']) ?></h1>
        <p><strong>Correo:</strong> <?= htmlspecialchars($usuario['email']) ?></p>
    <?php else: ?>
        <h1>Usuario no encontrado</h1>
        <p>Verifica que el correo sea correcto.</p>
    <?php endif; ?>
</body>
</html>

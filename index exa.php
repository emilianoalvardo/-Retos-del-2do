<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
require 'config.php';

// Insertar alumno
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO alumnos (nombre, correo, carrera) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['nombre'], $_POST['correo'], $_POST['carrera']]);
}

// Listar alumnos
$alumnos = $pdo->query("SELECT * FROM alumnos")->fetchAll();
?>

<!-- Formulario de registro -->
<form method="POST">
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="email" name="correo" placeholder="Correo" required>
    <input type="text" name="carrera" placeholder="Carrera" required>
    <button type="submit">Registrar</button>
</form>

<!-- Tabla de alumnos -->
<table>
    <tr><th>Nombre</th><th>Correo</th><th>Carrera</th><th>Acciones</th></tr>
    <?php foreach ($alumnos as $a): ?>
    <tr>
        <td><?= $a['nombre'] ?></td>
        <td><?= $a['correo'] ?></td>
        <td><?= $a['carrera'] ?></td>
        <td>
            <a href="edit.php?id=<?= $a['id'] ?>">Editar</a>
            <a href="delete.php?id=<?= $a['id'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<a href="logout.php">Cerrar sesión</a>

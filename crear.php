<?php
$conexion = new mysqli("localhost", "root", "", "registro");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$mensaje = ""; // ← variable para mostrar mensajes

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password_raw = $_POST['password'];

    // Validar longitud mínima de la contraseña
    if (strlen($password_raw) < 7) {
        $mensaje = "⚠️ La contraseña debe tener al menos 7 caracteres.";
    } else {
        $password = password_hash($password_raw, PASSWORD_DEFAULT);
        $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $mensaje = "⚠️ Este correo ya está registrado.";
            $stmt->close();
        } else {
            $stmt->close();
            $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nombre, $email, $password);
            $stmt->execute();
            $stmt->close();

            header("Location: perfil.php?email=" . urlencode($email));
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Cuenta</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: url('inicio portada.webp') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background-color: rgba(10, 25, 47, 0.9); /* azul oscuro con transparencia */
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
            color: white;
            width: 300px;
            text-align: center;
        }

        h1 {
            margin-bottom: 20px;
            font-size: 22px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
        }

        button {
            background-color: #0077cc;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #005fa3;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <?php if (!empty($mensaje)): ?>
    <div style="color: #ffcc00; margin-bottom: 15px;">
        <?= $mensaje ?>
    </div>
<?php endif; ?>

        <h1>🧾 Registro de Usuario</h1>
        <form method="POST" autocomplete="off">
            <input type="text" name="nombre" placeholder="Tu nombre" required>
            <input type="email" name="email" placeholder="Correo electrónico" required>
            <input type="password" name="password" id="password" placeholder="Contraseña (mínimo 7 caracteres)" required minlength="7" oninput="simplePasswordBar()">
            <div id="password-strength" style="height: 8px; border-radius: 5px; margin: 5px 0 10px 0; background: #eee; overflow: hidden;">
                <div id="password-strength-bar" style="height: 100%; width: 0; background: #ff4d4d; transition: width 0.3s, background 0.3s;"></div>
            </div>
            <div id="password-strength-text" style="font-size: 13px; margin-bottom: 10px; min-height: 18px;"></div>
            <button type="submit">Crear Cuenta</button>
        </form>
        <script>
        function simplePasswordBar() {
            const password = document.getElementById('password').value;
            const bar = document.getElementById('password-strength-bar');
            const text = document.getElementById('password-strength-text');
            let width = '0%';
            let color = '#ff4d4d';
            let msg = '';
            if (password.length === 0) {
                width = '0%';
                color = '#ff4d4d';
                msg = '';
            } else if (password.length < 7) {
                width = '33%';
                color = '#ff4d4d';
                msg = 'Contraseña insegura';
            } else if (password.length < 10) {
                width = '66%';
                color = '#ffcc00';
                msg = 'Contraseña buena';
            } else {
                width = '100%';
                color = '#00b894';
                msg = 'Contraseña segura';
            }
            bar.style.width = width;
            bar.style.background = color;
            text.textContent = msg;
        }
        </script>
    </div>
</body>
</html>

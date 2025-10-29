<?php
// Configuración de la base de datos
$conn = new mysqli("localhost", "root", "", "proyectos_personales"); // Cambia 'proyectos_personales' por el nombre de tu base de datos
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Crear tabla si no existe

$conn->query("CREATE TABLE IF NOT EXISTS proyectos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descripcion TEXT NOT NULL,
    fecha DATE NOT NULL,
    creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    finalizado TINYINT(1) NOT NULL DEFAULT 0,
    importante TINYINT(1) NOT NULL DEFAULT 0
)");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['accion'] === 'agregar') {
        $titulo = $conn->real_escape_string($_POST['titulo']);
        $descripcion = $conn->real_escape_string($_POST['descripcion']);
        $fecha = $conn->real_escape_string($_POST['fecha']);
        $sql = "INSERT INTO proyectos (titulo, descripcion, fecha) VALUES ('$titulo', '$descripcion', '$fecha')";
        $conn->query($sql);
        $id = $conn->insert_id;
        echo json_encode(['indice' => $id, 'meta' => [
            'titulo' => $titulo,
            'descripcion' => $descripcion,
            'fecha' => $fecha
        ]]);
        exit;
    }

    if ($_POST['accion'] === 'importante') {
        $indice = intval($_POST['indice']);
        $valor = intval($_POST['valor']);
        $sql = "UPDATE proyectos SET importante = $valor WHERE id = $indice";
        $conn->query($sql);
        echo "ok";
        exit;
    }

    if ($_POST['accion'] === 'eliminar') {
        $indice = intval($_POST['indice']);
        $sql = "DELETE FROM proyectos WHERE id = $indice";
        $conn->query($sql);
        echo "ok";
        exit;
    }

    if ($_POST['accion'] === 'finalizar') {
        $indice = intval($_POST['indice']);
        $sql = "UPDATE proyectos SET finalizado = 1 WHERE id = $indice";
        $conn->query($sql);
        echo "ok";
        exit;
    }
       if ($_POST['accion'] === 'borrar_todos') {
        $conn->query("DELETE FROM proyectos");
        echo "ok";
        exit;
    }
}

// Obtener todos los proyectos ordenados por fecha
$metas = [];
$result = $conn->query("SELECT id, titulo, descripcion, fecha, creado_en, finalizado, importante FROM proyectos ORDER BY fecha ASC");
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $metas[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Crea tu Proyecto personal</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    :root{
        --blue-dark: #0b3d91; /* deep blue */
        --blue-mid: #1565c0;  /* primary */
        --blue-light: #e3f2fd; /* background */
        --card-bg: #0f4fa2; /* card darker */
        --muted: #cfe9ff;
        --accent: #ffb74d; /* star color */
        --max-width: 1100px;
    }
    *{box-sizing:border-box}
    body, html {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Roboto, Arial, sans-serif;
        background: linear-gradient(180deg,var(--blue-dark) 0%, var(--blue-mid) 60%, var(--blue-light) 100%);
        color: #fff;
        min-height: 100vh;
    }
    .page{max-width:var(--max-width);margin:28px auto;padding:20px}
    .container{position:relative}
    .hamburger-btn{font-size:20px;width:36px;height:36px;cursor:pointer;border:none;background:var(--blue-dark);color:#fff;border-radius:50%;position:fixed;top:12px;left:12px;padding:0;display:flex;align-items:center;justify-content:center;z-index:1001;box-shadow:0 6px 18px rgba(3,30,83,0.35)}
    .side-menu{position:fixed;left:-280px;top:0;width:280px;height:100%;background:rgba(6,24,75,0.98);color:#fff;transition:left .28s ease;padding-top:72px;z-index:1000;border-right:1px solid rgba(255,255,255,0.04)}
    .side-menu ul{list-style:none;padding:0;margin:0}
    .side-menu ul li{padding:14px 20px;border-bottom:1px solid rgba(255,255,255,0.03)}
    .side-menu ul li a{color:var(--muted);text-decoration:none;font-weight:600}
    .side-menu ul li a:hover{color:#fff}
    .side-menu.active{left:0}
    header{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px}
    header h1{margin:0;padding:14px 20px;border-radius:8px;background:linear-gradient(90deg,rgba(255,255,255,0.06),rgba(255,255,255,0.02));font-size:20px}
    .formulario{background:rgba(255,255,255,0.04);padding:18px;border-radius:10px;margin-bottom:22px;box-shadow:0 8px 20px rgba(3,30,83,0.25)}
    form .row{display:flex;gap:12px}
    form .col{flex:1}
    input[type=text], textarea, input[type=date]{width:100%;padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.08);background:rgba(255,255,255,0.02);color:#fff}
    textarea{min-height:90px}
    .actions{display:flex;gap:10px;margin-top:10px}
    .btn{padding:10px 14px;border-radius:8px;border:none;background:var(--blue-mid);color:#fff;font-weight:700;cursor:pointer}
    .btn.ghost{background:transparent;border:1px solid rgba(255,255,255,0.06)}
    .timeline-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px}
    .mes{background:linear-gradient(180deg,rgba(255,255,255,0.02),rgba(255,255,255,0.01));padding:16px;border-radius:10px;box-shadow:0 6px 18px rgba(3,30,83,0.28);color:#fff}
    .mes h3{margin:0 0 8px 0;font-size:16px;display:flex;align-items:center;gap:8px}
    .star{font-size:20px;color:var(--muted);cursor:pointer}
    .star.active{color:var(--accent)}
    .meta{font-size:12px;opacity:0.9;color:#cfe9ff}
    .timer{margin:8px 0;font-weight:700}
    .card-actions{display:flex;gap:8px;margin-top:8px}
    .small-btn{padding:6px 8px;border-radius:8px;border:none;background:rgba(0,0,0,0.12);color:#fff;cursor:pointer;font-weight:700}
    @media (max-width:720px){.page{margin:12px;padding:12px}.hamburger-btn{top:8px;left:8px}}
    </style>
</head>
<body>

        <div class="container">
            <button id="hamburger-btn" class="hamburger-btn">&#9776;</button>
            <nav id="side-menu" class="side-menu">
                <ul>
                    <li><a href="bloc personal.php">Inicio</a></li>
                    <li><a href="#">Acerca de nosotros</a></li>
                    <li><a href="#">Perfil</a></li>
                    <li><a href="crea tu proyecto personal.php">Crea tu Proyecto personal</a></li>
                </ul>
            </nav>
        </div>

    <main class="page">
        <header>
            <h1> Línea del Tiempo de Proyectos</h1>
        </header>

        <div class="formulario">
            <form id="formMeta">
                <div class="row">
                    <div class="col"><input type="text" name="titulo" placeholder="Título del proyecto" required></div>
                </div>
                <div class="row">
                    <div class="col"><textarea name="descripcion" placeholder="¿Qué quieres hacer?" required></textarea></div>
                </div>
                <div class="row">
                    <div class="col"><input type="date" name="fecha" id="fechaInput" required></div>
                    <div class="col" style="max-width:180px"><div class="actions"><button type="submit" class="btn">Agregar</button><button id="borrarTodosBtn" class="btn ghost" type="button">Borrar todos</button></div></div>
                </div>
            </form>
        </div>

        <div id="timeline" class="timeline-grid">
        <?php foreach ($metas as $meta): ?>
            <div class="mes" data-indice="<?= $meta['id'] ?>">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <h3>
                        <?= date("d M", strtotime($meta['fecha'])) ?> - <?= htmlspecialchars($meta['titulo']) ?>
                    </h3>
                    <button type="button" onclick="toggleImportante(<?= $meta['id'] ?>, <?= $meta['importante'] ? 0 : 1 ?>)" class="star <?= $meta['importante'] ? 'active' : '' ?>" title="Marcar como importante/desmarcar">&#9733;</button>
                </div>
                <p style="margin-top:8px;color:#e6f4ff;"><?= nl2br(htmlspecialchars($meta['descripcion'])) ?></p>
                <div class="meta">Fecha objetivo: <?= htmlspecialchars($meta['fecha']) ?> • Creado: <?= htmlspecialchars($meta['creado_en']) ?></div>
                <div id="timer-<?= $meta['id'] ?>" class="timer"></div>
                <div class="card-actions">
                    <?php if (!$meta['finalizado']): ?>
                        <button class="small-btn" onclick="finalizarMeta(<?= $meta['id'] ?>)">Finalizar</button>
                    <?php else: ?>
                        <span style="color:#a5ffb8;font-weight:700">¡Finalizado!</span>
                    <?php endif; ?>
                    <button class="small-btn" onclick="eliminarMeta(<?= $meta['id'] ?>)">Eliminar</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
        // Menú hamburguesa
        document.getElementById('hamburger-btn').addEventListener('click', function() {
            var sideMenu = document.getElementById('side-menu');
            sideMenu.classList.toggle('active');
        });

        // Marcar/desmarcar importante
        function toggleImportante(indice, valor) {
            const formData = new FormData();
            formData.append("accion", "importante");
            formData.append("indice", indice);
            formData.append("valor", valor);
            fetch(window.location.pathname, {
                method: "POST",
                body: formData
            })
            .then(() => location.reload());
        }

        // Mensajes automáticos de apoyo y felicitación
        const mensajesApoyo = [
            '¡Sigue adelante, puedes lograrlo!',
            '¡No te rindas, cada paso cuenta!',
            '¡Recuerda por qué empezaste, vas muy bien!',
            '¡Un proyecto a la vez, tú puedes!',
            '¡El esfuerzo de hoy es el éxito de mañana!',
            '¡Ánimo! Cada avance es importante.',
            '¡Confía en ti, vas por buen camino!',
            '¡No te detengas, el final está cerca!',
            '¡Eres capaz de terminar tus proyectos!',
            '¡Sigue así, tu dedicación dará frutos!'
        ];
        let proyectosMostradosFelicitacion = [];
        function mostrarMensajesProyectos() {
            const proyectos = <?php echo json_encode($metas); ?>;
            let finalizados = proyectos.filter(p => p.finalizado);
            let pendientes = proyectos.filter(p => !p.finalizado);
            // Felicitar solo por proyectos finalizados que no se han felicitado antes
            let nuevosFinalizados = finalizados.filter(p => !proyectosMostradosFelicitacion.includes(p.id));
            if (nuevosFinalizados.length > 0) {
                const nombres = nuevosFinalizados.map(p => p.titulo).join(', ');
                alert('¡Felicidades! Has finalizado estos proyectos: ' + nombres);
                proyectosMostradosFelicitacion = proyectosMostradosFelicitacion.concat(nuevosFinalizados.map(p => p.id));
            }
            // Mensaje random de apoyo si hay pendientes
            if (pendientes.length > 0) {
                const nombres = pendientes.map(p => p.titulo).join(', ');
                const mensaje = mensajesApoyo[Math.floor(Math.random() * mensajesApoyo.length)];
                alert(mensaje + '\nProyectos sin acabar: ' + nombres);
            }
        }
        setInterval(mostrarMensajesProyectos, 60000); // cada 60 segundos
        // Borrar todos los proyectos
        document.getElementById("borrarTodosBtn").addEventListener("click", function(e) {
    e.preventDefault();
    if (confirm("¿Seguro que quieres borrar todos los proyectos?")) {
        const formData = new FormData();
        formData.append("accion", "borrar_todos");
        fetch(window.location.pathname, {
            method: "POST",
            body: formData
        })
        .then(() => location.reload());
    }
});
        // No permitir fechas anteriores a hoy
        document.addEventListener("DOMContentLoaded", function() {
            const hoy = new Date().toISOString().split('T')[0];
            document.getElementById("fechaInput").setAttribute("min", hoy);
        });

        document.getElementById("formMeta").addEventListener("submit", function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            formData.append("accion", "agregar");

            fetch(window.location.pathname, {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(() => {
                location.reload(); //  Recarga la página para mostrar el nuevo proyecto
            });
        });

        function eliminarMeta(indice) {
            const formData = new FormData();
            formData.append("accion", "eliminar");
            formData.append("indice", indice);

            fetch(window.location.pathname, {
                method: "POST",
                body: formData
            })
            .then(() => {
                const metas = document.querySelectorAll(".mes");
                metas.forEach(m => {
                    if (m.getAttribute("data-indice") == indice) {
                        m.remove();
                    }
                });
            });
        }

        function finalizarMeta(indice) {
            const formData = new FormData();
            formData.append("accion", "finalizar");
            formData.append("indice", indice);
            fetch(window.location.pathname, {
                method: "POST",
                body: formData
            })
            .then(() => {
                location.reload();
            });
        }

        // Temporizador hasta la fecha objetivo para cada proyecto
        <?php foreach ($metas as $meta): if (!$meta['finalizado']): ?>
        (function() {
            const id = <?= $meta['id'] ?>;
            const fechaObjetivo = new Date("<?= $meta['fecha'] ?>T23:59:59");
            const timerDiv = document.getElementById("timer-<?= $meta['id'] ?>");
            function updateTimer() {
                const ahora = new Date();
                let diff = fechaObjetivo - ahora;
                if (diff <= 0) {
                    timerDiv.innerHTML = '<span style="color:red;font-weight:bold">¡Tiempo agotado!</span>';
                    return;
                }
                const dias = Math.floor(diff / (1000*60*60*24));
                const horas = Math.floor((diff % (1000*60*60*24)) / (1000*60*60));
                const minutos = Math.floor((diff % (1000*60*60)) / (1000*60));
                const segundos = Math.floor((diff % (1000*60)) / 1000);
                let texto = 'Tiempo restante: ';
                if (dias > 0) texto += dias + 'd ';
                texto += horas + 'h ' + minutos + 'm ' + segundos + 's';
                timerDiv.innerHTML = texto;
                setTimeout(updateTimer, 1000);
            }
            updateTimer();
        })();
        <?php endif; endforeach; ?>
    </script>
<?php $conn->close(); ?>
</body>
</html>

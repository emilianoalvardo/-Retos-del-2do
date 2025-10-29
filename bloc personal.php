<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Escribe un Blog</title>
  <style>
    :root{--blue-dark:#0b3d91;--blue-mid:#1565c0;--blue-light:#e3f2fd;--muted:#cfe9ff;--card:#0f4fa2}
    *{box-sizing:border-box}
    body,html{margin:0;padding:0;font-family:'Segoe UI',Roboto,Arial,sans-serif;background:linear-gradient(180deg,var(--blue-dark),var(--blue-mid));color:#fff}
    .page{max-width:900px;margin:30px auto;padding:20px}
    .hamburger-btn{font-size:18px;width:36px;height:36px;cursor:pointer;border:none;background:var(--blue-dark);color:#fff;border-radius:50%;position:fixed;top:12px;left:12px;display:flex;align-items:center;justify-content:center;z-index:1001}
    .side-menu{position:fixed;left:-260px;top:0;width:260px;height:100%;background:rgba(6,24,75,0.98);padding-top:72px;transition:left .28s ease;z-index:1000}
    .side-menu ul{list-style:none;padding:0;margin:0}
    .side-menu ul li{padding:12px 18px}
    .side-menu ul li a{color:var(--muted);text-decoration:none}
    .side-menu.active{left:0}
    header{display:flex;align-items:center;justify-content:space-between}
    header h1{margin:0;font-size:22px}
    .container{background:rgba(255,255,255,0.03);padding:18px;border-radius:10px;box-shadow:0 8px 20px rgba(0,0,0,0.2)}
    label, input, textarea, select{color:#fff}
    input[type=text], textarea, select{width:100%;padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.06);background:rgba(255,255,255,0.02)}
    input[type=submit]{background:var(--blue-mid);border:none;color:#fff;padding:10px 16px;border-radius:8px;cursor:pointer}
    .post{margin-top:20px;padding:14px;border-radius:8px;background:linear-gradient(180deg,rgba(255,255,255,0.02),rgba(255,255,255,0.01));box-shadow:0 8px 20px rgba(0,0,0,0.2)}
    .post h3{margin:0 0 6px 0}
    .post small{color:#cfe9ff}
    footer{position:fixed;left:0;bottom:0;width:100%;background:transparent;padding:12px 0;text-align:center}
    footer nav a{color:var(--muted);margin:0 14px;text-decoration:none}
  </style>
<body>

  <div class="container page">
    <button id="hamburger-btn" class="hamburger-btn">&#9776;</button>
    <nav id="side-menu" class="side-menu">
      <ul>
        <li><a href="bloc personal.php">Inicio</a></li>
        <li><a href="#">Acerca de nosotros</a></li>
        <li><a href="#">Perfil</a></li>
        <li><a href="crea tu proyecto personal.php">Crea tu Proyecto personal</a></li>
      </ul>
    </nav>

    <header>
      <h1>AULAWEB</h1>
    </header>

    <div class="content">
    <h2>Escribe tu Blog</h2>
    <form method="post">
      <label for="titulo">Título:</label>
      <input type="text" name="titulo" id="titulo" required>

      <label for="contenido">Contenido:</label>
      <textarea name="contenido" id="contenido" rows="5" required></textarea>

      <label>"Los Blogs privados solo aparecen en tu perfil"</label>
      <label for="visibilidad">Visibilidad:</label>
      <select name="visibilidad" id="visibilidad" required>
        <option value="Público">Público</option>
        <option value="Privado">Privado</option>
      </select>

      <input type="submit" value="Publicar">
    </form>

    <?php
    // Conexión a la base de datos
    $conn = new mysqli("localhost", "root", "", "test"); // Cambia "test" por el nombre de tu base de datos

    if ($conn->connect_error) {
      die("Conexión fallida: " . $conn->connect_error);
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $titulo = $conn->real_escape_string($_POST["titulo"]);
      $contenido = $conn->real_escape_string($_POST["contenido"]);
      $visibilidad = ($_POST["visibilidad"] === "Privado") ? "Privado" : "Público";
      $sql = "INSERT INTO textos (titulo, contenido, visibilidad) VALUES ('$titulo', '$contenido', '$visibilidad')";
      $conn->query($sql);
    }

    // Mostrar todos los blocs públicos
    $result = $conn->query("SELECT titulo, contenido, fecha_creacion, visibilidad FROM textos WHERE visibilidad='Público' ORDER BY fecha_creacion DESC");
    if ($result && $result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
        echo "<div class='post'>";
        echo "<h3>" . htmlspecialchars($row["titulo"]) . "</h3>";
        echo "<p>" . nl2br(htmlspecialchars($row["contenido"])) . "</p>";
        echo "<small>Publicado el " . $row["fecha_creacion"] . " | " . $row["visibilidad"] . "</small>";
        echo "</div>";
      }
    }

    $conn->close();
    ?>
  </div>

  <footer>
    <nav>
      <a href="#">Inicio</a>
      <a href="#">Acerca de nosotros</a>
      <a href="#">Perfil</a>
      <a href="crea tu proyecto personal.php">Crea tu Proyecto personal</a>

    </nav>
  </footer>

</body>
</html>

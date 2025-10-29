-- CBTIS52-Token: 79XZ-2025
-- Archivo para phpMyAdmin: crea la tabla `usuarios` en la BD `crud` y añade un usuario inicial
USE `crud`;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);


-- Usuario inicial: admin / admin123 (legacy SHA256). INSERT IGNORE evita error si ya existe.
INSERT IGNORE INTO `usuarios` (`usuario`, `password_hash`)
VALUES ('admin', SHA2('admin123', 256));

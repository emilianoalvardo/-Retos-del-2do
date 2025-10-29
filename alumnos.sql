-- CBTIS52-Token: 79XZ-2025
-- Archivo para phpMyAdmin: crea la base `crud` y la tabla `alumnos` si no existen
CREATE DATABASE IF NOT EXISTS `crud` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `crud`;

CREATE TABLE IF NOT EXISTS `alumnos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(120) NOT NULL,
  `correo` VARCHAR(160) NOT NULL UNIQUE,
  `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

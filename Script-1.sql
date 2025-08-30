-
CREATE USER 'pma'@'localhost' IDENTIFIED BY '';
GRANT ALL PRIVILEGES ON phpmyadmin.* TO 'pma'@'localhost';
FLUSH PRIVILEGES;



- Crear base de datos
CREATE DATABASE `umg` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_uca1400_ai_ci */;

USE `umg`;

-- ======================================================
-- Tabla: alumnos
-- ======================================================
CREATE TABLE `alumnos` (
  `alumno` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `apellido` VARCHAR(100) NOT NULL,
  `direccion` VARCHAR(150) DEFAULT NULL,
  `movil` VARCHAR(20) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `fecha_creacion` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `user` VARCHAR(100) DEFAULT NULL,
  `inactivo` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`alumno`),
  UNIQUE KEY `uk_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- ======================================================
-- Tabla: cursos
-- ======================================================
CREATE TABLE `cursos` (
  `curso` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `profesor` VARCHAR(100) DEFAULT NULL,
  `inactivo` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`curso`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- ======================================================
-- Tabla: detalle_alumno_curso (relación N:N)
-- ======================================================
CREATE TABLE `detalle_alumno_curso` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `alumno` INT(11) NOT NULL,
  `curso` INT(11) NOT NULL,
  `fecha_asignacion` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_alumno_curso` (`alumno`, `curso`),
  CONSTRAINT `fk_detalle_alumno`
    FOREIGN KEY (`alumno`) REFERENCES `alumnos` (`alumno`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_detalle_curso`
    FOREIGN KEY (`curso`) REFERENCES `cursos` (`curso`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

CREATE DATABASE IF NOT EXISTS portafolio_yolin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portafolio_yolin;
CREATE TABLE IF NOT EXISTS mensajes_contacto (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(120) NOT NULL,
  correo VARCHAR(254) NOT NULL,
  telefono VARCHAR(30) NULL,
  asunto VARCHAR(180) NOT NULL,
  mensaje TEXT NOT NULL,
  estado ENUM('nuevo','leido','respondido','archivado') NOT NULL DEFAULT 'nuevo',
  fecha_envio TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fecha_actualizacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_estado_fecha (estado, fecha_envio),
  INDEX idx_correo (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

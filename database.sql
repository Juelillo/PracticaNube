-- Ejecutar UNA sola vez en el servidor MySQL/MariaDB compartido.
CREATE DATABASE IF NOT EXISTS login_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE login_app;

CREATE TABLE IF NOT EXISTS users (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name              VARCHAR(100) NOT NULL,
    email             VARCHAR(190) NOT NULL UNIQUE,
    password_hash     VARCHAR(255) NOT NULL,
    created_at        DATETIME NOT NULL,
    last_login_at     DATETIME NULL,
    last_login_server VARCHAR(100) NULL
) ENGINE=InnoDB;

-- Sesiones compartidas: así cualquier servidor reconoce al usuario logueado.
CREATE TABLE IF NOT EXISTS sessions (
    id            VARCHAR(128) NOT NULL PRIMARY KEY,
    data          MEDIUMBLOB NOT NULL,
    last_activity INT UNSIGNED NOT NULL,
    INDEX (last_activity)
) ENGINE=InnoDB;

-- Usuario de la app (cambia la contraseña y el host '%' por la red de tus servidores)
-- CREATE USER 'login_app'@'%' IDENTIFIED BY 'CambiaEstaClave';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON login_app.* TO 'login_app'@'%';

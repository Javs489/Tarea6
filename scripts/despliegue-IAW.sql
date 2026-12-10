-- INSTRUCCIÓN PARA EJECUCIÓN DE SCRIPT EN CLI: sudo mariadb < despliegue-IAW.sql
-- 1. Crear la base de datos "IAW"
CREATE DATABASE IF NOT EXISTS IAW
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- 2. Crear el usuario técnico "php" privilegios mínimos sobre IAW y contraseña "Php2026!"
CREATE USER IF NOT EXISTS 'php'@'localhost' IDENTIFIED BY 'Php2026!';
GRANT SELECT, INSERT, UPDATE, DELETE ON IAW.* TO 'php'@'localhost';
FLUSH PRIVILEGES;

-- 3. Seleccionar la base de datos y crear tabla "usuario", también definir directiva para evitar duplicados en el nombre de usuario (UNIQUE)
USE IAW;

CREATE TABLE IF NOT EXISTS usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(20) NOT NULL DEFAULT 'usuario'
);

-- 4. Insertar el usuario 'Admin' con contraseña '1234'
INSERT INTO usuario (nombre, password, rol)
VALUES ('Admin', '$2y$10$Guha0jbXSQiCNktcdKa8Xeo26dodCA615330pav5G.i2.yIg3rjyC', 'admin')
ON DUPLICATE KEY UPDATE
    password = VALUES(password),
    rol = VALUES(rol);

-- 5. Insertar usuario de prueba 'usuario1' con rol 'usuario' (contraseña: User1234!)
INSERT INTO usuario (nombre, password, rol)
VALUES ('usuario1', '$2y$10$3aGYfrnIdJIiMfbQob2Mwe7kFv7iA12wN5tBXfi5/gkHs0kMWRlC2', 'usuario')
ON DUPLICATE KEY UPDATE
    rol = VALUES(rol);

-- Encriptación de contraseña desde CLI: php -r 'echo password_hash('ContraeñaAEncriptar', PASSWORD_DEFAULT) . PHP_EOL;'
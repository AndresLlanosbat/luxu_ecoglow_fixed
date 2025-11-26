CREATE DATABASE IF NOT EXISTS luxu_ecoglow;
USE luxu_ecoglow;

DROP TABLE IF EXISTS usuarios;
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) UNIQUE NOT NULL,
  clave VARCHAR(255) NOT NULL,
  creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Usuario de prueba: admin / 1234
INSERT INTO usuarios (usuario, clave) VALUES 
('admin', '$2y$10$Y0iX/95B2S/bR5CV2wE8eOkXkp9SjFD6FvY8FRC9kKjIUwL2LQWf6');

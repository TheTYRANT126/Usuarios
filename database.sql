CREATE DATABASE IF NOT EXISTS tienda_computo;
USE tienda_computo;

DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'cajero', 'gerente') NOT NULL
);

INSERT INTO usuarios (nombre, usuario, password, rol) VALUES
('Administrador General', 'admin', '$2y$10$Jd2bCdBYetcn/97EW.3.4.0yaDCGCicOXVh957cq1zdPNpZjgDOSy', 'admin'),
('Caja Principal', 'cajero', '$2y$10$GcCjaPiZ5kPxhA39pnr.HO9ufEjcFX1B2c.SzqFRF4zUk.oni8ydG', 'cajero'),
('Gerencia', 'gerente', '$2y$10$PGTQAWLNS.O/IP21I3Eps.qPsWXEcZ0f6wuHYTSHYrlb3ZSYishFK', 'gerente');

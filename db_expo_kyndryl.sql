CREATE DATABASE  Ruleta-kyndryl;


CREATE TABLE  registros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    telefono VARCHAR(30),
    area_trabajo VARCHAR(100) NOT NULL,
    puesto VARCHAR(100) NOT NULL,
    tipo_empresa VARCHAR(20) NOT NULL,
    portafolio VARCHAR(200) NOT NULL,
    partnership VARCHAR(10) NOT NULL,
    llamada VARCHAR(20) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE  ganadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    fecha_ganador TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

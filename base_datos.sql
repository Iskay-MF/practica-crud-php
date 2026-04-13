CREATE DATABASE IF NOT EXISTS practica_web_db; 
USE practica_web_db; 
CREATE TABLE equipos_laboratorio ( id INT AUTO_INCREMENT PRIMARY KEY, numero_serie VARCHAR(50) UNIQUE NOT NULL, nombre_equipo VARCHAR(100) NOT NULL, tipo ENUM('Computadora', 'Proyector', 'Servidor', 'Redes') NOT NULL, fecha_adquisicion DATE NOT NULL, estado_operativo TINYINT(1) DEFAULT 1 COMMENT '1: Activo, 0: En Reparación' ); CREATE TABLE eventos_academicos ( id INT AUTO_INCREMENT PRIMARY KEY, titulo_evento VARCHAR(150) NOT NULL, descripcion TEXT, fecha_evento DATETIME NOT NULL, modalidad ENUM('Presencial', 'Virtual', 'Híbrido') NOT NULL, cupo_maximo INT NOT NULL );


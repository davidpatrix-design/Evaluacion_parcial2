CREATE DATABASE IF NOT EXISTS gestion_escolar CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE gestion_escolar;

CREATE TABLE IF NOT EXISTS Estudiantes (
  estudiante_id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  apellido VARCHAR(100) NOT NULL,
  fecha_nacimiento DATE NOT NULL,
  grado VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS Profesores (
  profesor_id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  apellido VARCHAR(100) NOT NULL,
  especialidad VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL
);

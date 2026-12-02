-- Aquí preparo la base de datos principal del proyecto.
CREATE DATABASE IF NOT EXISTS mundo_anime
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE mundo_anime;
-- Aquí creo la tabla principal donde guardo a los usuarios.
CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  usuario VARCHAR(60) NOT NULL,
  correo VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  comunidad VARCHAR(100) NOT NULL DEFAULT 'Clan Uchiha',
  rol VARCHAR(30) NOT NULL DEFAULT 'Miembro',
  estado VARCHAR(30) NOT NULL DEFAULT 'Activo'
);
-- Aquí creo la tabla principal donde guardo los grupos publicados.
CREATE TABLE IF NOT EXISTS grupos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  anime VARCHAR(100) NOT NULL,
  nombre_grupo VARCHAR(150) NOT NULL,
  enlace VARCHAR(255) NOT NULL,
  descripcion TEXT NOT NULL,
  autor VARCHAR(100) NOT NULL,
  miembros INT NOT NULL DEFAULT 1
);
-- Aquí creo la tabla principal donde guardo los reportes.
CREATE TABLE IF NOT EXISTS reportes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(60) NOT NULL,
  comunidad VARCHAR(100) NOT NULL,
  motivo TEXT NOT NULL,
  estado VARCHAR(30) NOT NULL DEFAULT 'Pendiente'
);

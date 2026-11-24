-- Carthago legacy — utilisateurs de la console
CREATE DATABASE IF NOT EXISTS carthago_legacy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE carthago_legacy;

CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(64) UNIQUE NOT NULL,
  password_hash VARCHAR(64) NOT NULL,
  role VARCHAR(32) NOT NULL
);

INSERT INTO users (username, password_hash, role) VALUES
('admin',       MD5('V7m!zQ$2Rw9#Lp4X'), 'admin'),
('maintenance', MD5('Maintenance#2024'), 'tech'),
('archiviste',  MD5('Arch!ve2019?'),     'tech');

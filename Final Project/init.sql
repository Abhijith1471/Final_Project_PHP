-- init.sql: create database and tables
CREATE DATABASE IF NOT EXISTS php_crud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE php_crud;
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  avatar VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS content (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  body TEXT NOT NULL,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
-- Example admin user (password: password123)
INSERT INTO users (name, email, password) VALUES ('Admin','admin@example.com', '$2y$10$abcdefghijklmnopqrstuv'); -- replace with real hash

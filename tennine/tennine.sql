-- Создание базы данных
CREATE DATABASE IF NOT EXISTS tennine CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE tennine;

-- Таблица пользователей
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
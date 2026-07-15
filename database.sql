-- database.sql
-- Student Management System - database aur table create karne ke liye

CREATE DATABASE IF NOT EXISTS student_management;
USE student_management;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    age INT NOT NULL,
    city VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- test karne ke liye kuch sample records (optional)
INSERT INTO users (name, email, age, city) VALUES
('Ali Raza', 'ali.raza@example.com', 21, 'Jhang'),
('Sara Khan', 'sara.khan@example.com', 23, 'Lahore'),
('Bilal Ahmed', 'bilal.ahmed@example.com', 20, 'Faisalabad');

CREATE DATABASE IF NOT EXISTS book_management_system;

USE book_management_system;

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    publish_date DATE NOT NULL,
    book_cover_url VARCHAR(255) DEFAULT NULL,
    isbn VARCHAR(50) DEFAULT NULL,
    publisher VARCHAR(150) DEFAULT NULL,
    language VARCHAR(100) DEFAULT NULL,
    pages INT DEFAULT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

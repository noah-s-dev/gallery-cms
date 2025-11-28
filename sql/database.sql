-- Gallery CMS Database Schema
-- Create database and tables for the Gallery Content Management System

CREATE DATABASE IF NOT EXISTS gallery_cms;
USE gallery_cms;

-- Admin users table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

-- Images table
CREATE TABLE IF NOT EXISTS images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    caption TEXT,
    file_size INT NOT NULL,
    mime_type VARCHAR(50) NOT NULL,
    width INT,
    height INT,
    uploaded_by INT,
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (uploaded_by) REFERENCES admins(id) ON DELETE SET NULL
);

-- Gallery categories table (optional for future expansion)
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Image categories relationship table (optional for future expansion)
CREATE TABLE IF NOT EXISTS image_categories (
    image_id INT,
    category_id INT,
    PRIMARY KEY (image_id, category_id),
    FOREIGN KEY (image_id) REFERENCES images(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Insert default admin user (password: admin123)
-- Password hash for 'admin123' using PHP password_hash()
INSERT INTO admins (username, password, email) VALUES 
('admin', '$2y$10$baTlwee9XEEdymF/FSJnEOLiVVPLlhuxiYTfvdbKncUzvi2e7yU5C', 'admin@gallery.com');

-- Create indexes for better performance
CREATE INDEX idx_images_upload_date ON images(upload_date);
CREATE INDEX idx_images_active ON images(is_active);
CREATE INDEX idx_admins_username ON admins(username);


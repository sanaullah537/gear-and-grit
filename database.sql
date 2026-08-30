-- =========================================================
-- Gear & Grit Bicycle Repair — Database Schema
-- Import this file in phpMyAdmin (or `mysql -u root -p < database.sql`)
-- =========================================================

CREATE DATABASE IF NOT EXISTS gear_and_grit CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gear_and_grit;

-- ---------------------------------------------------------
-- 1. admin_users — logins for the admin panel
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- bcrypt hash
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- NOTE: No admin user is inserted here. After importing this file, open
-- setup_admin.php in your browser ONCE to create the default admin login
-- (username: admin / password: admin123). This guarantees the password
-- hash is generated correctly by your PHP version. Delete setup_admin.php
-- afterwards for security.

-- ---------------------------------------------------------
-- 2. categories — groups services (e.g. Repairs, Tune-Ups, Custom Builds)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

INSERT INTO categories (name) VALUES
('Repairs'), ('Tune-Ups'), ('Custom Builds');

-- ---------------------------------------------------------
-- 3. services — the shop's services/products, tied to a category
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) DEFAULT 0.00,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

INSERT INTO services (category_id, name, description, price, image) VALUES
(1, 'Flat Tire Repair', 'Tube patch or replacement, tire inspection, and pressure check.', 15.00, NULL),
(2, 'Full Tune-Up', 'Gear indexing, brake adjustment, chain lube, and a full safety check.', 55.00, NULL),
(3, 'Custom Commuter Build', 'Ground-up build with parts chosen for your commute and budget.', 350.00, NULL);

-- ---------------------------------------------------------
-- 4. gallery — work photos, optionally linked to a service
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_id INT DEFAULT NULL,
    caption VARCHAR(255),
    image VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL
);

-- ---------------------------------------------------------
-- 5. contact_messages — submissions from the public contact form
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Smart Pharmacy Management System Database

CREATE DATABASE IF NOT EXISTS pharmacy_system;
USE pharmacy_system;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','pharmacist') NOT NULL
);

-- Medicines Table
CREATE TABLE medicines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    batch_number VARCHAR(50),
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    expiry_date DATE NOT NULL,
    shelf_number VARCHAR(20),
    box_number VARCHAR(20),
    manufacturer VARCHAR(100),
    date_added DATE NOT NULL
);

-- Billing Table
CREATE TABLE bills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bill_number VARCHAR(20) NOT NULL UNIQUE,
    customer_name VARCHAR(100) NOT NULL,
    billing_date DATETIME NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_mode ENUM('Cash','Card','UPI') NOT NULL,
    pharmacist_id INT,
    FOREIGN KEY (pharmacist_id) REFERENCES users(id)
);

-- Bill Items Table
CREATE TABLE bill_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bill_id INT,
    medicine_id INT,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (bill_id) REFERENCES bills(id),
    FOREIGN KEY (medicine_id) REFERENCES medicines(id)
);

-- Expiry Log Table
CREATE TABLE expiry_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medicine_id INT,
    batch_number VARCHAR(50),
    expiry_date DATE,
    current_date DATE,
    status ENUM('Expired','Near Expiry','Valid'),
    highlight_colour ENUM('Red','Yellow','None'),
    action_taken ENUM('Remove','Replace','Ignore'),
    remarks VARCHAR(255),
    log_date DATETIME NOT NULL,
    FOREIGN KEY (medicine_id) REFERENCES medicines(id)
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL
);

-- Insert admin account
INSERT INTO users (username, password, role) VALUES
('admin', 'admin_password', 'admin');

-- Insert user account
INSERT INTO users (username, password, role) VALUES
('user', 'user_password', 'user');
-- Rent.sql (import this in phpMyAdmin)
CREATE DATABASE IF NOT EXISTS Rent;
USE Rent;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  userId VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','renter') NOT NULL,
  renter_id INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS renters (
  id INT AUTO_INCREMENT PRIMARY KEY,
  renter_name VARCHAR(100),
  guardian_name VARCHAR(100),
  family_members_count INT,
  phone_number VARCHAR(15),
  photo VARCHAR(255),
  native_address TEXT,
  rent_amount DECIMAL(10,2),
  rent_paid_date DATE,
  rent_status VARCHAR(20),
  admission_date DATE,
  vacate_date DATE,
  current_bill_amount DECIMAL(10,2),
  current_bill_paid_date DATE,
  bore_bill_amount DECIMAL(10,2),
  bore_bill_paid_date DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- default admin with plain password '1234'
INSERT INTO users (userId, password, role) VALUES ('admin','1234','admin')
ON DUPLICATE KEY UPDATE password='1234', role='admin';

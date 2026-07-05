CREATE DATABASE IF NOT EXISTS clinic_lab06_crm
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE clinic_lab06_crm;

DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS patients;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30),
    specialty ENUM('general','dental','dermatology','pediatrics','cardiology','nutrition') NOT NULL DEFAULT 'general',
    status ENUM('new','contacted','booked','inactive') NOT NULL DEFAULT 'new',
    note TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL,
    UNIQUE KEY unique_patient_email (email),
    INDEX idx_patients_created_at (created_at),
    INDEX idx_patients_status_created_at (status, created_at),
    INDEX idx_patients_specialty_created_at (specialty, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_code VARCHAR(50) NOT NULL,
    patient_id INT NULL,
    patient_name VARCHAR(120) NOT NULL,
    patient_email VARCHAR(150),
    phone VARCHAR(30),
    specialty ENUM('general','dental','dermatology','pediatrics','cardiology','nutrition') NOT NULL DEFAULT 'general',
    appointment_date DATE NOT NULL,
    status ENUM('pending','confirmed','completed','cancelled','no_show') NOT NULL DEFAULT 'pending',
    note TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL,
    UNIQUE KEY unique_appointment_code (appointment_code),
    INDEX idx_appointments_created_at (created_at),
    INDEX idx_appointments_status_date (status, appointment_date),
    INDEX idx_appointments_patient_email (patient_email),
    INDEX idx_appointments_date (appointment_date),
    CONSTRAINT fk_appointments_patient_id
        FOREIGN KEY (patient_id) REFERENCES patients(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

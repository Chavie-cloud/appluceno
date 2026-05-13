CREATE DATABASE IF NOT EXISTS registrar_booking_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE registrar_booking_system;

DROP TABLE IF EXISTS audit_logs;
DROP TABLE IF EXISTS uploaded_documents;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS schedules;
DROP TABLE IF EXISTS appointment_types;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS admins;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_no VARCHAR(50) NOT NULL UNIQUE,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(40) NOT NULL,
    course VARCHAR(120) NOT NULL,
    year_level VARCHAR(40) NOT NULL,
    password VARCHAR(255) NOT NULL,
    reset_token VARCHAR(120) NULL,
    status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE appointment_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL UNIQUE,
    description TEXT NULL,
    daily_limit INT NOT NULL DEFAULT 20,
    requirements TEXT NULL,
    status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_type_id INT NULL,
    schedule_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    slot_limit INT NOT NULL DEFAULT 5,
    status ENUM('Open','Closed') NOT NULL DEFAULT 'Open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_type_id) REFERENCES appointment_types(id) ON DELETE SET NULL
);

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference_no VARCHAR(40) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    appointment_type_id INT NOT NULL,
    schedule_id INT NOT NULL,
    purpose TEXT NOT NULL,
    status ENUM('Pending','Approved','Rejected','Cancelled','Completed') NOT NULL DEFAULT 'Pending',
    admin_notes TEXT NULL,
    email_sent TINYINT(1) NOT NULL DEFAULT 0,
    sms_sent TINYINT(1) NOT NULL DEFAULT 0,
    attended_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_type_id) REFERENCES appointment_types(id) ON DELETE CASCADE,
    FOREIGN KEY (schedule_id) REFERENCES schedules(id) ON DELETE CASCADE
);

CREATE TABLE uploaded_documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
);

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    type VARCHAR(40) NOT NULL DEFAULT 'info',
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    actor_type ENUM('student','admin','system') NOT NULL,
    actor_id INT NOT NULL DEFAULT 0,
    action VARCHAR(150) NOT NULL,
    details TEXT NULL,
    ip_address VARCHAR(60) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins (full_name, email, password) VALUES
('Registrar Administrator', 'luceno@gmail.com', '$2y$10$R9N1MiBSRYABW1Vvy5HETulPhn9iQw3avQXW966MfYBKYoiUpEztK');

INSERT INTO appointment_types (name, description, daily_limit, requirements) VALUES
('Enrollment Concerns', 'Enrollment verification, correction, and academic record updates.', 30, 'Student ID, latest registration form'),
('Request TOR', 'Transcript of Records processing and release appointment.', 20, 'Valid ID, clearance, request form'),
('Request Diploma', 'Diploma claiming and verification appointment.', 15, 'Valid ID, authorization letter if representative'),
('Good Moral Certificate', 'Good moral certificate request and release.', 25, 'Student ID, request form'),
('ID Validation', 'Student ID validation and replacement support.', 40, 'Current ID or affidavit of loss'),
('Subject Evaluation', 'Subject crediting, evaluation, and curriculum concern.', 20, 'Grade report, curriculum checklist'),
('Scholarship Concerns', 'Scholarship document validation and registrar certification.', 18, 'Scholarship form, grades'),
('Clearance Signing', 'Registrar clearance review and signing.', 35, 'Clearance form, student ID'),
('Other Registrar Services', 'Other registrar-related requests.', 20, 'Supporting documents');

INSERT INTO schedules (appointment_type_id, schedule_date, start_time, end_time, slot_limit) VALUES
(1, CURDATE() + INTERVAL 1 DAY, '08:00:00', '10:00:00', 8),
(2, CURDATE() + INTERVAL 1 DAY, '10:00:00', '12:00:00', 6),
(3, CURDATE() + INTERVAL 2 DAY, '13:00:00', '15:00:00', 5),
(4, CURDATE() + INTERVAL 2 DAY, '15:00:00', '17:00:00', 8),
(5, CURDATE() + INTERVAL 3 DAY, '08:00:00', '11:00:00', 12),
(6, CURDATE() + INTERVAL 3 DAY, '13:00:00', '16:00:00', 6);

-- ============================================================
-- University Admission Portal - MariaDB Setup
-- Educational / Cybersecurity Lab - Intentionally Vulnerable
-- ============================================================

CREATE DATABASE IF NOT EXISTS admission_portal;
USE admission_portal;

-- Users table (students & admins)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    role ENUM('student', 'admin') DEFAULT 'student',
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Applications table
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    applicant_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    address TEXT,
    program VARCHAR(100),
    gpa DECIMAL(3,2),
    statement TEXT,
    status ENUM('Pending', 'Under Review', 'Accepted', 'Rejected') DEFAULT 'Pending',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Announcements table
CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    author VARCHAR(100),
    posted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- CSRF tokens table (intentionally weak implementation for lab)
CREATE TABLE IF NOT EXISTS csrf_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    token VARCHAR(64),
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- Seed Data
-- ============================================================

-- Admin user (password: admin123 - stored in plain text intentionally)
INSERT INTO users (username, password, email, role, full_name) VALUES
('admin', 'admin123', 'admin@university.edu', 'admin', 'Admin User'),
('john_doe', 'password123', 'john@example.com', 'student', 'John Doe'),
('jane_smith', 'jane2024', 'jane@example.com', 'student', 'Jane Smith');

-- Sample applications
INSERT INTO applications (user_id, applicant_name, email, phone, date_of_birth, gender, address, program, gpa, statement, status) VALUES
(2, 'John Doe', 'john@example.com', '01712345678', '2002-05-14', 'Male', '12 Mirpur Road, Dhaka', 'Computer Science', 3.75, 'I am passionate about technology and hope to contribute to the field.', 'Under Review'),
(3, 'Jane Smith', 'jane@example.com', '01812345678', '2003-03-22', 'Female', '45 Dhanmondi, Dhaka', 'Electrical Engineering', 3.90, 'Engineering has always fascinated me since childhood.', 'Accepted');

-- Sample announcements
INSERT INTO announcements (title, content, author) VALUES
('Admission Open 2024-25', 'Applications for the academic year 2024-25 are now open. Apply before December 31, 2024.', 'Admin'),
('Scholarship Opportunities', 'Merit-based scholarships are available for top applicants. GPA of 3.8 or above qualifies.', 'Admin'),
('Entrance Exam Schedule', 'Entrance examinations will be held on January 15-16, 2025. Admit cards will be sent by email.', 'Admin');

-- Sample contact messages
INSERT INTO contact_messages (name, email, subject, message) VALUES
('Test User', 'test@test.com', 'Query about CS program', 'I would like to know the intake capacity for CS this year.');

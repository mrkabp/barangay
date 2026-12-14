-- sql/barangay_db.sql
-- Import this file in phpMyAdmin (Import tab) to create the database.
-- Sample logins:  admin / Brgy@Admin2026    staff / Brgy#Staff2026

CREATE DATABASE IF NOT EXISTS barangay_db;
USE barangay_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email_address VARCHAR(100) NOT NULL UNIQUE,
    role VARCHAR(20) NOT NULL DEFAULT 'resident',      -- resident, staff, admin
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE households (
    id INT AUTO_INCREMENT PRIMARY KEY,
    household_name VARCHAR(100) NOT NULL,
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE residents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL UNIQUE,
    household_id INT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    birthdate DATE NOT NULL,
    sex VARCHAR(10),
    contact_number VARCHAR(20),
    education_level VARCHAR(30),
    socioeconomic_status VARCHAR(30),
    created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (household_id) REFERENCES households(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE programs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(30) NOT NULL,                          -- Scholarship, Financial Assistance, Government Benefit
    title VARCHAR(150) NOT NULL,
    description TEXT,
    qualifications TEXT,
    requirements TEXT,
    min_age INT NULL,
    max_age INT NULL,
    education_level VARCHAR(30) DEFAULT 'Any',
    socioeconomic_status VARCHAR(30) DEFAULT 'Any',
    status VARCHAR(20) DEFAULT 'open',                  -- open, closed
    deadline DATE NOT NULL,
    posted_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (posted_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    program_id INT NOT NULL,
    resident_id INT NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',               -- pending, approved, rejected
    remarks TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_by INT NULL,
    reviewed_at DATETIME NULL,
    FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE CASCADE,
    FOREIGN KEY (resident_id) REFERENCES residents(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    details TEXT,
    status VARCHAR(20) DEFAULT 'published',             -- published, draft
    posted_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (posted_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE concerns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resident_id INT NOT NULL,
    type VARCHAR(20) DEFAULT 'Concern',                 -- Concern, Suggestion
    title VARCHAR(150) NOT NULL,
    details TEXT,
    status VARCHAR(20) DEFAULT 'pending',               -- pending, in review, resolved
    updated_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (resident_id) REFERENCES residents(id) ON DELETE CASCADE,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action VARCHAR(50) NOT NULL,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Sample data so the app is not empty on first run
INSERT INTO users (username, password_hash, email_address, role) VALUES
('admin', '$2y$10$x05LtLJTChq49T2fCJLOmegdGku4Oxt6awujkfi8qx8m5.hkgOHkS', 'admin@barangay.local', 'admin'),
('staff', '$2y$10$xL2jFvkJUpSLPduvJO2nVuOo5OyHHF192ZwwOUQcrIMedThaovXOm', 'staff@barangay.local', 'staff');

INSERT INTO programs (type, title, description, qualifications, requirements, min_age, max_age, education_level, socioeconomic_status, deadline, posted_by) VALUES
('Scholarship', 'Barangay College Scholarship', 'Financial support for deserving college students.', 'Resident of the barangay, college student, low income family.', 'Barangay clearance, copy of grades, certificate of indigency.', 16, 30, 'College', 'Low Income', '2027-12-31', 2),
('Financial Assistance', 'Emergency Cash Aid', 'One-time cash aid for families in need.', 'Any resident from a low income household.', 'Valid ID and barangay clearance.', 18, NULL, 'Any', 'Low Income', '2027-12-31', 2);

INSERT INTO announcements (title, details, posted_by) VALUES
('Welcome to the Barangay Utility App', 'Residents can now check scholarships, financial aid and benefits online.', 2);

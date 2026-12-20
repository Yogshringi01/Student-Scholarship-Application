
-- ScholarBridge
-- Student Scholarship Application Portal
-- BCSL504 Web Programming Lab
-- Programming Assignment 2

CREATE TABLE IF NOT EXISTS applications (

    id INT AUTO_INCREMENT PRIMARY KEY,

    full_name VARCHAR(100) NOT NULL,

    email VARCHAR(100) NOT NULL,

    phone VARCHAR(15) NOT NULL,

    dob DATE NOT NULL,

    gender VARCHAR(20) NOT NULL,

    college VARCHAR(150) NOT NULL,

    course VARCHAR(100) NOT NULL,

    cgpa DECIMAL(4,2) NOT NULL,

    family_income DECIMAL(12,2) NOT NULL,

    scholarship_type VARCHAR(255) NOT NULL,

    marksheet VARCHAR(255),

    status VARCHAR(20) DEFAULT 'Pending',

    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

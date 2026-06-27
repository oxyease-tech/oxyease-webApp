-- ═══════════════════════════════════════════════════════════
-- OxyEase Sales Tracker - Database Setup
-- Run this in GoDaddy cPanel → phpMyAdmin
-- ═══════════════════════════════════════════════════════════

-- HOSPITALS TABLE
CREATE TABLE IF NOT EXISTS hospitals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    area VARCHAR(255),
    city VARCHAR(255),
    type VARCHAR(100),
    contact VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- DOCTORS TABLE
CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    specialty VARCHAR(255),
    hospital_id INT,
    phone VARCHAR(50),
    email VARCHAR(255),
    referral_score INT DEFAULT 0,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (hospital_id) REFERENCES hospitals(id) ON DELETE SET NULL
);

-- VISITS TABLE
CREATE TABLE IF NOT EXISTS visits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visit_date DATE NOT NULL,
    doctor_id INT,
    hospital_id INT,
    purpose VARCHAR(100),
    products TEXT,
    status VARCHAR(50),
    outcome VARCHAR(100),
    follow_up DATE,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE SET NULL,
    FOREIGN KEY (hospital_id) REFERENCES hospitals(id) ON DELETE SET NULL
);

-- REFERRALS TABLE
CREATE TABLE IF NOT EXISTS referrals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    referral_date DATE NOT NULL,
    doctor_id INT,
    patient_name VARCHAR(255),
    product VARCHAR(255),
    status VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE SET NULL
);

-- SAMPLE DATA (optional - delete if not needed)
INSERT INTO hospitals (name, area, city, type) VALUES
('City Medical Center', 'Andheri', 'Mumbai', 'Private Hospital'),
('Apollo Hospital', 'Bandra', 'Mumbai', 'Private Hospital');

INSERT INTO doctors (name, specialty, hospital_id, phone, referral_score) VALUES
('Dr. Aisha Patel', 'Pulmonologist', 1, '9876543210', 3),
('Dr. Rohan Mehta', 'General Physician', 2, '9123456780', 1);

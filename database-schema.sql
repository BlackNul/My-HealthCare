-- My HealthCare Database Schema
-- Based on the ER diagram from the project report

-- Drop existing tables if they exist (in reverse order of foreign key dependencies)
DROP TABLE IF EXISTS goals;
DROP TABLE IF EXISTS reminders;
DROP TABLE IF EXISTS smartwatch_calories;
DROP TABLE IF EXISTS smartwatch_steps;
DROP TABLE IF EXISTS smartwatch_sleep;
DROP TABLE IF EXISTS smartwatch_heart_rate;
DROP TABLE IF EXISTS smartwatch_activity;
DROP TABLE IF EXISTS smartwatch_devices;
DROP TABLE IF EXISTS activity_logs;
DROP TABLE IF EXISTS vaccinations;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS medications;
DROP TABLE IF EXISTS allergies;
DROP TABLE IF EXISTS medical_conditions;
DROP TABLE IF EXISTS health_records;
DROP TABLE IF EXISTS user_settings;
DROP TABLE IF EXISTS personal_info;
DROP TABLE IF EXISTS users;

-- Table: users (Main user authentication table)
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: personal_info (User personal details)
CREATE TABLE personal_info (
    info_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100),
    date_of_birth DATE,
    gender ENUM('male', 'female', 'other'),
    blood_group ENUM('A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'),
    height_cm INT,
    weight_kg DECIMAL(5,2),
    activity_level ENUM('sedentary', 'light', 'moderate', 'active', 'very-active'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table: user_settings (User preferences)
CREATE TABLE user_settings (
    setting_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    theme ENUM('light', 'dark') DEFAULT 'light',
    notifications_enabled BOOLEAN DEFAULT TRUE,
    reminders_enabled BOOLEAN DEFAULT TRUE,
    language VARCHAR(10) DEFAULT 'en',
    timezone VARCHAR(50) DEFAULT 'UTC',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table: health_records (General health records)
CREATE TABLE health_records (
    record_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    record_type ENUM('blood-pressure', 'blood-sugar', 'cholesterol', 'weight', 'height') NOT NULL,
    record_value VARCHAR(50) NOT NULL,
    record_date DATE NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table: medical_conditions (User medical conditions)
CREATE TABLE medical_conditions (
    condition_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    condition_name VARCHAR(100) NOT NULL,
    diagnosis_date DATE,
    status ENUM('active', 'resolved', 'chronic') DEFAULT 'active',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table: blood_donations (Blood donation records)
CREATE TABLE blood_donations (
    donation_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    donation_date DATE NOT NULL,
    location VARCHAR(100),
    status ENUM('completed', 'pending', 'cancelled') DEFAULT 'completed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table: blood_bank (Blood bank matching system)
CREATE TABLE blood_bank (
    record_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    blood_group ENUM('A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-') NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    city VARCHAR(50),
    last_donation DATE,
    availability ENUM('available', 'unavailable') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table: allergies (User allergies)
CREATE TABLE allergies (
    allergy_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    allergy_name VARCHAR(100) NOT NULL,
    severity ENUM('mild', 'moderate', 'severe') DEFAULT 'moderate',
    reaction TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table: medications (User medications)
CREATE TABLE medications (
    med_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    medication_name VARCHAR(100) NOT NULL,
    dosage VARCHAR(50) NOT NULL,
    frequency ENUM('once-daily', 'twice-daily', 'three-times-daily', 'as-needed') DEFAULT 'once-daily',
    start_date DATE,
    end_date DATE,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table: appointments (Doctor appointments)
CREATE TABLE appointments (
    appt_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    doctor_name VARCHAR(100) NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    appointment_type ENUM('checkup', 'followup', 'consultation', 'procedure') DEFAULT 'checkup',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table: vaccinations (Vaccination records)
CREATE TABLE vaccinations (
    vac_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    vaccine_name VARCHAR(100) NOT NULL,
    vaccination_date DATE NOT NULL,
    dose_number INT,
    location VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table: activity_logs (General activity logs)
CREATE TABLE activity_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    activity_type VARCHAR(50) NOT NULL,
    duration_minutes INT,
    calories_burned INT,
    activity_date DATE NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table: smartwatch_devices (Connected smartwatch devices)
CREATE TABLE smartwatch_devices (
    device_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    device_name VARCHAR(100),
    model VARCHAR(100),
    status ENUM('active', 'inactive') DEFAULT 'active',
    battery_percentage INT,
    last_synced TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table: smartwatch_activity (Activity data from smartwatch)
CREATE TABLE smartwatch_activity (
    activity_id INT AUTO_INCREMENT PRIMARY KEY,
    device_id INT NOT NULL,
    activity_type VARCHAR(50) NOT NULL,
    duration_minutes INT,
    distance_km DECIMAL(6,2),
    calories_burned INT,
    activity_timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (device_id) REFERENCES smartwatch_devices(device_id) ON DELETE CASCADE
);

-- Table: smartwatch_heart_rate (Heart rate data from smartwatch)
CREATE TABLE smartwatch_heart_rate (
    rate_id INT AUTO_INCREMENT PRIMARY KEY,
    device_id INT NOT NULL,
    bpm INT NOT NULL,
    measurement_timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (device_id) REFERENCES smartwatch_devices(device_id) ON DELETE CASCADE
);

-- Table: smartwatch_sleep (Sleep data from smartwatch)
CREATE TABLE smartwatch_sleep (
    sleep_id INT AUTO_INCREMENT PRIMARY KEY,
    device_id INT NOT NULL,
    sleep_stage ENUM('awake', 'light', 'deep', 'rem') NOT NULL,
    duration_minutes INT,
    sleep_timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (device_id) REFERENCES smartwatch_devices(device_id) ON DELETE CASCADE
);

-- Table: smartwatch_steps (Step count data from smartwatch)
CREATE TABLE smartwatch_steps (
    steps_id INT AUTO_INCREMENT PRIMARY KEY,
    device_id INT NOT NULL,
    step_count INT NOT NULL,
    measurement_timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (device_id) REFERENCES smartwatch_devices(device_id) ON DELETE CASCADE
);

-- Table: smartwatch_calories (Calorie data from smartwatch)
CREATE TABLE smartwatch_calories (
    cal_id INT AUTO_INCREMENT PRIMARY KEY,
    device_id INT NOT NULL,
    calories_burned INT NOT NULL,
    measurement_timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (device_id) REFERENCES smartwatch_devices(device_id) ON DELETE CASCADE
);

-- Table: goals (User health goals)
CREATE TABLE goals (
    goal_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    goal_name VARCHAR(100) NOT NULL,
    category ENUM('fitness', 'nutrition', 'sleep', 'mental-health', 'medical') NOT NULL,
    target_value DECIMAL(10,2) NOT NULL,
    unit VARCHAR(20) NOT NULL,
    frequency ENUM('daily', 'weekly', 'monthly', 'one-time') NOT NULL,
    deadline DATE,
    current_progress DECIMAL(10,2) DEFAULT 0,
    status ENUM('active', 'in-progress', 'achieved', 'missed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table: reminders (User reminders and notifications)
CREATE TABLE reminders (
    reminder_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    reminder_type ENUM('medication', 'appointment', 'goal', 'general') NOT NULL,
    remind_at DATETIME NOT NULL,
    is_recurring BOOLEAN DEFAULT FALSE,
    recurrence_pattern ENUM('daily', 'weekly', 'monthly') DEFAULT NULL,
    is_completed BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Indexes for better query performance
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_personal_info_user_id ON personal_info(user_id);
CREATE INDEX idx_health_records_user_id ON health_records(user_id);
CREATE INDEX idx_medical_conditions_user_id ON medical_conditions(user_id);
CREATE INDEX idx_allergies_user_id ON allergies(user_id);
CREATE INDEX idx_medications_user_id ON medications(user_id);
CREATE INDEX idx_appointments_user_id ON appointments(user_id);
CREATE INDEX idx_vaccinations_user_id ON vaccinations(user_id);
CREATE INDEX idx_activity_logs_user_id ON activity_logs(user_id);
CREATE INDEX idx_smartwatch_devices_user_id ON smartwatch_devices(user_id);
CREATE INDEX idx_smartwatch_activity_device_id ON smartwatch_activity(device_id);
CREATE INDEX idx_smartwatch_heart_rate_device_id ON smartwatch_heart_rate(device_id);
CREATE INDEX idx_smartwatch_sleep_device_id ON smartwatch_sleep(device_id);
CREATE INDEX idx_smartwatch_steps_device_id ON smartwatch_steps(device_id);
CREATE INDEX idx_smartwatch_calories_device_id ON smartwatch_calories(device_id);
CREATE INDEX idx_goals_user_id ON goals(user_id);
CREATE INDEX idx_reminders_user_id ON reminders(user_id);
CREATE INDEX idx_reminders_remind_at ON reminders(remind_at);
CREATE INDEX idx_blood_bank_user_id ON blood_bank(user_id);
CREATE INDEX idx_blood_bank_blood_group ON blood_bank(blood_group);
-- Create Database
CREATE DATABASE IF NOT EXISTS climateaware_db;
USE climateaware_db;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin', 'department') DEFAULT 'user',
    department_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Awareness Tips Table
CREATE TABLE awareness_tips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(50),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Precautions Table
CREATE TABLE precautions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    weather_type VARCHAR(50),
    severity VARCHAR(20),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Weather Updates Table
CREATE TABLE weather_updates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    location VARCHAR(100) NOT NULL,
    temperature DECIMAL(5,2),
    humidity DECIMAL(5,2),
    weather_condition VARCHAR(50),
    warning_level VARCHAR(20),
    description TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert Sample Data
INSERT INTO users (fullname, email, password, role) VALUES 
('Admin User', 'admin@climateaware.com', '$2y$10$YourHashedPasswordHere', 'admin'),
('Department Head', 'dept@climateaware.com', '$2y$10$YourHashedPasswordHere', 'department'),
('John Doe', 'user@climateaware.com', '$2y$10$YourHashedPasswordHere', 'user');

-- Sample Awareness Tips
INSERT INTO awareness_tips (title, description, category, created_by) VALUES
('Reduce Carbon Footprint', 'Use public transportation, carpool, or bicycle to reduce carbon emissions.', 'Transportation', 1),
('Save Energy', 'Turn off lights and electronics when not in use. Use energy-efficient appliances.', 'Energy', 1),
('Plant Trees', 'Trees absorb CO2 and provide oxygen. Participate in local tree planting activities.', 'Environment', 1);

-- Sample Precautions
INSERT INTO precautions (title, description, weather_type, severity) VALUES
('Heatwave Safety', 'Stay hydrated, avoid direct sunlight, wear light clothing, and never leave children in cars.', 'Heatwave', 'High'),
('Flood Safety', 'Move to higher ground, avoid walking through floodwater, and keep emergency supplies ready.', 'Flood', 'Extreme'),
('Storm Safety', 'Stay indoors, avoid using electrical appliances, and secure outdoor objects.', 'Storm', 'High');
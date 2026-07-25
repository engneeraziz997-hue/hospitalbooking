-- Create Database
CREATE DATABASE IF NOT EXISTS `hospital_db` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `hospital_db`;

-- Create Doctors Table
CREATE TABLE IF NOT EXISTS `doctors` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `specialization` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create Appointments Table
CREATE TABLE IF NOT EXISTS `appointments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `patient_name` VARCHAR(255) NOT NULL,
    `doctor_id` INT NOT NULL,
    `appointment_time` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Seed Doctors
INSERT INTO `doctors` (`name`, `specialization`) VALUES
('د. أحمد', 'قلبية'),
('د. سارة', 'أطفال'),
('د. محمد', 'عظام'),
('د. فاطمة', 'جلدية')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

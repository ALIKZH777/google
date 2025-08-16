-- Psyno Application Database Schema
-- All dates are in Jalali (Shamsi) calendar format, stored as strings or integers,
-- but it's generally better to store them as standard DATETIME/TIMESTAMP and convert in the application.
-- For simplicity in this example, we might use VARCHAR, but production should use proper date types.

-- Main users table for all roles
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `username` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `user_type` ENUM('user', 'psychologist', 'psychiatrist', 'admin') NOT NULL DEFAULT 'user',
  `gender` ENUM('male', 'female', 'other') NOT NULL,
  `profile_picture_url` VARCHAR(255) DEFAULT 'https://psynoland.ir/default-profile.webp',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Profiles for psychologists and psychiatrists
CREATE TABLE `therapist_profiles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL UNIQUE,
  `license_number` VARCHAR(100) NOT NULL,
  `specialty` VARCHAR(255),
  `bio` TEXT,
  `is_approved` BOOLEAN DEFAULT FALSE,
  `application_notes` TEXT, -- Notes for the admin during application
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Appointments table
CREATE TABLE `appointments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `therapist_id` INT NOT NULL,
  `appointment_time` DATETIME NOT NULL, -- Store in UTC, convert to Shamsi in frontend
  `appointment_type` ENUM('chat', 'in-person') NOT NULL,
  `status` ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`therapist_id`) REFERENCES `users`(`id`)
);

-- Therapist availability
CREATE TABLE `therapist_availability` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `therapist_id` INT NOT NULL,
    `available_datetime` DATETIME NOT NULL, -- Store in UTC
    `is_booked` BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (`therapist_id`) REFERENCES `users`(`id`)
);

-- Journal entries
CREATE TABLE `journals` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `title` VARCHAR(255),
  `content` TEXT NOT NULL,
  `entry_date` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
);

-- Mood tracking
CREATE TABLE `moods` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `mood_feeling` VARCHAR(100) NOT NULL, -- e.g., 'Happy', 'Sad', 'Anxious'
  `mood_date` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
);

-- Tasks assigned by therapists
CREATE TABLE `tasks` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `therapist_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `is_completed` BOOLEAN DEFAULT FALSE,
  `due_date` DATE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`therapist_id`) REFERENCES `users`(`id`)
);

-- Prescriptions by psychiatrists
CREATE TABLE `prescriptions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `psychiatrist_id` INT NOT NULL,
  `medication` VARCHAR(255) NOT NULL,
  `dosage` VARCHAR(255),
  `instructions` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`psychiatrist_id`) REFERENCES `users`(`id`)
);

-- Reviews for therapists
CREATE TABLE `reviews` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `therapist_id` INT NOT NULL,
  `rating` TINYINT NOT NULL, -- 1 to 5 stars
  `comment` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`therapist_id`) REFERENCES `users`(`id`)
);

-- AI Chat Logs
CREATE TABLE `ai_chat_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `message` TEXT NOT NULL,
    `sender` ENUM('user', 'ai') NOT NULL,
    `timestamp` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
);

-- API settings for Admin
CREATE TABLE `api_settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `service_name` VARCHAR(100) NOT NULL UNIQUE, -- e.g., 'gemini', 'chatgpt'
    `api_key` VARCHAR(255) NOT NULL,
    `is_active` BOOLEAN DEFAULT TRUE
);

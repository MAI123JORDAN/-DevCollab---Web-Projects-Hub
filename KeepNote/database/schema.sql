
-- Create the database
CREATE DATABASE IF NOT EXISTS keepnote_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE keepnote_db;


-- USERS TABLE
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    full_name VARCHAR(100) NOT NULL,

    email VARCHAR(255) NOT NULL UNIQUE,

    password_hash VARCHAR(255) NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- NOTES TABLE
CREATE TABLE notes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id INT UNSIGNED NOT NULL,

    title VARCHAR(150) NOT NULL,

    content TEXT NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_notes_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    INDEX idx_notes_user_created (user_id, created_at)
) ENGINE=InnoDB;

-- Update database note table
USE keepnote_db;

ALTER TABLE notes
ADD COLUMN archived_at DATETIME NULL DEFAULT NULL
AFTER updated_at;

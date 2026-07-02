-- Katrina Portfolio Database Schema
-- MySQL 5.7+ / MariaDB 10.3+

CREATE DATABASE IF NOT EXISTS katrinaport CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE katrinaport;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS reactions;
DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS project_images;
DROP TABLE IF EXISTS portfolio_projects;
DROP TABLE IF EXISTS feedback;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS admins;

SET FOREIGN_KEY_CHECKS = 1;

-- Admin users
CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Site settings (key-value store for CMS content)
CREATE TABLE settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Portfolio projects
CREATE TABLE portfolio_projects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    category VARCHAR(100) DEFAULT 'General',
    featured TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_featured (featured),
    INDEX idx_sort (sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Project images
CREATE TABLE project_images (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id INT UNSIGNED NOT NULL,
    filename VARCHAR(255) NOT NULL,
    alt_text VARCHAR(255) DEFAULT '',
    is_primary TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES portfolio_projects(id) ON DELETE CASCADE,
    INDEX idx_project (project_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Comments on projects
CREATE TABLE comments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) DEFAULT NULL,
    comment TEXT NOT NULL,
    is_approved TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES portfolio_projects(id) ON DELETE CASCADE,
    INDEX idx_project (project_id),
    INDEX idx_approved (is_approved)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Reactions (like, love, clap)
CREATE TABLE reactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id INT UNSIGNED NOT NULL,
    reaction_type ENUM('like', 'love', 'clap') NOT NULL,
    ip_hash VARCHAR(64) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES portfolio_projects(id) ON DELETE CASCADE,
    UNIQUE KEY unique_reaction (project_id, reaction_type, ip_hash),
    INDEX idx_project (project_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Visitor feedback
CREATE TABLE feedback (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_read (is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Password reset tokens
CREATE TABLE password_resets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id INT UNSIGNED NOT NULL,
    token VARCHAR(64) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE CASCADE,
    INDEX idx_token (token),
    INDEX idx_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin credentials are set by install.php
-- Username: admin | Password: Admin@123456 (change after install)
INSERT INTO admins (username, email, password_hash) VALUES
('admin', 'admin@example.com', '$2y$10$placeholder.hash.run.install.php');

-- Default site settings
INSERT INTO settings (setting_key, setting_value) VALUES
('hero_title', 'Hi, I''m Katrina'),
('hero_subtitle', 'Creative Developer & Designer'),
('hero_description', 'I craft beautiful digital experiences that blend creativity with functionality. Welcome to my portfolio.'),
('hero_cta_text', 'View My Work'),
('hero_cta_link', '/portfolio'),
('about_title', 'About Me'),
('about_content', 'I am a passionate creative professional with years of experience in web development, UI/UX design, and digital marketing. I love turning complex problems into simple, beautiful, and intuitive designs.'),
('about_image', ''),
('skills', '["HTML5 & CSS3","JavaScript","PHP & MySQL","UI/UX Design","Responsive Design","Git & Version Control"]'),
('services', '[{"title":"Web Development","description":"Custom websites built with modern technologies and best practices.","icon":"code"},{"title":"UI/UX Design","description":"User-centered designs that are both beautiful and functional.","icon":"palette"},{"title":"Brand Identity","description":"Logo design, brand guidelines, and visual identity systems.","icon":"brush"}]'),
('contact_phone', '+1 (555) 123-4567'),
('contact_email', 'hello@katrinaportfolio.com'),
('contact_address', '123 Creative Street, Design City, DC 12345'),
('social_facebook', 'https://facebook.com'),
('social_twitter', 'https://twitter.com'),
('social_linkedin', 'https://linkedin.com'),
('social_instagram', 'https://instagram.com'),
('social_github', 'https://github.com'),
('footer_text', '© 2026 Katrina Portfolio. All rights reserved.'),
('footer_tagline', 'Crafting digital experiences with passion.');

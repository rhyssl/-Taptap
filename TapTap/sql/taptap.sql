-- TapTap Social Network Database Schema

CREATE DATABASE IF NOT EXISTS taptap_db;
USE taptap_db;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    bio TEXT,
    profile_image VARCHAR(255) DEFAULT 'default-avatar.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Posts table
CREATE TABLE posts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Comments table
CREATE TABLE comments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Likes table
CREATE TABLE likes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_like (post_id, user_id)
);

-- Insert sample data
INSERT INTO users (username, password, full_name, email, bio) VALUES
('john_doe', '$2y$10$YourHashedPasswordHere', 'John Doe', 'john@example.com', 'Software developer and tech enthusiast'),
('jane_smith', '$2y$10$YourHashedPasswordHere', 'Jane Smith', 'jane@example.com', 'Digital artist and designer'),
('bob_wilson', '$2y$10$YourHashedPasswordHere', 'Bob Wilson', 'bob@example.com', 'Travel photographer');

-- Sample posts
INSERT INTO posts (user_id, content, image) VALUES
(1, 'Welcome to TapTap! This is my first post. Excited to be here! 🚀', NULL),
(2, 'Just finished a new digital painting. What do you think? 🎨', NULL),
(1, 'Working on some amazing new features for TapTap! Stay tuned! 💡', NULL),
(3, 'Beautiful sunset at the beach today! 🌅', NULL);
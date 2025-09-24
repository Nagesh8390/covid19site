CREATE DATABASE IF NOT EXISTS covid19_db;
USE covid19_db;

-- Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user'
);

-- Comments
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Insert an admin user (password: admin123)
INSERT INTO users (username,email,password,role)
VALUES ('Admin','admin@site.com', 
        '$2y$10$Wztbk.6vfi4dYrQuB6pVku5TFYwJ7C2m8Xk9pVfD8Y.n5ER13kFZ2',
        'admin');

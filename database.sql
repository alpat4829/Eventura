-- Pastikan Anda sudah membuat database bernama 'eventura_db'
-- CREATE DATABASE eventura_db;
-- USE eventura_db;

-- ----------------------------
-- 1. Tabel users
-- ----------------------------
CREATE TABLE users (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(255) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL, -- Untuk menyimpan hash password
    first_name VARCHAR(255) NOT NULL,
    last_name VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ----------------------------
-- 2. Tabel categories
-- ----------------------------
CREATE TABLE categories (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) UNIQUE NOT NULL,
    slug VARCHAR(255) UNIQUE, -- Opsional, untuk URL yang lebih bagus
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ----------------------------
-- 3. Tabel events
-- ----------------------------
CREATE TABLE events (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    organizer_id INT(11) NOT NULL,
    category_id INT(11) NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    location VARCHAR(255),
    image_url VARCHAR(255) NOT NULL,
    start_date_time DATETIME NOT NULL,
    end_date_time DATETIME NOT NULL,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    is_free TINYINT(1) NOT NULL DEFAULT 0, -- 1 = Gratis, 0 = Berbayar
    url VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Foreign Keys
    FOREIGN KEY (organizer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
);

-- ----------------------------
-- 4. Tabel registrations
-- ----------------------------
CREATE TABLE registrations (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    user_id INT(11) NOT NULL,
    event_id INT(11) NOT NULL,
    registration_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    payment_status ENUM('pending', 'completed', 'failed') NOT NULL DEFAULT 'pending',
    transaction_id VARCHAR(255),
    amount_paid DECIMAL(10, 2),
    
    -- Kombinasi user_id dan event_id harus unik (agar user tidak daftar 2x)
    UNIQUE KEY unique_registration (user_id, event_id),
    
    -- Foreign Keys
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);
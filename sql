CREATE DATABASE IF NOT EXISTS Garbages;

USE Garbages;

-- =====================================
-- ADMINS
-- =====================================

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- USERS
-- =====================================

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    telephone VARCHAR(20) NOT NULL,
    location VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- USER PROFILES
-- =====================================

CREATE TABLE user_profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL UNIQUE,

    house_number VARCHAR(50) NOT NULL UNIQUE,

    owner_name VARCHAR(100) NOT NULL,

    phone VARCHAR(20),

    email VARCHAR(100),

    address TEXT,

    profile_image VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

-- =====================================
-- NEIGHBORHOODS
-- =====================================

CREATE TABLE neighborhoods (
    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL UNIQUE,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- HOUSES
-- =====================================

CREATE TABLE houses (
    id INT AUTO_INCREMENT PRIMARY KEY,

    house_number VARCHAR(50) NOT NULL UNIQUE,

    owner_name VARCHAR(100) NOT NULL,

    phone VARCHAR(20),

    neighborhood_id INT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (neighborhood_id)
    REFERENCES neighborhoods(id)
    ON DELETE SET NULL
    ON UPDATE CASCADE
);

-- =====================================
-- STAFF
-- =====================================

CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    phone VARCHAR(20),

    role VARCHAR(50) DEFAULT 'Collector',

    salary DECIMAL(10,2) DEFAULT 0.00,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- VEHICLES
-- =====================================

CREATE TABLE vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,

    vehicle_name VARCHAR(100) NOT NULL,

    vehicle_number VARCHAR(50) NOT NULL UNIQUE,

    driver_name VARCHAR(100),

    capacity INT DEFAULT 0,

    status ENUM('Active','Maintenance','Inactive')
    DEFAULT 'Active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- PAYMENTS
-- HADA WAXAAN KU DARNAY:
-- neighborhood column
-- =====================================

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,

    house_number VARCHAR(50) NOT NULL,

    owner_name VARCHAR(100) NOT NULL,

    neighborhood VARCHAR(100) NOT NULL,

    amount DECIMAL(10,2) NOT NULL,

    payment_date DATE NOT NULL,

    status ENUM('Paid','Pending')
    DEFAULT 'Pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- USER PAYMENTS
-- HADA WAXAAN KU DARNAY:
-- neighborhood column
-- =====================================

CREATE TABLE user_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    house_number VARCHAR(50),

    owner_name VARCHAR(100),

    neighborhood VARCHAR(100) NOT NULL,

    amount DECIMAL(10,2),

    payment_month VARCHAR(50),

    payment_date DATE,

    payment_method ENUM('ZAAD','EVC PLUS','CASH')
    DEFAULT 'ZAAD',

    phone VARCHAR(20),

    transaction_id VARCHAR(100) UNIQUE,

    status ENUM('Paid','Pending')
    DEFAULT 'Pending',

    note TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

-- =====================================
-- ADD PAYMENT USER
-- =====================================

CREATE TABLE add_payment_user (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    house_number VARCHAR(50) NOT NULL,

    owner_name VARCHAR(100) NOT NULL,

    neighborhood VARCHAR(100) NOT NULL,

    amount DECIMAL(10,2) NOT NULL,

    payment_method ENUM('ZAAD','EVC PLUS','CASH')
    NOT NULL,

    phone VARCHAR(20) NOT NULL,

    transaction_id VARCHAR(100)
    NOT NULL UNIQUE,

    status ENUM('Pending','Paid','Rejected')
    DEFAULT 'Pending',

    payment_date DATE NOT NULL,

    note TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

-- =====================================
-- USER COMPLAINTS
-- =====================================

CREATE TABLE user_complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    house_number VARCHAR(50),

    owner_name VARCHAR(100),

    complaint TEXT NOT NULL,

    status ENUM('Pending','Resolved')
    DEFAULT 'Pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

-- =====================================
-- USER SCHEDULES
-- =====================================

CREATE TABLE user_schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,

    district VARCHAR(100),

    neighborhood VARCHAR(100),

    collection_day VARCHAR(20),

    shift VARCHAR(20),

    vehicle_name VARCHAR(100),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- USER RECEIPTS
-- =====================================

CREATE TABLE user_receipts (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    add_payment_user_id INT,

    house_number VARCHAR(50),

    owner_name VARCHAR(100),

    amount DECIMAL(10,2),

    payment_method VARCHAR(50),

    receipt_number VARCHAR(100) UNIQUE,

    status ENUM('Paid','Pending')
    DEFAULT 'Paid',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

    FOREIGN KEY (add_payment_user_id)
    REFERENCES add_payment_user(id)
    ON DELETE SET NULL
    ON UPDATE CASCADE
);

-- =====================================
-- USER NOTIFICATIONS
-- =====================================

CREATE TABLE user_notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,

    sender_type ENUM('Admin','User')
    NOT NULL,

    sender_id INT NOT NULL,

    receiver_type ENUM('Admin','User')
    NOT NULL,

    receiver_id INT NOT NULL,

    title VARCHAR(255) NOT NULL,

    message TEXT NOT NULL,

    status ENUM('Unread','Read')
    DEFAULT 'Unread',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- USER SETTINGS
-- =====================================

CREATE TABLE user_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL UNIQUE,

    dark_mode ENUM('ON','OFF')
    DEFAULT 'OFF',

    language VARCHAR(50)
    DEFAULT 'English',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

-- =====================================
-- COLLECTIONS
-- =====================================

CREATE TABLE collections (
    id INT AUTO_INCREMENT PRIMARY KEY,

    staff_id INT NOT NULL,

    house_number VARCHAR(50) NOT NULL,

    owner_name VARCHAR(100) NOT NULL,

    amount DECIMAL(10,2) NOT NULL,

    collected_on DATE NOT NULL,

    status ENUM('Completed','Pending','Missed')
    DEFAULT 'Pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (staff_id)
    REFERENCES staff(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

-- =====================================
-- STAFF INVOICES
-- =====================================

CREATE TABLE staff_invoices (
    id INT AUTO_INCREMENT PRIMARY KEY,

    staff_id INT NOT NULL,

    amount DECIMAL(10,2) NOT NULL,

    description VARCHAR(255),

    status ENUM('Paid','Pending')
    DEFAULT 'Pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (staff_id)
    REFERENCES staff(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

-- =====================================
-- REPORTS
-- =====================================

CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,

    report_name VARCHAR(100) NOT NULL,

    total_amount DECIMAL(10,2)
    DEFAULT 0.00,

    total_collections INT
    DEFAULT 0,

    report_date DATE NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- DEFAULT ADMIN
-- =====================================

INSERT INTO admins(username,password)
VALUES
('admin','123');

-- =====================================
-- SAMPLE USER
-- =====================================

INSERT INTO users(
    name,
    email,
    telephone,
    location,
    password
)
VALUES
(
    'Nasra User',
    'nasra@gmail.com',
    '0631234567',
    'Hargeisa',
    '123'
);

-- =====================================
-- USER PROFILE
-- =====================================

INSERT INTO user_profiles(
    user_id,
    house_number,
    owner_name,
    phone,
    email,
    address
)
VALUES
(
    1,
    'H001',
    'Nasra User',
    '0631234567',
    'nasra@gmail.com',
    'Hargeisa'
);
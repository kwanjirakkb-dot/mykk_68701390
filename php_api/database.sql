CREATE DATABASE IF NOT EXISTS leave_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE leave_db;

-- ตารางผู้ใช้งาน
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user'
);

-- ตารางใบลา
CREATE TABLE leaves (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    leave_type ENUM('ลาป่วย', 'ลากิจ', 'ลาพักร้อน', 'ลาคลอด') NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('รออนุมัติ', 'อนุมัติ', 'ไม่อนุมัติ') DEFAULT 'รออนุมัติ',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ข้อมูลทดสอบ (รหัสผ่านคือ 1234 ทั้งคู่)
INSERT INTO users (username, password, fullname, role) VALUES 
('admin', '1234', 'ผู้ดูแลระบบ (แอดมิน)', 'admin'),
('user1', '1234', 'สมชาย ใจดี', 'user');
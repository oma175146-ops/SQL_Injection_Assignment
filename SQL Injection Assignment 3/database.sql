-- 1. إنشاء قاعدة البيانات باسم assignment_db
CREATE DATABASE IF NOT EXISTS assignment_db;
USE assignment_db;

-- 2. إنشاء جدول المستخدمين (users)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL
);

-- 3. إضافة بيانات تجريبية (للبحث الطبيعي)
INSERT INTO users (username) VALUES ('ahmed'), ('suhaib'), ('mohammed'), ('ali');
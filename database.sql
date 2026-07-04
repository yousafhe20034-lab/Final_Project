-- 1. إنشاء قاعدة البيانات (إذا لم تكن موجودة)
CREATE DATABASE IF NOT EXISTS school_system;

USE school_system;

-- 3. إنشاء جدول المستخدمين (للمسؤول فقط)
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  ROLE ENUM ('admin', 'user') DEFAULT 'admin',
  image VARCHAR(255) DEFAULT 'default.png',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. إنشاء جدول الصفوف الدراسية
CREATE TABLE classes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  class_name VARCHAR(50) NOT NULL,
  room_number VARCHAR(10)
);

-- 5. إنشاء جدول الطلاب 
CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100),
  phone VARCHAR(20),
  image VARCHAR(255),
  class_id INT,
  FOREIGN KEY (class_id) REFERENCES classes (id) ON DELETE SET NULL
);

-- 6. إنشاء جدول المعلمين
CREATE TABLE teachers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  teacher_name VARCHAR(100) NOT NULL,
  specialization VARCHAR(50),
  salary DECIMAL(10, 2)
);

-- 7. إنشاء جدول مواد 
CREATE TABLE IF NOT EXISTS subjects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  subject_name VARCHAR(100) NOT NULL UNIQUE
);

-- 8. إنشاء جدول العلامات (مرتبط بالطلاب)
DROP TABLE IF EXISTS grades;

CREATE TABLE grades (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT,
  subject_id INT,
  score INT,
  FOREIGN KEY (student_id) REFERENCES students (id) ON DELETE CASCADE,
  FOREIGN KEY (subject_id) REFERENCES subjects (id) ON DELETE CASCADE
);

-- 9. إضافة حساب المسؤول (Admin) فقط
INSERT INTO
  users (
    username,
    password,
    ROLE
  )
VALUES
  ('admin', 'admin123', 'admin');

-- 10. إضافة الصفوف الدراسية المطلوبة
INSERT INTO
  classes (class_name, room_number)
VALUES
  ('عاشر', 'A1'),
  ('حادي عشر', 'B1'),
  ('ثاني عشر', 'C1');
  
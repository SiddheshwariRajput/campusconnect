CREATE DATABASE campusconnect;

USE campusconnect;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    roll_no VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    course VARCHAR(100),
    year INT,
    phone VARCHAR(15)
);

INSERT INTO students
(roll_no, name, email, course, year, phone)
VALUES
('101', 'Rahul Patil', 'rahul@gmail.com',
 'BCA', 2, '9876543210'),

('102', 'Priya Sharma', 'priya@gmail.com',
 'BSc CS', 3, '9876543211');
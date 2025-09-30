CREATE DATABASE IF NOT EXISTS student_system;
USE student_system;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    date_of_birth DATE NOT NULL,
    intake_class VARCHAR(50) NOT NULL,
    department_id INT NOT NULL
);

INSERT INTO students (name, date_of_birth, intake_class, department_id)
VALUES 
('John Doe', '2000-01-01', '2023A', 1),
('Alice', '2001-05-10', '2023A', 1);

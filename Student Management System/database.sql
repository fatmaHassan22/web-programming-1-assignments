CREATE DATABASE student_db;
USE student_db;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    major VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    gpa DECIMAL(3,2) NOT NULL
);

INSERT INTO students (name, email, major, age, gpa) VALUES
('fatma hassan', 'ahmad@gmail.com', 'Computer Science', 20, 3.5),
('alaa hassan', 'sara@gmail.com', 'Information Technology', 21, 3.8),
('Omar Omer', 'omar@gmail.com', 'Software Engineering', 19, 3.2),
('saja Sami', 'lina@gmail.com', 'Computer Science', 20, 3.9),
('nada Adel', 'yousef@gmail.com', 'Cyber Security', 22, 3.1);
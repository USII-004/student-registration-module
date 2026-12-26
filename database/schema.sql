-- this creates a database if it does not already exist
CREATE DATABASE IF NOT EXISTS student_registration
    CHARACTER SET utf8mb4;

USE student_registration;

-- create a table that will hold the details of each student
CREATE TABLE IF NOT EXISTS students (
  -- set the student id to auto increase with every student added
    id INT AUTO_INCREMENT PRIMARY KEY,
  -- admission number is compulsory and should be unique a student and not more than 30 characters  
    admission_number VARCHAR(30) NOT NULL UNIQUE,
  -- compulsory fields are given NOT NULL
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender VARCHAR(10) NOT NULL,
    class_name VARCHAR(30) NOT NULL,
    -- email is not compulsory
    email VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
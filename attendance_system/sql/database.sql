-- Active: 1779589753920@@127.0.0.1@3306@attendance
CREATE DATABASE attendance;
USE attendance;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    password VARCHAR(255),
    role VARCHAR(20)
);

CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    date DATE,
    status VARCHAR(20)
);

INSERT INTO users (username, password, role)
VALUES ('1234', '1234', 'admin');
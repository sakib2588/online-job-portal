-- Run this in phpMyAdmin (http://localhost/phpmyadmin) before testing
CREATE DATABASE IF NOT EXISTS job_portal;
USE job_portal;

CREATE TABLE IF NOT EXISTS applicants (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    email    VARCHAR(100) NOT NULL,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    category VARCHAR(50)  NOT NULL,
    photo    VARCHAR(255) NOT NULL
);

CREATE DATABASE IF NOT EXISTS assignment_db;
USE assignment_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL
);

INSERT INTO users (username) VALUES ('ahmed'), ('suhaib'), ('mohammed'), ('ali');
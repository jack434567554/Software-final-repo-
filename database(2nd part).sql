
CREATE DATABASE IF NOT EXISTS simple_db;

USE simple_db;

CREATE TABLE IF NOT EXISTS recipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    ingredients TEXT NOT NULL,
    preparation_time VARCHAR(50) NOT NULL,
    cooking_time VARCHAR(50) NOT NULL,
    instructions TEXT NOT NULL
);

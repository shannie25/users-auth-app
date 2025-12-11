CREATE DATABASE inventory_db;
USE inventory_db;

CREATE TABLE items (
	product_id VARCHAR (9) PRIMARY KEY,
    name VARCHAR (100) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL (10,2) NOT NULL
);

CREATE TABLE sales (
	id INT AUTO_INCREMENT PRIMARY KEY,
    total_amount DECIMAL(10,2),
    payment DECIMAL(10,2),
    change_amount DECIMAL(10,2),
    sale_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
	user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR (100) UNIQUE,
    email VARCHAR (255) UNIQUE,
    password VARCHAR (255) NOT NULL,
    user_role enum('Admin','Manager','Staff'),
    is_active enum('0','1'),
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
);

SHOW DATABASES;
SHOW TABLES;
SELECT user_id, username, is_active FROM users;
SELECT username, password FROM users;



DELETE FROM users WHERE username = 'annie';
DELETE FROM users WHERE username = 'shann';
DELETE FROM users WHERE username = 'shann25';

SELECT username, password FROM users;
SELECT username, password, user_role, is_active FROM users;

INSERT INTO users (username, email, password, user_role, is_active, created_at)
VALUES (
  'admin',
  'admin@example.com',
  '$2y$10$92IXWE6p5XrQ5Jv1hP/CLuEvQ9r8zj2c1j5x6a3x5Zz1bY1Zz1bY1',
  'Admin',
  1,
  NOW()
);

UPDATE users 
SET password = '$2y$12$aP5Ukbulw8zA1AtRPOcAZ.YPCgd0O5UD3ZollusYmNdxqOro7pQpO

' 
WHERE username = 'annie';

SELECT username, is_active FROM users;


UPDATE users 
SET is_active = '1' 
WHERE username = 'annie';

SELECT username, password FROM users WHERE username='annie';






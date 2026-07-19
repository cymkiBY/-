CREATE DATABASE terminal_pos
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE terminal_pos;

CREATE TABLE users (

id INT AUTO_INCREMENT PRIMARY KEY,

login VARCHAR(50) UNIQUE,

password VARCHAR(255),

role ENUM('admin','cashier') DEFAULT 'cashier',

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

CREATE TABLE terminals (

id INT AUTO_INCREMENT PRIMARY KEY,

terminal_id VARCHAR(30) UNIQUE,

name VARCHAR(100),

status ENUM('online','offline') DEFAULT 'online',

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

CREATE TABLE products (

id INT AUTO_INCREMENT PRIMARY KEY,

name VARCHAR(255),

barcode VARCHAR(100),

price DECIMAL(10,2),

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

CREATE TABLE payments (

id INT AUTO_INCREMENT PRIMARY KEY,

terminal_id VARCHAR(30),

receipt VARCHAR(40),

payment_type ENUM('card','cash','qr'),

amount DECIMAL(10,2),

status ENUM('success','cancel','pending'),

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

CREATE TABLE payment_items (

id INT AUTO_INCREMENT PRIMARY KEY,

payment_id INT,

product_name VARCHAR(255),

qty INT,

price DECIMAL(10,2)

);

INSERT INTO users(login,password,role)

VALUES(

'admin',

MD5('admin123'),

'admin'

);

INSERT INTO terminals(

terminal_id,

name

)

VALUES(

'T100000001',

'Главная касса'

);

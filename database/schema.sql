CREATE DATABASE IF NOT EXISTS amar_dokan
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE amar_dokan;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password_hash VARCHAR(255) NOT NULL,

    role ENUM(
        'customer',
        'retailer',
        'admin'
    ) NOT NULL DEFAULT 'customer',

    account_status ENUM(
        'active',
        'disabled'
    ) NOT NULL DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4;
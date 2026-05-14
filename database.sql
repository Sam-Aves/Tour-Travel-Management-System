-- ============================================================
-- Tour & Travel Management System — Database Schema
-- Run this in phpMyAdmin or via: mysql -u root -p < database.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS tour_travel_db;
USE tour_travel_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    user_id    INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100)  NOT NULL,
    last_name  VARCHAR(100)  NOT NULL,
    email      VARCHAR(255)  NOT NULL UNIQUE,
    password   VARCHAR(255)  NOT NULL,   -- bcrypt hashed via PHP password_hash()
    created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);

-- Bookings table
CREATE TABLE IF NOT EXISTS bookings (
    booking_id       INT AUTO_INCREMENT PRIMARY KEY,
    user_id          INT            NOT NULL,
    place_name       VARCHAR(255)   NOT NULL,
    number_of_guests INT            NOT NULL,
    arrival_date     DATE           NOT NULL,
    leaving_date     DATE           NOT NULL,
    total_cost       DECIMAL(10, 2) NOT NULL,
    booked_at        TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Contacts table
CREATE TABLE IF NOT EXISTS contacts (
    contact_id   INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT           NOT NULL,
    name         VARCHAR(100)  NOT NULL,
    email        VARCHAR(255)  NOT NULL,
    phone_number VARCHAR(20)   NOT NULL,
    subject      VARCHAR(255)  NOT NULL,
    message      TEXT          NOT NULL,
    sent_at      TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

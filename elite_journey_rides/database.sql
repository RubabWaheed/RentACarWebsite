-- ============================================================
--  Elite Journey Rides - database schema
--  Import via phpMyAdmin (Import tab) or:  mysql -u root < database.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS elite_journey
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE elite_journey;

-- Fleet shown on Car listing / Car details / Manage cars
CREATE TABLE IF NOT EXISTS car_details (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  model         VARCHAR(20),
  price         VARCHAR(50),
  transmission  VARCHAR(50),
  fuel          VARCHAR(50),
  description   TEXT,
  image         VARCHAR(255)            -- file name inside images/uploads/
);

-- Bookings made from Booking.php (used by the Report page)
CREATE TABLE IF NOT EXISTS car_bookings (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  fullname      VARCHAR(100),
  email         VARCHAR(100),
  phone_number  VARCHAR(30),
  car           VARCHAR(100),
  booking_date  DATE,
  days          INT,
  booking_time  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Customer copy written by Booking.php (Report page reads it)
CREATE TABLE IF NOT EXISTS customers (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  fullname      VARCHAR(100),
  email         VARCHAR(100),
  phone_number  VARCHAR(30),
  car           VARCHAR(100),
  booking_date  DATE,
  days          INT
);

-- Customers managed from the admin "Manage Customers" page
CREATE TABLE IF NOT EXISTS customer (
  id     INT AUTO_INCREMENT PRIMARY KEY,
  name   VARCHAR(100),
  email  VARCHAR(100),
  phone  VARCHAR(30)
);

-- Admin booking approvals + per-customer history
CREATE TABLE IF NOT EXISTS booking (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  customer_id  INT NULL,
  customer     VARCHAR(100),
  car          VARCHAR(100),
  `date`       DATE NULL,
  from_date    DATE NULL,
  to_date      DATE NULL,
  status       VARCHAR(20) DEFAULT 'Pending'   -- Pending / Approved / Cancelled
);

-- Admin payment tracking
CREATE TABLE IF NOT EXISTS payment (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  customer   VARCHAR(100),
  car        VARCHAR(100),
  amount     DECIMAL(10,2),
  `date`     DATE,
  status     VARCHAR(20) DEFAULT 'Pending'     -- Paid / Pending / Failed
);

-- Checkout form on Payment.php
CREATE TABLE IF NOT EXISTS payment_details (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  card_name    VARCHAR(100),
  card_number  VARCHAR(30),
  expiry       VARCHAR(10),
  cvv          VARCHAR(5),
  amount       VARCHAR(20)
);

-- Contact form -> admin "View messages" + public reviews page
CREATE TABLE IF NOT EXISTS contact_messages (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100),
  email         VARCHAR(100),
  message       TEXT,
  submitted_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Only used by test_insert.php (connection test)
CREATE TABLE IF NOT EXISTS car (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100),
  model      VARCHAR(20),
  available  VARCHAR(10)
);

-- ------------------------------------------------------------
-- Optional demo data (delete this block if you want empty tables)
-- ------------------------------------------------------------
INSERT INTO car_details (name, model, price, transmission, fuel, description, image) VALUES
('Rolls-Royce Cullinan', '2020', '90000', 'Automatic', 'Petrol', 'Ultimate luxury SUV.', 'RR_Cullinan_2020.jpg');

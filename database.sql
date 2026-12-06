-- Velora Mobility - Public Sample Database
-- Safe project demonstration database
-- Import using phpMyAdmin

CREATE DATABASE IF NOT EXISTS car_rental_db
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE car_rental_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS bookings, messages, cars, categories, users, admins;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL UNIQUE,
  description VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB;

CREATE TABLE cars (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  brand VARCHAR(50) NOT NULL,
  model_year SMALLINT UNSIGNED NOT NULL,
  price_per_day INT UNSIGNED NOT NULL,
  seats TINYINT UNSIGNED NOT NULL,
  fuel ENUM('Petrol','Diesel','Hybrid','Electric','CNG') NOT NULL DEFAULT 'Petrol',
  transmission ENUM('Manual','Automatic') NOT NULL DEFAULT 'Manual',
  image VARCHAR(255) NOT NULL DEFAULT 'default.svg',
  with_driver TINYINT(1) NOT NULL DEFAULT 0,
  featured TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('available','unavailable') NOT NULL DEFAULT 'available',
  description TEXT NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_cars_category FOREIGN KEY (category_id)
  REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE bookings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  car_id INT UNSIGNED NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  days SMALLINT UNSIGNED NOT NULL,
  total_price INT UNSIGNED NOT NULL,
  pickup_location VARCHAR(150) NOT NULL,
  notes VARCHAR(300) NOT NULL DEFAULT '',
  status ENUM('pending','approved','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_bookings_user FOREIGN KEY (user_id)
  REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_bookings_car FOREIGN KEY (car_id)
  REFERENCES cars(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO categories (id, name, description) VALUES
(1, 'Economy', 'Small, fuel-efficient cars for city driving.'),
(2, 'Sedan', 'Comfortable cars for families and office trips.'),
(3, 'SUV', 'Spacious and strong for long roads and groups.'),
(4, 'Luxury', 'Premium cars for important meetings and guests.'),
(5, 'Wedding & Events', 'Cars for functions and special occasions.'),
(6, 'Vans', 'Large vans for families and group travel.');

INSERT INTO cars
(id, name, brand, model_year, price_per_day, seats, fuel, transmission, image, with_driver, featured, status, description, category_id)
VALUES
(1, 'Suzuki Alto VXL', 'Suzuki', 2023, 6000, 4, 'Petrol', 'Manual', 'car-1.svg', 0, 1, 'available', 'Easy to park and fuel efficient for city trips.', 1),
(2, 'Suzuki Cultus VXL', 'Suzuki', 2022, 7500, 5, 'Petrol', 'Manual', 'car-2.svg', 0, 0, 'available', 'A roomy hatchback for small family trips.', 1),
(3, 'Toyota Yaris ATIV', 'Toyota', 2023, 10000, 5, 'Petrol', 'Automatic', 'car-3.svg', 0, 1, 'available', 'Smooth automatic sedan for comfortable travel.', 2),
(4, 'Honda City Aspire', 'Honda', 2022, 11000, 5, 'Petrol', 'Automatic', 'car-4.svg', 0, 0, 'available', 'A reliable sedan for office and airport travel.', 2),
(5, 'Toyota Corolla Altis', 'Toyota', 2023, 13000, 5, 'Petrol', 'Automatic', 'car-5.svg', 0, 1, 'available', 'A comfortable family sedan.', 2),
(6, 'Honda Civic RS', 'Honda', 2023, 16000, 5, 'Petrol', 'Automatic', 'car-6.svg', 0, 1, 'available', 'Sporty sedan with modern features.', 2),
(7, 'Kia Sportage Alpha', 'Kia', 2023, 20000, 5, 'Petrol', 'Automatic', 'car-7.svg', 0, 1, 'available', 'Comfortable crossover with generous luggage space.', 3),
(8, 'Hyundai Tucson AWD', 'Hyundai', 2022, 22000, 5, 'Petrol', 'Automatic', 'car-8.svg', 0, 0, 'available', 'All-wheel-drive SUV for long journeys.', 3),
(9, 'Toyota Fortuner Legender', 'Toyota', 2023, 32000, 7, 'Diesel', 'Automatic', 'car-9.svg', 0, 1, 'available', 'Seven-seat SUV for family trips.', 3),
(10, 'Toyota Land Cruiser Prado', 'Toyota', 2021, 45000, 7, 'Petrol', 'Automatic', 'car-10.svg', 1, 0, 'available', 'Premium SUV with chauffeur service.', 4),
(11, 'BMW 5 Series', 'BMW', 2020, 50000, 5, 'Petrol', 'Automatic', 'car-11.svg', 1, 0, 'available', 'Executive sedan with chauffeur service.', 4),
(12, 'Mercedes-Benz E-Class', 'Mercedes-Benz', 2021, 55000, 5, 'Petrol', 'Automatic', 'car-12.svg', 1, 1, 'available', 'Premium wedding and event car.', 5),
(13, 'Toyota Land Cruiser V8', 'Toyota', 2019, 60000, 7, 'Petrol', 'Automatic', 'car-13.svg', 1, 0, 'available', 'Premium SUV for special occasions.', 5),
(14, 'Toyota Hiace Grand Cabin', 'Toyota', 2022, 25000, 12, 'Diesel', 'Manual', 'car-14.svg', 1, 0, 'available', 'Twelve-seat van with driver.', 6);
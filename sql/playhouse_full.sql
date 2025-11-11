-- Full DB with sample venues and admin
CREATE DATABASE IF NOT EXISTS playhouse_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE playhouse_db;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS boxes;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  mobile VARCHAR(20) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE boxes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  location VARCHAR(255) NOT NULL,
  address TEXT,
  price DECIMAL(10,2) NOT NULL,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  box_id INT NOT NULL,
  booking_date DATE NOT NULL,
  time_slot VARCHAR(50) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (box_id) REFERENCES boxes(id) ON DELETE CASCADE
);

-- Sample admin (password: Admin@123)
INSERT INTO users (full_name, email, mobile, password_hash, role)
VALUES ('Administrator','admin@playhouse.com','0000000000','$2y$10$K1Q5C7o9VwW0V1Qz0xQF5Oxu0yqC8m5eKQq8xqzOxYy4AqvK6H7s6','admin');

-- Sample venues
INSERT INTO boxes (name, location, address, price, image) VALUES
('Playhouse Arena - Surat','Surat','Near Gaurav Path, Pal, Surat','800.00','venue1.jpg'),
('Victory Sports Turf','Ahmedabad','Satellite Road, Ahmedabad','1000.00','venue2.jpg'),
('Greenfield Box Cricket','Vadodara','Gotri Road, Vadodara','700.00','venue3.jpg'),
('CityCenter Turf','Mumbai','Andheri East, Mumbai','1200.00','venue4.jpg');

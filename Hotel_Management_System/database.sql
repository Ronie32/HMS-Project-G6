-- Hotel Management System Database Script
-- Create Database
CREATE DATABASE IF NOT EXISTS hotel_management;
USE hotel_management;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'receptionist', 'guest') DEFAULT 'guest',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Room Types Table
CREATE TABLE room_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    description TEXT
);

-- Rooms Table
CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(10) UNIQUE NOT NULL,
    room_type_id INT,
    beds INT DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    status ENUM('available', 'occupied', 'maintenance') DEFAULT 'available',
    image VARCHAR(255),
    FOREIGN KEY (room_type_id) REFERENCES room_types(id) ON DELETE SET NULL
);

-- Services Table
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(100) NOT NULL,
    service_price DECIMAL(10, 2) NOT NULL
);

-- Bookings Table
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    room_id INT,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    total_amount DECIMAL(10, 2),
    booking_status ENUM('pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE SET NULL
);

-- Booking Services Table
CREATE TABLE booking_services (
    booking_id INT,
    service_id INT,
    PRIMARY KEY (booking_id, service_id),
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

-- Payments Table
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method ENUM('cash', 'gcash', 'maya', 'bank_transfer', 'credit_card') DEFAULT 'cash',
    payment_status ENUM('pending', 'paid', 'refunded') DEFAULT 'pending',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

-- Insert Default Admin User (Password: admin123)
INSERT INTO users (fullname, email, password, role) VALUES
('Admin User', 'admin@hotel.com', '$2y$10$dblVtbXmxidR3eTXXNx85.6PoupK8ifa3rnBmmN3h6HSwZNkucxke', 'admin');

-- Insert Default Receptionist User (Password: reception123)
INSERT INTO users (fullname, email, password, role) VALUES
('Receptionist User', 'reception@hotel.com', '$2y$10$l4GBJRIOYOUWDJEE2rGccOCKuNuZY5TxbtB4jpfvnzKQ/X6synwIe', 'receptionist');

-- Insert Room Types
INSERT INTO room_types (name, description) VALUES
('Standard', 'Standard room with basic amenities'),
('Deluxe', 'Deluxe room with extra space and amenities'),
('Suite', 'Luxury suite with separate living area'),
('Penthouse', 'Top floor luxury suite with panoramic views');

-- Insert Sample Rooms
INSERT INTO rooms (room_number, room_type_id, beds, price, status, image) VALUES
('101', 1, 1, 2500.00, 'available', 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=600&q=80'),
('102', 1, 2, 3000.00, 'available', 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=600&q=80'),
('201', 2, 1, 4000.00, 'available', 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=600&q=80'),
('202', 2, 2, 4500.00, 'available', 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=600&q=80'),
('301', 3, 2, 7500.00, 'available', 'https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=600&q=80'),
('302', 3, 3, 9000.00, 'available', 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=600&q=80'),
('401', 4, 3, 15000.00, 'available', 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=600&q=80'),
('402', 4, 4, 17500.00, 'available', 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=600&q=80');

-- Insert Sample Services
INSERT INTO services (service_name, service_price) VALUES
('Breakfast', 750.00),
('Lunch', 1000.00),
('Dinner', 1250.00),
('Room Service', 500.00),
('Laundry', 1500.00),
('Airport Pickup', 2500.00),
('Spa', 5000.00),
('Gym Access', 1000.00);

CREATE DATABASE IF NOT EXISTS car_rental_db;
USE car_rental_db;

-- Table: Users
CREATE TABLE IF NOT EXISTS Users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'customer' -- 'customer' or 'admin'
);

-- Table: Vehicles
CREATE TABLE IF NOT EXISTS Vehicles (
    vehicle_id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_name VARCHAR(100) NOT NULL,
    model VARCHAR(50) NOT NULL,
    price_per_day DECIMAL(10, 2) NOT NULL,
    availability_status VARCHAR(20) DEFAULT 'Available' -- 'Available' or 'Rented'
);

-- Table: Bookings
CREATE TABLE IF NOT EXISTS Bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    vehicle_id INT NOT NULL,
    booking_date DATE NOT NULL,
    return_date DATE NOT NULL,
    booking_status VARCHAR(20) DEFAULT 'Confirmed',
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (vehicle_id) REFERENCES Vehicles(vehicle_id) ON DELETE CASCADE
);

-- Insert Sample Data
INSERT INTO Users (name, email, password, role) VALUES 
('Admin User', 'admin@carrental.com', 'admin123', 'admin'),
('John Doe', 'john@example.com', 'user123', 'customer');

INSERT INTO Vehicles (vehicle_name, model, price_per_day, availability_status) VALUES 
('Toyota Corolla', '2022', 50.00, 'Available'),
('Honda Civic', '2023', 60.00, 'Available'),
('Tesla Model 3', '2024', 100.00, 'Available');
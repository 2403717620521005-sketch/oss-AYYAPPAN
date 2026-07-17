CREATE DATABASE IF NOT EXISTS cafeteria_db;
USE cafeteria_db;

CREATE TABLE IF NOT EXISTS menu_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(6,2) NOT NULL,
    availability ENUM('Available','Not Available') DEFAULT 'Available'
);

CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    roll_no VARCHAR(20) NOT NULL,
    item_id INT NOT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(8,2) NOT NULL,
    order_status ENUM('Preparing','Ready for Pickup','Completed') DEFAULT 'Preparing',
    order_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES menu_items(item_id)
);

INSERT INTO menu_items (item_name, category, price, availability) VALUES
('Veg Puff', 'Snacks', 15.00, 'Available'),
('Masala Dosa', 'Breakfast', 40.00, 'Available'),
('Veg Fried Rice', 'Lunch', 60.00, 'Available'),
('Cold Coffee', 'Beverages', 30.00, 'Available'),
('Samosa', 'Snacks', 12.00, 'Available'),
('Veg Sandwich', 'Snacks', 25.00, 'Available');

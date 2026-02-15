-- Create Table Users

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sample data for Users

INSERT INTO users (username, email, password) VALUES 
('admin', 'shuvam@gmail.com', 'shuvam@123');

-- Create Table Suppliers

CREATE TABLE suppliers (
    supplier_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(20),
    address VARCHAR(255),
    profile_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample data for Suppliers
INSERT INTO suppliers (name, email, phone, address, profile_image) VALUES 
('Neoteric Nepal', 'info@neoteric.com.np', '01-5346260', 'New Road, Kathmandu', NULL),
('Megatech Trade Group', 'sales@megatech.com.np', '01-4233501', 'Ghantaghar, Kathmandu', NULL),
('Ocean Computer Pvt. Ltd.', 'support@ocean.com.np', '01-4416896', 'Putalisadak, Kathmandu', NULL),
('Elite Networking', 'admin@elitenet.com.np', '01-4429026', 'Nagpokhari, Kathmandu', NULL),
('Maha Boudha Electronics', 'wholesale@mboudha.com', '9851033927', 'Maha Boudha, Kathmandu', NULL);

-- Create Table Categories

CREATE TABLE categories (
	category_id INT AUTO_INCREMENT PRIMARY KEY,
    name varchar(100) NOT NULL,
    description text DEFAULT NULL,
    created_at timestamp NOT NULL DEFAULT current_timestamp(),
    updated_at timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
);

-- Sample data for Categories

INSERT INTO categories (name, description) VALUES
('Laptops & PC', 'Laptops, desktops, and high-end gaming rigs.'),
('Mobile & Tablets', 'Latest smartphones, budget phones, and tablets.'),
('Audio & Wearables', 'Bluetooth earbuds, smartwatches, and speakers.'),
('Computer Peripherals', 'Keyboards, mice, and office accessories.'),
('Storage & Memory', 'Hard drives, SSDs, and pen drives.'),
('Power Solutions', 'Power banks, UPS, and mobile chargers.');

-- Create Table Products

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_id INT,
    category_id INT,
    name VARCHAR(255) NOT NULL,
    sku VARCHAR(100) UNIQUE NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    minimum_stock INT NOT NULL,
    image_url VARCHAR(255),
    status ENUM('in_stock','low_stock','out_of_stock') DEFAULT 'in_stock',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id),
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
);

-- Sample data for Products

INSERT INTO products
(supplier_id, category_id, name, sku, price, quantity, minimum_stock, image_url, status)
VALUES
(1, 1, 'Dell Vostro 3510 i5', 'DELL-V3510', 78500.00, 15, 5, '69808efde814c.jpg', 'in_stock'),
(1, 1, 'MacBook Air M2 13"', 'MAC-M2-256', 155000.00, 10, 2, '69808f31c0190.jpg', 'in_stock'),
(2, 2, 'Redmi Note 13 Pro', 'XI-RN13-PRO', 34999.00, 25, 10, '69808f8be5cdd.jpg', 'in_stock'),
(2, 2, 'Samsung Galaxy A54', 'SAM-A54-8GB', 52000.00, 8, 10, '69808fb9a8d0f.jpg', 'low_stock'),
(5, 3, 'Ultima Atom 192 Earbuds', 'ULT-AT192', 2499.00, 50, 15, '69808ff14deb4.jpg', 'in_stock'),
(5, 3, 'Redmi Watch 5 Lite', 'XI-W5-LITE', 7499.00, 12, 5, '6980907718f5d.jpg', 'in_stock'),
(3, 4, 'Fantech Go Vibe Headset', 'FAN-WH05', 2800.00, 30, 10, '6980909c848f7.jpg', 'in_stock'),
(3, 4, 'Logitech B100 Mouse', 'LOG-B100', 850.00, 100, 20, '698091e870358.jpg', 'in_stock'),
(1, 5, 'Titanium 1TB External SSD', 'SSD-TIT-1T', 14500.00, 5, 10, '698090de29124.jpg', 'low_stock'),
(1, 5, 'SanDisk 64GB Flash Drive', 'SAN-64-USB', 1150.00, 0, 50, '69808e9cc92d5.jpg', 'out_of_stock'),
(5, 6, 'Bavin 20000mAh Powerbank', 'BAV-PC1153', 3500.00, 40, 10, '69808df6e1da8.jpg', 'in_stock'),
(2, 6, 'iPhone 20W Fast Charger', 'APL-20W-CHG', 3200.00, 60, 20, '69808da2822c3.jpg', 'in_stock'),
(4, 7, 'TP-Link Archer C6 Router', 'TP-ARC6-V3', 4800.00, 18, 5, '69808d72d9a34.jpg', 'in_stock'),
(4, 1, 'D-Link 8 Port Switch', 'DLK-DES-1008', 1850.00, 22, 10, '69808c2f04e37.jpg', 'in_stock'),
(2, 2, 'HP Victus 15 Gaming', 'HP-VIC-15G', 105000.00, 5, 4, '69808d11a5372.jpg', 'in_stock');

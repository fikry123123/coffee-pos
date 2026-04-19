CREATE DATABASE IF NOT EXISTS coffee_shop;
USE coffee_shop;

CREATE TABLE menus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(100) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    kategori VARCHAR(50) DEFAULT 'Kopi',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_struk VARCHAR(50) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    bayar DECIMAL(10,2) NOT NULL,
    kembalian DECIMAL(10,2) NOT NULL,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE transaction_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id INT NOT NULL,
    menu_id INT NOT NULL,
    qty INT NOT NULL,
    catatan VARCHAR(255),
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (transaction_id) REFERENCES transactions(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menus(id)
);

-- Insert Data Awal
INSERT INTO menus (nama_menu, harga, kategori) VALUES 
('Espresso', 15000, 'Kopi'),
('Americano', 18000, 'Kopi'),
('Cafe Latte', 25000, 'Kopi'),
('Cappuccino', 25000, 'Kopi'),
('Matcha Latte', 28000, 'Non-Kopi'),
('Red Velvet', 28000, 'Non-Kopi');
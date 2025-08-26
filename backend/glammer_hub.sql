-- Create Database --
CREATE DATABASE IF NOT EXISTS glammerhub;
USE glammerhub;

-- Roles Table --
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) UNIQUE NOT NULL
);

-- Insert Default Roles --
INSERT INTO roles (role_name) VALUES 
('Admin'), 
('Receptionist'),
('Stylist');

-- Admins Table --
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

-- Staff Table --
CREATE TABLE staff (
    staff_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    role_id INT DEFAULT 2,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

-- Receptionists --
INSERT INTO staff (name, email, phone, role_id) VALUES
('Yusra Hameed', 'yusra1@gmail.com', '03124567216', 2),
('Ayesha Khan', 'ayesha1@gmail.com', '03124567217', 2);

-- Stylists --
INSERT INTO staff (name, email, phone, role_id) VALUES
('Aliya Raza', 'aliya1@gmail.com', '03124567218', 3),
('Hania Malik', 'hania12@gmail.com', '03124567219', 3),
('Bisma Hussain', 'bisma10@gmail.com', '03124567220', 3),
('Farhana Siddiqui', 'farhana1@gmail.com', '03124567221', 3),
('Nadia Zafar', 'nadia1@gmail.com', '03124567222', 3),
('Muneeba Shah', 'muneeba1@gmail.com', '03124567223', 3),
('Komal Asif', 'komal1@gmail.com', '03124567224', 3),
('Zainab Noor', 'zainab1@gmail.com', '03124567225', 3),
('Adyesha Qureshi', 'adyesha01@gmail.com', '03124567226', 3),
('Maria Khan', 'maria1@gmail.com', '03124567227', 3),
('Uzma Tariq', 'uzma@gmail.com', '03124567228', 3),
('Hira Saeed', 'hira1@gmail.com', '03124567229', 3);

-- Clients Table --
CREATE TABLE clients (
    client_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
ALTER TABLE clients
  MODIFY email VARCHAR(100) NOT NULL,
  ADD UNIQUE KEY uniq_clients_email (email),
  ADD COLUMN password_hash VARCHAR(255) NULL AFTER email;


-- Insert Clients --
INSERT INTO clients (name, email, phone, notes) VALUES
('Tayyaba Raess', 'tayyaba@gmail.com', '03124567230', 'Regular client'),
('Aliza Khan', 'aliza.khan@gmail.com', '03124567231', 'New client'),
('Sara Ali', 'sara.ali@gmail.com', '03124567232', 'VIP client'),
('Jaweriya Shahid', 'jaweriya.shahid@gmail.com', '03124567233', 'Frequent client');

-- Service Categories
CREATE TABLE service_categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE
);

-- Insert Categories
INSERT INTO service_categories (category_name) VALUES
('Hair'),
('Manicure and Pedicure'),
('Facial');

-- Services Table --
CREATE TABLE services (
    service_id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    category_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES service_categories(category_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

ALTER TABLE services ADD COLUMN duration_minutes INT NOT NULL DEFAULT 60;

-- Hair Services (category_id = 1) --
INSERT INTO services (service_name, description, price, image, category_id) VALUES
('Haircut - Ladies', 'Professional ladies haircut with styling', 1500.00, 'haircut_ladies.jpg', 1),
('Haircut - Girls', 'Girls haircut and grooming', 1000.00, 'grooming.jpg', 1),
('Hair Coloring - Full', 'Full hair coloring with premium products', 3500.00, 'hair_coloring_full.jpg', 1),
('Hair Coloring - Streaks', 'Highlight streaks with fashionable colors', 2000.00, 'hair_coloring_streaks.jpg', 1),
('Hair Rebonding', 'Permanent straightening for silky hair', 8000.00, 'hair_rebonding.jpg', 1),
('Keratin Treatment', 'Smooth and frizz-free hair with keratin', 7000.00, 'keratin_treatment.jpg', 1),
('Step Cutting', 'Stylish step cutting for a trendy look', 2500.00, 'step_cut.jpg', 1),
('Blow-dry Hair Styling', 'Special hairstyle with accessories', 5000.00, 'blow-dry.jpg', 1);

-- Manicure & Pedicure (category_id = 2) --
INSERT INTO services (service_name, description, price, image, category_id) VALUES
('Basic Manicure', 'Nail shaping, cuticle care, and polish', 1200.00, 'basic_manicure.jpg', 2),
('Basic Pedicure', 'Foot soak, cuticle care, and nail shaping', 1500.00, 'basic_pedicure.jpg', 2),
('Luxury Manicure', 'Manicure with premium scrub and massage', 2000.00, 'luxury_manicure.jpg', 2),
('Luxury Pedicure', 'Pedicure with premium scrub and massage', 2500.00, 'luxury_pedicure.jpg', 2),
('Gel Nail Polish', 'Long-lasting gel nail polish with shine', 1800.00, 'gel_polish.jpg', 2),
('French Manicure', 'Classic French manicure style', 2000.00, 'french_manicure.jpg', 2),
('Full Body Wax', 'Complete body waxing with premium wax', 4000.00, 'full_body_wax.jpg', 2),
('Arms Wax', 'Smooth arms waxing', 1500.00, 'arms_wax.jpg', 2),
('Legs Wax', 'Full legs waxing', 2000.00, 'legs_wax.jpg', 2),
('Face Wax', 'Facial hair removal', 1200.00, 'face_wax.jpg', 2);

-- Facial Services (category_id = 3) --
INSERT INTO services (service_name, description, price, image, category_id) VALUES
('Basic Facial', 'Cleansing, scrubbing, and face massage', 2000.00, 'basic_facial.jpg', 3),
('Whitening Facial', 'Skin whitening facial for glowing skin', 3000.00, 'whitening_facial.jpg', 3),
('Anti-Aging Facial', 'Reduces fine lines and rejuvenates skin', 4000.00, 'anti_aging_facial.jpg', 3),
('Gold Facial', 'Luxury gold facial for instant glow', 5000.00, 'gold_facial.jpg', 3),
('Hydrating Facial', 'Moisturizing facial for dry skin', 3500.00, 'hydrating_facial.jpg', 3);

-- Appointments Table --
CREATE TABLE appointments (
    appointment_id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    staff_id INT,
    service_id INT NOT NULL,
    appointment_datetime DATETIME NOT NULL,
    status VARCHAR(50) DEFAULT 'Scheduled',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(client_id),
    FOREIGN KEY (staff_id) REFERENCES staff(staff_id),
    FOREIGN KEY (service_id) REFERENCES services(service_id)
);

-- Insert Appointments --
INSERT INTO appointments (client_id, staff_id, service_id, appointment_datetime, status, notes) VALUES
(1, 1, 1, '2023-10-01 10:00:00', 'Scheduled', 'First appointment'),
(2, 2, 2, '2023-10-02 11:00:00', 'Scheduled', 'Second appointment'),
(3, 3, 3, '2023-10-03 12:00:00', 'Scheduled', 'Third appointment');

-- Products Table --
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock_quantity INT DEFAULT 0,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Products --
INSERT INTO products (product_name, description, price, stock_quantity, image) VALUES
('Shampoo', 'Hair cleansing shampoo', 500.00, 50, 'shampoo.jpg'),
('Conditioner', 'Hair conditioning product', 600.00, 40, 'conditioner.jpg'),
('Hair Serum', 'Nourishing hair serum', 800.00, 30, 'hair_serum.jpg'),
('Nail Polish', 'Long-lasting nail polish', 300.00, 100, 'nail_polish.jpg'),
('Facial Cream', 'Hydrating facial cream', 1200.00, 25, 'facial_cream.jpg');

-- Product Purchases Table --
CREATE TABLE product_purchases (
    purchase_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    customer_name VARCHAR(255),
    customer_contact VARCHAR(50),
    total_price DECIMAL(10,2) NOT NULL,
    purchase_image VARCHAR(255),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- Insert Purchases --
INSERT INTO product_purchases (product_id, quantity, customer_name, customer_contact, total_price, purchase_image) VALUES
(1, 2, 'Tayyaba Raess', '123-456-7890', 1000.00, 'shampoo_purchase.jpg'),
(2, 1, 'Jaweriya Shahid', '987-654-3210', 600.00, 'conditioner_purchase.jpg'),
(3, 3, 'Aliza Khan', '555-555-5555', 2400.00, 'hair_serum_purchase.jpg'),
(4, 5, 'Faiza Shah', '444-444-4444', 1500.00, 'nail_polish_purchase.jpg'),
(5, 2, 'Jahan Ara', '333-333-3333', 2400.00, 'facial_cream_purchase.jpg');

-- Inventory Table --
CREATE TABLE inventory (
    inventory_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    quantity INT DEFAULT 0,
    unit VARCHAR(50),
    threshold INT DEFAULT 5,
    supplier VARCHAR(100),
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Schedules Table --
CREATE TABLE schedules (
    schedule_id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id INT NOT NULL,
    work_day VARCHAR(20),
    start_time TIME,
    end_time TIME,
    FOREIGN KEY (staff_id) REFERENCES staff(staff_id)
);

-- Insert Schedules --
INSERT INTO schedules (staff_id, work_day, start_time, end_time) VALUES
(1, 'Monday', '09:00:00', '17:00:00'),
(1, 'Tuesday', '09:00:00', '17:00:00'),
(2, 'Monday', '10:00:00', '18:00:00'),
(2, 'Wednesday', '10:00:00', '18:00:00'),
(3, 'Thursday', '11:00:00', '19:00:00');

-- Payment Table --
CREATE TABLE payment (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50),
    payment_status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(appointment_id)
);

-- Insert Payments (✅ removed invalid 4 & 5) --
INSERT INTO payment (appointment_id, amount, payment_method, payment_status) VALUES
(1, 1500.00, 'Credit Card', 'Completed'),
(2, 1000.00, 'PayPal', 'Pending'),
(3, 3500.00, 'Debit Card', 'Failed');

-- Feedback Table --
CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(15) NOT NULL CHECK (phone REGEXP '^03[0-9]{9}$'), -- Pakistani format e.g. 03001234567
    subject VARCHAR(200) DEFAULT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert feedback --
INSERT INTO feedback (name, email, phone, subject, message) VALUES
('Aliza Khan', 'aliza@example.com', '03001234567', 'Inquiry about products', 'I would like to know more about your product range.'),
('Bisma Khan', 'bisma@example.com', '03001234568', 'Feedback on service', 'I had a great experience with your service.'),
('Jahan Ara', 'jahan@example.com', '03001234569', 'Support needed', 'I am facing issues with my order.');


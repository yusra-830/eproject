-- Create Database
CREATE DATABASE IF NOT EXISTS glammerhub;
USE glammerhub;

-- =====================
-- Roles Table
-- =====================
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) UNIQUE NOT NULL
);

-- Insert Default Roles
INSERT INTO roles (role_name) VALUES 
('Admin'), 
('Receptionist'),
('Stylist');


-- =====================
-- Admins Table
-- =====================
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

-- =====================
-- Staff Table
-- =====================
CREATE TABLE staff (
    staff_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    role_id INT DEFAULT 2,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

-- =====================
-- 2 Receptionists
-- =====================
INSERT INTO staff (name, email, phone, role_id) VALUES
('Yusra Hameed', 'yusra1@gmail.com', '03124567216', 2),
('Ayesha Khan', 'ayesha1@gmail.com', '03124567217', 2);

-- =====================
-- 12 Stylists
-- =====================
INSERT INTO staff (name, email, phone, role_id) VALUES
('Ali Raza', 'ali1@gmail.com', '03124567218', 3),
('Hassan Malik', 'hassan1@gmail.com', '03124567219', 3),
('Bilal Hussain', 'bilal1@gmail.com', '03124567220', 3),
('Farhan Siddiqui', 'farhan1@gmail.com', '03124567221', 3),
('Nadia Zafar', 'nadia1@gmail.com', '03124567222', 3),
('Muneeb Shah', 'muneeb1@gmail.com', '03124567223', 3),
('Komal Asif', 'komal1@gmail.com', '03124567224', 3),
('Zainab Noor', 'zainab1@gmail.com', '03124567225', 3),
('Adnan Qureshi', 'adnan1@gmail.com', '03124567226', 3),
('Maria Khan', 'maria1@gmail.com', '03124567227', 3),
('Usman Tariq', 'usman1@gmail.com', '03124567228', 3),
('Hira Saeed', 'hira1@gmail.com', '03124567229', 3);

-- =====================
-- Clients Table
-- =====================
CREATE TABLE clients (
    client_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- Service Categories Table
-- =====================
CREATE TABLE service_categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE
);

-- Insert default categories
INSERT INTO service_categories (category_name) VALUES
('Hair'),
('Manicure and Pedicure'),
('Facial');

-- =====================
-- Hair Services (category_id = 1)
-- =====================
INSERT INTO services (service_name, description, price, image, category_id) VALUES
('Haircut - Ladies', 'Professional ladies haircut with styling', 1500.00, 'haircut_ladies.jpg', 1),
('Haircut - Girls', 'Girls haircut and grooming', 1000.00, 'grooming.jpg', 1),
('Hair Coloring - Full', 'Full hair coloring with premium products', 3500.00, 'hair_coloring_full.jpg', 1),
('Hair Coloring - Streaks', 'Highlight streaks with fashionable colors', 2000.00, 'hair_coloring_streaks.jpg', 1),
('Hair Rebonding', 'Permanent straightening for silky hair', 8000.00, 'hair_rebonding.jpg', 1),
('Keratin Treatment', 'Smooth and frizz-free hair with keratin', 7000.00, 'keratin_treatment.jpg', 1),
('Step Cutting', 'Stylish step cutting for a trendy look', 2500.00, 'step_cut.jpg', 1),
('Blow-dry Hair Styling', 'Special hairstyle with accessories', 5000.00, 'blow-dry.jpg', 1);

-- =====================
-- Manicure & Pedicure (category_id = 2)
-- =====================
INSERT INTO services (service_name, description, price, image, category_id) VALUES
('Basic Manicure', 'Nail shaping, cuticle care, and polish', 1200.00, 'basic_manicure.jpg', 2),
('Basic Pedicure', 'Foot soak, cuticle care, and nail shaping', 1500.00, 'basic_pedicure.jpg', 2),
('Luxury Manicure', 'Manicure with premium scrub and massage', 2000.00, 'luxury_manicure.jpg', 2),
('Luxury Pedicure', 'Pedicure with premium scrub and massage', 2500.00, 'luxury_pedicure.jpg', 2),
('Gel Nail Polish', 'Long-lasting gel nail polish with shine', 1800.00, 'gel_polish.jpg', 2),
('French Manicure', 'Classic French manicure style', 2000.00, 'french_manicure.jpg', 2);

-- =====================
-- Facial Services (category_id = 3)
-- =====================
INSERT INTO services (service_name, description, price, image, category_id) VALUES
('Basic Facial', 'Cleansing, scrubbing, and face massage', 2000.00, 'basic_facial.jpg', 3),
('Whitening Facial', 'Skin whitening facial for glowing skin', 3000.00, 'whitening_facial.jpg', 3),
('Anti-Aging Facial', 'Reduces fine lines and rejuvenates skin', 4000.00, 'anti_aging_facial.jpg', 3),
('Gold Facial', 'Luxury gold facial for instant glow', 5000.00, 'gold_facial.jpg', 3),
('Hydrating Facial', 'Moisturizing facial for dry skin', 3500.00, 'hydrating_facial.jpg', 3);



-- =====================
-- Waxing Services (Add category first if needed)
-- =====================
-- INSERT INTO service_categories (category_name) VALUES ('Waxing');
INSERT INTO services (service_name, description, price, image, category_id) VALUES
('Full Body Wax', 'Complete body waxing with premium wax', 4000.00, 'full_body_wax.jpg', 5),
('Arms Wax', 'Smooth arms waxing', 1500.00, 'arms_wax.jpg', 5),
('Legs Wax', 'Full legs waxing', 2000.00, 'legs_wax.jpg', 5),
('Face Wax', 'Facial hair removal', 1200.00, 'face_wax.jpg', 5);

-- =====================
-- Services Table
-- =====================
CREATE TABLE services (
    service_id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255), -- file path for service image
    category_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES service_categories(category_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- =====================
-- Appointments Table
-- =====================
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

-- =====================
-- Products Table
-- =====================
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock_quantity INT DEFAULT 0,
    image VARCHAR(255), -- Path or filename of the product image
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- Product Purchases Table
-- =====================
CREATE TABLE product_purchases (
    purchase_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    customer_name VARCHAR(255),
    customer_contact VARCHAR(50),
    total_price DECIMAL(10,2) NOT NULL,
    purchase_image VARCHAR(255), -- Path or filename of purchase-related image
    FOREIGN KEY (product_id) REFERENCES products(product_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- =====================
-- Inventory Table
-- =====================
CREATE TABLE inventory (
    inventory_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    quantity INT DEFAULT 0,
    unit VARCHAR(50),
    threshold INT DEFAULT 5,
    supplier VARCHAR(100),
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================
-- Schedules Table (Staff Working Hours)
-- =====================
CREATE TABLE schedules (
    schedule_id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id INT NOT NULL,
    work_day VARCHAR(20),
    start_time TIME,
    end_time TIME,
    FOREIGN KEY (staff_id) REFERENCES staff(staff_id)
);

-- =====================
-- Payment Table
-- =====================
CREATE TABLE payment (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50),
    payment_status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(appointment_id)
);
-- =====================
-- Contact us Table
-- =====================
CREATE TABLE contact_us (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200) DEFAULT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- Feedback Table
-- =====================
CREATE TABLE feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE DATABASE IF NOT EXISTS nexora
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE nexora;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('Admin', 'Employee') NOT NULL DEFAULT 'Employee',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS employees (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  emp_code VARCHAR(30) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  department VARCHAR(100) NOT NULL,
  position VARCHAR(100) NOT NULL,
  status ENUM('Active', 'On Leave', 'Inactive') NOT NULL DEFAULT 'Active',
  joined_date DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(150) NOT NULL,
  price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  stock INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_number VARCHAR(50) NOT NULL UNIQUE,
  customer_name VARCHAR(150) NOT NULL,
  total_amount DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  status ENUM('Pending', 'Processing', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Sample Products
INSERT INTO products (sku, name, price, stock) VALUES
  ('SKU-101', 'Wireless Keyboard', 3500.00, 24),
  ('SKU-102', 'USB-C Hub', 4200.00, 7),
  ('SKU-103', 'Mechanical Mouse', 2800.00, 5),
  ('SKU-104', 'Laptop Stand', 5500.00, 18)
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Sample Employees
INSERT INTO employees (emp_code, name, email, department, position, status, joined_date) VALUES
  ('EMP-01', 'Ayesha Khan', 'ayesha.khan@nexora.local', 'Operations', 'Inventory Lead', 'Active', '2025-02-10'),
  ('EMP-02', 'Bilal Ahmed', 'bilal.ahmed@nexora.local', 'Fulfillment', 'Order Specialist', 'Active', '2025-05-01')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Sample Orders
INSERT INTO orders (order_number, customer_name, total_amount, status) VALUES
  ('ORD-1001', 'Zainab Tariq', 7000.00, 'Completed'),
  ('ORD-1002', 'Usman Farooq', 4200.00, 'Processing'),
  ('ORD-1003', 'Hira Mahmood', 8300.00, 'Pending')
ON DUPLICATE KEY UPDATE customer_name = VALUES(customer_name);
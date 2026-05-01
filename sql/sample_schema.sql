CREATE DATABASE IF NOT EXISTS sql_practice_sample
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sql_practice_sample;

DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS customers;

CREATE TABLE customers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(120) NOT NULL,
  city VARCHAR(80) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_name VARCHAR(120) NOT NULL,
  category VARCHAR(80) NOT NULL,
  unit_price DECIMAL(8,2) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id INT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  ordered_at DATE NOT NULL,
  CONSTRAINT fk_orders_customer
    FOREIGN KEY (customer_id) REFERENCES customers (id),
  CONSTRAINT fk_orders_product
    FOREIGN KEY (product_id) REFERENCES products (id)
) ENGINE=InnoDB;

INSERT INTO customers (customer_name, city) VALUES
  ('Asha Patel', 'London'),
  ('Ben Carter', 'Manchester'),
  ('Cara Smith', 'London'),
  ('Dylan Jones', 'Cardiff');

INSERT INTO products (product_name, category, unit_price) VALUES
  ('Notebook', 'Stationery', 3.50),
  ('USB Cable', 'Electronics', 6.99),
  ('Desk Lamp', 'Home', 24.00),
  ('Pen Pack', 'Stationery', 2.25);

INSERT INTO orders (customer_id, product_id, quantity, ordered_at) VALUES
  (1, 1, 3, '2026-01-10'),
  (1, 2, 1, '2026-01-11'),
  (2, 3, 1, '2026-02-03'),
  (3, 4, 5, '2026-02-15'),
  (4, 2, 2, '2026-03-01');

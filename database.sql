CREATE DATABASE IF NOT EXISTS web_lab5 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE web_lab5;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL,
    price DECIMAL(12,2) UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 0,
    description TEXT NOT NULL,
    image VARCHAR(150) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS sales (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NULL,
    product_name VARCHAR(120) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    unit_price DECIMAL(12,2) UNSIGNED NOT NULL,
    total DECIMAL(18,2) UNSIGNED NOT NULL,
    sold_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- حساب تجريبي محلي فقط؛ كلمة المرور موجودة في README للتجربة.
INSERT IGNORE INTO users (id, username, password_hash) VALUES
(1, 'admin', '$2y$10$G5nhkX.K7UlG4YnL.JR.iOLPrOtmhqcVJYw5KSCELea86H5zAzAN2');

INSERT IGNORE INTO products (id, name, category, price, quantity, description) VALUES
(1, 'لوحة مفاتيح', 'إلكترونيات', 4500, 10, 'لوحة مفاتيح سلكية مناسبة للاستخدام اليومي.'),
(2, 'فأرة حاسوب', 'إلكترونيات', 2500, 15, 'فأرة بصرية سلكية سهلة الاستخدام.'),
(3, 'دفتر ملاحظات', 'قرطاسية', 700, 25, 'دفتر ملاحظات مقاس A5.'),
(4, 'حقيبة حاسوب', 'ملحقات', 6000, 5, 'حقيبة مبطنة لحماية الحاسوب المحمول.');

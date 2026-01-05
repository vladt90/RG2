-- База данных для магазина электроники
CREATE DATABASE IF NOT EXISTS d99363w9_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE d99363w9_shop;

-- Таблица пользователей
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица категорий товаров
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица товаров
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    full_description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    stock_quantity INT DEFAULT 0,
    characteristics TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица списка покупок
CREATE TABLE IF NOT EXISTS shopping_lists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица обратной связи
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Вставка категорий
INSERT INTO categories (name, description) VALUES
('Смартфоны', 'Современные смартфоны различных производителей'),
('Ноутбуки', 'Ноутбуки для работы и игр'),
('Планшеты', 'Планшеты для работы и развлечений'),
('Наушники', 'Беспроводные и проводные наушники');

-- Вставка товаров
INSERT INTO products (category_id, name, description, full_description, price, image, stock_quantity, characteristics) VALUES
(1, 'iPhone 15 Pro', 'Новейший смартфон от Apple с чипом A17 Pro', 'iPhone 15 Pro оснащен мощным чипом A17 Pro, камерой 48 МП и дисплеем Super Retina XDR. Поддержка 5G, аккумулятор на весь день. Идеальный выбор для тех, кто ценит качество и производительность.', 99999.00, 'https://storage.yandexcloud.net/fotora.ru/uploads/20ea2c1351e828a5.png', 15, 'Экран: 6.1 дюйм Super Retina XDR\nПроцессор: A17 Pro\nПамять: 128 ГБ\nКамера: 48 МП\nБатарея: 3274 мАч'),
(1, 'Samsung Galaxy S24', 'Флагманский смартфон Samsung с AI', 'Galaxy S24 оснащен процессором Snapdragon 8 Gen 3, тройной камерой 50 МП и дисплеем Dynamic AMOLED 2X. Новые возможности искусственного интеллекта делают этот телефон еще умнее.', 79999.00, 'https://storage.yandexcloud.net/fotora.ru/uploads/1b8213bd1d917db4.png', 20, 'Экран: 6.2 дюйм Dynamic AMOLED\nПроцессор: Snapdragon 8 Gen 3\nПамять: 256 ГБ\nКамера: 50 МП\nБатарея: 4000 мАч'),
(2, 'MacBook Pro 14"', 'Профессиональный ноутбук для работы', 'MacBook Pro с чипом M3 Pro, дисплеем Liquid Retina XDR и до 18 часов работы от батареи. Идеален для профессиональной работы, дизайна и разработки.', 199999.00, 'https://storage.yandexcloud.net/fotora.ru/uploads/afb30a1a00b33366.png', 8, 'Экран: 14.2 дюйм Liquid Retina XDR\nПроцессор: M3 Pro\nПамять: 512 ГБ SSD\nОЗУ: 18 ГБ\nБатарея: 70 Вт·ч'),
(2, 'ASUS ROG Strix G16', 'Игровой ноутбук с RTX 4060', 'Мощный игровой ноутбук с процессором Intel Core i7 и видеокартой NVIDIA RTX 4060. Высокая производительность для современных игр и профессиональных задач.', 129999.00, 'https://storage.yandexcloud.net/fotora.ru/uploads/fab4d38bc2ee4808.png', 12, 'Экран: 16 дюйм FHD 165Hz\nПроцессор: Intel Core i7-13650HX\nВидеокарта: RTX 4060\nПамять: 512 ГБ SSD\nОЗУ: 16 ГБ'),
(3, 'iPad Pro 12.9"', 'Планшет для профессионалов', 'iPad Pro с чипом M2, дисплеем Liquid Retina XDR и поддержкой Apple Pencil. Мощный инструмент для творчества и работы.', 99999.00, 'https://storage.yandexcloud.net/fotora.ru/uploads/e37e109397f9a4fa.png', 10, 'Экран: 12.9 дюйм Liquid Retina XDR\nПроцессор: M2\nПамять: 256 ГБ\nКамера: 12 МП\nБатарея: 40.88 Вт·ч'),
(4, 'AirPods Pro 2', 'Беспроводные наушники с шумоподавлением', 'AirPods Pro второго поколения с активным шумоподавлением и пространственным звуком. Качественный звук и удобство использования.', 24999.00, 'https://storage.yandexcloud.net/fotora.ru/uploads/44f715f1d2e6522c.png', 30, 'Тип: Внутриканальные\nШумоподавление: Активное\nБатарея: 6 часов + 24 часа в кейсе\nПодключение: Bluetooth 5.3'),
(4, 'Sony WH-1000XM5', 'Наушники с лучшим шумоподавлением', 'Премиальные наушники с процессором V1 и 30 часами работы от батареи. Лучшее качество звука и комфорт для длительного использования.', 29999.00, 'https://storage.yandexcloud.net/fotora.ru/uploads/804c6cfbf2262b52.png', 18, 'Тип: Накладные\nШумоподавление: Активное\nБатарея: 30 часов\nПодключение: Bluetooth 5.2');

-- Тестовый пользователь (пароль: admin123)
INSERT INTO users (username, email, password) VALUES
('admin', 'admin@shop.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');


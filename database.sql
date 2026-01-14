-- База данных для магазина диванов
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
('Прямые диваны', 'Компактные и удобные решения для любой комнаты'),
('Угловые диваны', 'Максимум посадочных мест и комфорт'),
('Модульные диваны', 'Гибкая конфигурация под ваш интерьер'),
('Диваны-кровати', 'Практичные модели с полноценным спальным местом');

-- Вставка товаров
INSERT INTO products (category_id, name, description, full_description, price, image, stock_quantity, characteristics) VALUES
(1, 'Лотос Лайт', 'Компактный прямой диван для небольших комнат', 'Лотос Лайт — лаконичный прямой диван, который легко вписывается в современный интерьер. Мягкая посадка, аккуратные подлокотники и прочный каркас делают его отличным выбором для ежедневного отдыха.', 28990.00, 'image/Лотос.jpg', 12, 'Размер: 190×90×85 см\nМеханизм: без механизма\nОбивка: велюр\nКаркас: фанера/брус\nНаполнение: ППУ'),
(1, 'Сканди', 'Минималистичный диван в скандинавском стиле', 'Сканди сочетает в себе легкость форм и комфорт. Высокие ножки визуально облегчают конструкцию, а мягкие подушки поддерживают спину и поясницу.', 32990.00, 'image/Сканди.webp', 9, 'Размер: 200×92×88 см\nМеханизм: без механизма\nОбивка: рогожка\nКаркас: массив дерева\nНаполнение: ППУ + холлофайбер'),
(2, 'Нордик Угловой', 'Вместительный угловой диван для гостиной', 'Нордик Угловой создан для больших семей и уютных вечеров. Угол можно выбрать под планировку комнаты, а мягкие подушки обеспечивают расслабление.', 54990.00, 'image/Нордик_угловой.jpg', 6, 'Размер: 260×160×90 см\nМеханизм: еврокнижка\nОбивка: велюр\nКаркас: фанера/брус\nСпальное место: 200×140 см'),
(2, 'Монако', 'Современный угловой диван с глубоким посадом', 'Монако выделяется глубоким посадом и широкими подлокотниками. Подойдет для просторной гостиной и станет центральным элементом интерьера.', 62990.00, 'image/Монако.webp', 4, 'Размер: 280×170×92 см\nМеханизм: дельфин\nОбивка: микровелюр\nКаркас: металлокаркас\nСпальное место: 210×145 см'),
(3, 'Модуль Квадро', 'Модульный диван с возможностью перестановки', 'Квадро позволяет менять конфигурацию под настроение и задачи. Идеален для гостиной или студии, где важна гибкость пространства.', 69990.00, 'image/Модель_Квадро.webp', 5, 'Размер: 240×100×88 см\nМеханизм: без механизма\nОбивка: шенилл\nКаркас: фанера/брус\nМодули: 3 секции'),
(4, 'Комфорт Sleep', 'Диван-кровать для ежедневного сна', 'Комфорт Sleep оснащен надежным механизмом раскладывания и ровным спальным местом. Отличный вариант для гостевой комнаты или студии.', 45990.00, 'image/Лотос.jpg', 8, 'Размер: 210×95×88 см\nМеханизм: тик-так\nОбивка: жаккард\nКаркас: фанера/брус\nСпальное место: 200×150 см');

-- Тестовый пользователь (пароль: admin123)
INSERT INTO users (username, email, password) VALUES
('admin', 'admin@shop.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');


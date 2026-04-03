-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
-- Хост: 127.0.0.1
-- Время создания: Апр 03 2026 г., 19:42
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- База данных: `flowwow_db`

-- Структура таблицы `admins`
CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Дамп данных таблицы `admins`
INSERT INTO `admins` (`id`, `username`, `password`, `email`, `created_at`) VALUES
(1, 'admin', '$2y$10$d1eS1sXbg8pD9lUCg82tV.Or0mUIvUERT6dF4l8Lpun9dq9a3jjua', 'admin@flowwow.ru', '2026-04-01 20:38:01');

-- Структура таблицы `categories`
CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `slug` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Дамп данных таблицы `categories` (ИСПРАВЛЕНЫ URL - УДАЛЕНЫ ВСЕ ПРОБЕЛЫ!)
INSERT INTO `categories` (`id`, `name`, `description`, `slug`, `image`, `created_at`) VALUES
(1, 'Свадебные', 'Идеальные букеты для вашего особенного дня. Созданы с любовью и вниманием к деталям.', 'wedding', 'https://i.pinimg.com/736x/04/99/5d/04995d268635d11f1ee0a659525a0711.jpg', '2026-03-31 22:06:02'),
(2, 'Букеты на день рождения', 'Яркие и праздничные композиции для самых радостных моментов.', 'birthday', 'https://i.pinimg.com/736x/aced/d2/acedd2e2b953d0637e41e9fffdbbfee7.jpg', '2026-03-31 22:06:02'),
(3, 'Романтические букеты', 'Для признаний в любви и особенных моментов.', 'romantic', 'https://i.pinimg.com/736x/d9/6d/7c/d96d7c6e332d711c13acb67193b7380a.jpg', '2026-03-31 22:06:02'),
(4, 'Деловые букеты', 'Строгие и элегантные композиции для бизнес-партнеров.', 'business', 'https://i.pinimg.com/736x/44/b8/fa/44b8fa8a8744b195159eb5a3a19e2919.jpg', '2026-03-31 22:06:02');

-- Структура таблицы `orders`
CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `full_name` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text NOT NULL,
  `delivery_date` date DEFAULT NULL,
  `delivery_time` varchar(50) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('new','processing','delivered','cancelled') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Структура таблицы `order_items`
CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Структура таблицы `products`
CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `rating` decimal(2,1) DEFAULT 0.0,
  `reviews_count` int(10) UNSIGNED DEFAULT 0,
  `is_hit` tinyint(1) DEFAULT 0,
  `is_new` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Дамп данных таблицы `products` (ИСПРАВЛЕНЫ URL!)
INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `old_price`, `image`, `rating`, `reviews_count`, `is_hit`, `is_new`, `created_at`) VALUES
(3, 1, 'Элегантность', 'Белые розы, гортензии', 4200.00, NULL, 'https://i.pinimg.com/736x/c4/ae/f0/c4aef06a3a32c70ce1ed75271ab1d3e5.jpg', 5.0, 32, 0, 1, '2026-03-31 22:06:02'),
(4, 1, 'Невеста', 'Белые пионы, розы, эвкалипт', 5000.00, NULL, 'https://i.pinimg.com/736x/b2/96/77/b2967780076aac925b6c4a7398be6788.jpg', 5.0, 12, 1, 0, '2026-03-31 22:06:02'),
(5, 2, 'Радость', 'Яркие герберы и хризантемы', 3200.00, NULL, 'https://i.pinimg.com/736x/c3/e2/60/c3e26031a5be296b2db4df0cbe002d74.jpg', 4.0, 7, 0, 0, '2026-03-31 22:06:02'),
(6, 2, 'Праздник', 'Ранункулюсы, тюльпаны и гиацинты', 4800.00, NULL, 'https://i.pinimg.com/736x/1b/d5/bc/1bd5bca8f6efdfcee2b1c03e0906dc40.jpg', 5.0, 10, 1, 0, '2026-03-31 22:06:02'),
(7, 3, 'Любимой', 'Красные розы, гипсофила', 3200.00, NULL, 'https://i.pinimg.com/736x/03/93/d7/0393d78272a9a765b7520dcb59154c57.jpg', 5.0, 24, 1, 0, '2026-03-31 22:06:02'),
(8, 3, 'Нежность', 'Розы, пионы, эвкалипт', 3500.00, NULL, 'https://i.pinimg.com/736x/1a/4f/69/1a4f691a708ad3a6c7a5681aa8a183e4.jpg', 4.0, 18, 0, 0, '2026-03-31 22:06:02'),
(9, 4, 'Королевский', 'Орхидеи, розы, каллы', 6500.00, NULL, 'https://i.pinimg.com/736x/f9/33/bb/f933bbe990be5869572403ecf0b7b10f.jpg', 5.0, 6, 0, 0, '2026-03-31 22:06:02');

-- Структура таблицы `reviews`
CREATE TABLE `reviews` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `author_name` varchar(100) DEFAULT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Структура таблицы `users`
CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Дамп данных таблицы `users`
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `created_at`, `reset_token`, `reset_expires`) VALUES
(1, 'Андрей Оноколов', 'andrej@gmail.com', '89614209712', '$2y$10$CUXy0gY3EG/07LgnSmq1b.3PIec0WkzdMjQj0y/OPIXvLlKVUgFgu', '2026-04-02 19:55:56', NULL, NULL);

-- Структура таблицы `wishlist`
CREATE TABLE `wishlist` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Индексы сохранённых таблиц
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_categories_slug` (`slug`);

ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_products_is_hit` (`is_hit`),
  ADD KEY `idx_products_category_hit` (`category_id`,`is_hit`);

ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_email` (`email`);

ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

-- AUTO_INCREMENT для сохранённых таблиц
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

ALTER TABLE `reviews`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

-- Ограничения внешнего ключа
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
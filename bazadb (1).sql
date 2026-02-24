-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Фев 19 2026 г., 14:52
-- Версия сервера: 8.0.30
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `bazadb`
--

-- --------------------------------------------------------

--
-- Структура таблицы `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `qty` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `home_showcase_products`
--

CREATE TABLE `home_showcase_products` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` int DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cost` int DEFAULT NULL,
  `img` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `home_showcase_products`
--

INSERT INTO `home_showcase_products` (`id`, `product_id`, `name`, `description`, `cost`, `img`, `sort_order`) VALUES
(1, 2, 'Лакомства для собак', 'Натуральные печенья с мясом и шпинатом — вкусное поощрение для тренировок и прогулок.', NULL, 'assets\\img\\172617.jpg', 1),
(2, 5, 'Игрушка-кость для собак', 'Прочная резиновая игрушка для активных игр, тренировки челюсти и снятия стресса у питомца.', NULL, '75250.jpg', 4),
(3, 9, 'Игрушка-кольцо для собак', 'Интерактивное кольцо для перетяжек и совместных игр: развивает выносливость и удерживает внимание собаки.', NULL, '7290f.webp', 5),
(4, 3, 'Лакомства для собак', 'Натуральные печенья с мясом и шпинатом — вкусное поощрение для тренировок и прогулок.', 1212, 'assets\\img\\172617.jpg', 2),
(5, 1, 'Лакомства для собак', 'Натуральные печенья с мясом и шпинатом — вкусное поощрение для тренировок и прогулок.', 1212, 'assets\\img\\172617.jpg', 3),
(6, 10, 'Игрушка для кошек', 'Интерактивная игрушка-мышка для активных игр, развития охотничьего инстинкта и ежедневной активности питомца.', 1231, 'assets\\img\\7191.jpg', 6);

-- --------------------------------------------------------

--
-- Структура таблицы `home_slides`
--

CREATE TABLE `home_slides` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `home_slides`
--

INSERT INTO `home_slides` (`id`, `title`, `image`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Слайд 1', 'assets/img/images.jfif', 1, 1, '2026-02-18 16:03:46', '2026-02-18 13:29:03'),
(2, 'Слайд 2', 'assets/img/images (1).jfif', 2, 1, '2026-02-18 16:03:46', '2026-02-18 16:03:46'),
(3, 'Слайд 3', 'assets/img/MAT_7255792_PCE_LV.avif', 3, 1, '2026-02-18 16:03:46', '2026-02-18 16:03:46');

-- --------------------------------------------------------

--
-- Структура таблицы `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, 'create_cart_and_orders_tables', 1),
(2, 'create_home_slides_table', 2),
(3, 'create_home_showcase_products_table', 3),
(4, 'update_home_showcase_products_for_path_mode', 4),
(5, 'remove_timestamps_from_home_showcase_products_table', 5),
(6, 'drop_unique_product_id_from_home_showcase_products', 6);

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` int NOT NULL,
  `total_qty` int NOT NULL DEFAULT '0',
  `total_cost` int NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_qty`, `total_cost`, `status`, `created_at`, `updated_at`) VALUES
(2, 4, 1, 1231, 'new', '2026-02-18 13:08:22', '2026-02-18 13:08:22'),
(3, 7, 1, 1231, 'new', '2026-02-19 04:44:59', '2026-02-19 04:44:59');

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cost` int NOT NULL,
  `qty` int NOT NULL,
  `subtotal` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `name`, `cost`, `qty`, `subtotal`, `created_at`, `updated_at`) VALUES
(2, 2, 1, 'Кошки', 1231, 1, 1231, '2026-02-18 13:08:22', '2026-02-18 13:08:22'),
(3, 3, 1, 'Кошки', 1231, 1, 1231, '2026-02-19 04:44:59', '2026-02-19 04:44:59');

-- --------------------------------------------------------

--
-- Структура таблицы `Products`
--

CREATE TABLE `Products` (
  `id` int NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `cost` int NOT NULL,
  `img` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `Products`
--

INSERT INTO `Products` (`id`, `description`, `name`, `cost`, `img`) VALUES
(1, 'домашнее животное', 'Кошки', 1231, 'assets/img/cat-icon_609277-3779.avif'),
(2, 'домашнее животное', 'Кошки', 1231, 'assets/img/cat-icon_609277-3779.avif'),
(3, 'домашнее животное', 'Кошки', 1231, 'assets/img/cat-icon_609277-3779.avif'),
(4, 'домашнее животное', 'Кошки', 1231, 'assets/img/cat-icon_609277-3779.avif'),
(5, 'Сухой корм с лососем для котят до 12 месяцев: поддерживает здоровый рост, развитие иммунитета и мягкое пищеварение. Оптимальный баланс белков, витаминов и минералов для активного и крепкого питомца.', 'Корм', 1231, 'assets/img/images (2).jfif'),
(6, 'Сухой корм с лососем для котят до 12 месяцев: поддерживает здоровый рост, развитие иммунитета и мягкое пищеварение. Оптимальный баланс белков, витаминов и минералов для активного и крепкого питомца.', 'Корм', 1231, 'assets/img/images (2).jfif'),
(7, 'Сухой корм с лососем для котят до 12 месяцев: поддерживает здоровый рост, развитие иммунитета и мягкое пищеварение. Оптимальный баланс белков, витаминов и минералов для активного и крепкого питомца.', 'Корм', 1231, 'assets/img/images (2).jfif'),
(8, 'Сухой корм с лососем для котят до 12 месяцев: поддерживает здоровый рост, развитие иммунитета и мягкое пищеварение. Оптимальный баланс белков, витаминов и минералов для активного и крепкого питомца.', 'Корм', 1231, 'assets/img/images (2).jfif'),
(9, 'Антигельминтные таблетки широкого спектра для собак и кошек. Помогают в профилактике и борьбе с основными видами гельминтов, поддерживая здоровье питомца и его активность.', 'Лекарства', 1231, 'assets/img/5670f.webp'),
(10, 'Антигельминтные таблетки широкого спектра для собак и кошек. Помогают в профилактике и борьбе с основными видами гельминтов, поддерживая здоровье питомца и его активность.', 'Лекарства', 1231, 'assets/img/5670f.webp'),
(11, 'Антигельминтные таблетки широкого спектра для собак и кошек. Помогают в профилактике и борьбе с основными видами гельминтов, поддерживая здоровье питомца и его активность.', 'Лекарства', 1231, 'assets/img/5670f.webp'),
(12, 'Антигельминтные таблетки широкого спектра для собак и кошек. Помогают в профилактике и борьбе с основными видами гельминтов, поддерживая здоровье питомца и его активность.', 'Лекарства', 1231, 'assets/img/5670f.webp');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `surname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `patronymic` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `login` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role_id` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `surname`, `patronymic`, `email`, `login`, `password`, `role_id`, `created_at`, `updated_at`) VALUES
(7, 'vgbhnjmk,', 'sdfsdfds', 'sdfdsfds', 'vdfsfsdfsdfdsfb@gmail.com', 'cvcvcvcvcv', '$2y$10$/07pnTqc6QHr5fGETNv.A.7bF99n3qTEYDflCFR/yeVde4go7DHU.', 1, '2026-02-19 04:44:32', '2026-02-19 04:44:32'),
(8, 'dfvvfdg', 'fgddfgfdg', 'fdgdfgdfg', 'fsddsf@gmail.com', 'dsdsfdsfdf', '$2y$10$GXeYMxInub8zXsuTphpu..0Mtsa6UcAwWHCXSyZEGjSXD5Pk4S0Ui', 1, '2026-02-19 06:30:30', '2026-02-19 06:30:30'),
(9, 'dsdsad', 'dsadsd', 'sadsad', 'dsadsa89b@gmail.com', 'qwerty', '$2y$10$2CKYVmjWZ9sUuDPlma0Yke.cgEMxb95Zp2MOgAWgwJY7PP35CIDTi', 2, '2026-02-19 06:35:10', '2026-02-19 06:35:10');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cart_items_user_id_product_id_unique` (`user_id`,`product_id`),
  ADD KEY `cart_items_user_id_index` (`user_id`),
  ADD KEY `cart_items_product_id_index` (`product_id`);

--
-- Индексы таблицы `home_showcase_products`
--
ALTER TABLE `home_showcase_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `home_showcase_products_sort_order_index` (`sort_order`),
  ADD KEY `home_showcase_products_product_id_index` (`product_id`);

--
-- Индексы таблицы `home_slides`
--
ALTER TABLE `home_slides`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_index` (`user_id`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_index` (`order_id`),
  ADD KEY `order_items_product_id_index` (`product_id`);

--
-- Индексы таблицы `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `home_showcase_products`
--
ALTER TABLE `home_showcase_products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `home_slides`
--
ALTER TABLE `home_slides`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `Products`
--
ALTER TABLE `Products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

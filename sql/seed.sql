-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Дек 19 2026 г., 17:24
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `magaria_portal`
--

-- --------------------------------------------------------

--
-- Структура таблицы `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `documents`
--

INSERT INTO `documents` (`id`, `title`, `file_path`, `category`, `uploaded_by`, `uploaded_at`) VALUES
(1, 'Сертификат ISO 22000', 'docs/iso22000.pdf', 'Сертификаты', 1, '2026-12-19 08:04:26'),
(2, 'Прайс-лист 2026', 'docs/price2026.pdf', 'Коммерческие', 1, '2026-12-19 08:04:26'),
(3, 'Рецептурная карта — Томатный', 'docs/recipe_tomato.pdf', 'Рецептуры', 2, '2026-12-19 08:04:26'),
(4, 'Рецептурная карта — Барбекю', 'docs/recipe_bbq.pdf', 'Рецептуры', 2, '2026-12-19 08:04:26'),
(5, 'Договор поставки (шаблон)', 'docs/contract_template.docx', 'Договоры', 1, '2026-12-19 08:04:26'),
(6, 'Инструкция по хранению', 'docs/storage.pdf', 'Инструкции', 3, '2026-12-19 08:04:26'),
(7, 'Техника безопасности', 'docs/safety.pdf', 'Инструкции', 4, '2026-12-19 08:04:26'),
(8, 'План производства на январь', 'docs/production_jan.pdf', 'Планы', 2, '2026-12-19 08:04:26'),
(9, 'Отчёт по продажам за декабрь', 'docs/sales_dec.pdf', 'Отчёты', 1, '2026-12-19 08:04:26'),
(10, 'Каталог продукции 2026', 'docs/catalog2026.pdf', 'Коммерческие', 1, '2026-12-19 08:04:26'),
(11, 'Сертификат ХАССП', 'docs/haccp.pdf', 'Сертификаты', 1, '2026-12-19 08:04:26'),
(12, 'Анкета клиента', 'docs/client_form.docx', 'Формы', 3, '2026-12-19 08:04:26');

-- --------------------------------------------------------

--
-- Структура таблицы `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `published_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `news`
--

INSERT INTO `news` (`id`, `title`, `content`, `author_id`, `published_at`) VALUES
(1, 'Запуск нового соуса «Халапеньо»', 'Мы рады представить новый острый соус с перцем халапеньо. Доступен с 1 января.', 1, '2026-12-19 08:04:26'),
(2, 'Новогодняя акция', 'Скидка 15% на все соусы при заказе от 5 штук до 15 января.', 1, '2026-12-19 08:04:26'),
(3, 'Дегустации в январе', 'Приглашаем всех желающих на дегустации нашей продукции. Запись через сайт.', 1, '2026-12-19 08:04:26'),
(4, 'Итоги года', 'Компания «МАГАРИА» подвела итоги 2025 года. Рост продаж составил 25%.', 2, '2026-12-19 08:04:26'),
(5, 'Новый цех производства', 'Открыт дополнительный цех по производству соусов в Московской области.', 2, '2026-12-19 08:04:26'),
(6, 'Партнёрство с сетью ресторанов', 'Подписано соглашение о поставках соусов в сеть ресторанов «Вкусно».', 1, '2026-12-19 08:04:26'),
(7, 'Обновление упаковки', 'Вся продукция теперь выпускается в новой эко-упаковке.', 3, '2026-12-19 08:04:26'),
(8, 'Сертификация ISO', 'Компания прошла сертификацию ISO 22000 по безопасности пищевой продукции.', 1, '2026-12-19 08:04:26'),
(9, 'Мастер-класс для поваров', 'Провели мастер-класс для поваров по использованию соусов в блюдах.', 4, '2026-12-19 08:04:26'),
(10, 'Расширение ассортимента', 'В 2026 году планируется выпуск 5 новых вкусов соусов.', 2, '2026-12-19 08:04:26'),
(11, 'День открытых дверей', 'Приглашаем на день открытых дверей на нашем производстве 20 января.', 1, '2026-12-19 08:04:26'),
(12, 'Конкурс рецептов', 'Объявляем конкурс рецептов с использованием наших соусов. Приз — годовой запас продукции.', 1, '2026-12-19 08:04:26'),
(13, 'Акция 1+1=3', 'Успейте купить нашу новинку соус Халапеньо и любой другой соус из нашего каталога чтобы получить 3 соус бесплатно!!!', 1, '2026-12-19 09:30:16');

-- --------------------------------------------------------

--
-- Структура таблицы `profiles`
--

CREATE TABLE `profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `profiles`
--

INSERT INTO `profiles` (`id`, `user_id`, `full_name`, `position`, `phone`, `department`) VALUES
(1, 1, 'Администратор Системы', 'Системный администратор', '+7 (900) 000-00-01', 'IT-отдел'),
(2, 2, 'Иванов Иван Иванович', 'Технолог', '+7 (900) 000-00-02', 'Производство'),
(3, 3, 'Петрова Мария Сергеевна', 'Менеджер по продажам', '+7 (900) 000-00-03', 'Отдел продаж'),
(4, 4, 'Сидоров Алексей Петрович', 'Начальник цеха', '+7 (900) 000-00-04', 'Производство'),
(5, 5, 'Кузнецова Елена Викторовна', 'Бухгалтер', '+7 (900) 000-00-05', 'Бухгалтерия'),
(6, 6, 'Смирнов Дмитрий', 'Клиент', '+7 (900) 000-00-06', ''),
(7, 7, 'Волкова Анна', 'Клиент', '+7 (900) 000-00-07', ''),
(8, 8, 'Морозов Сергей', 'Клиент', '+7 (900) 000-00-08', ''),
(9, 9, 'Новикова Ольга', 'Клиент', '+7 (900) 000-00-09', ''),
(10, 10, 'Федоров Павел', 'Клиент', '+7 (900) 000-00-10', ''),
(11, 11, 'Соколова Татьяна', 'Клиент', '+7 (900) 000-00-11', ''),
(12, 12, 'Попов Андрей', 'Клиент', '+7 (900) 000-00-12', ''),
(13, 13, 'Эмиля', '', '+7 (900) 143-43-55', NULL),
(14, 14, 'Иван', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `sauces`
--

CREATE TABLE `sauces` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `heat_level` int(11) DEFAULT NULL CHECK (`heat_level` between 1 and 10),
  `price` decimal(10,2) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `sauces`
--

INSERT INTO `sauces` (`id`, `name`, `description`, `heat_level`, `price`, `image_url`, `is_active`) VALUES
(1, 'Классический томатный', 'Традиционный соус из спелых томатов с базиликом', 2, 250.00, 'img/sauce1.jpg', 1),
(2, 'Острый чили', 'Пикантный соус с перцем чили и чесноком', 8, 320.00, 'img/sauce2.jpg', 1),
(3, 'Барбекю', 'Дымный соус с копчёным ароматом для мяса', 4, 290.00, 'img/sauce3.jpg', 1),
(4, 'Сырный', 'Нежный сливочный соус с сыром чеддер', 1, 310.00, 'img/sauce4.jpg', 1),
(5, 'Терияки', 'Азиатский соус на основе сои и имбиря', 2, 280.00, 'img/sauce5.jpg', 1),
(6, 'Халапеньо', 'Соус с зелёным перцем халапеньо', 9, 350.00, 'img/sauce6.jpg', 1),
(7, 'Карри', 'Пряный соус с индийскими специями', 6, 300.00, 'img/sauce7.jpg', 1),
(8, 'Тартар', 'Соус на основе майонеза с травами', 1, 260.00, 'img/sauce8.jpg', 1),
(9, 'Сацебели', 'Грузинский соус из томатов и кинзы', 5, 290.00, 'img/sauce9.jpg', 1),
(10, 'Блю чиз', 'Соус с голубым сыром и сливками', 1, 330.00, 'img/sauce10.jpg', 1),
(11, 'Аджика', 'Острая аджика по домашнему рецепту', 7, 310.00, 'img/sauce11.jpg', 1),
(12, 'Медово-горчичный', 'Сладко-острый соус для салатов', 3, 270.00, 'img/sauce12.jpg', 1),
(13, 'Кисло-сладкий', '', 1, 250.00, NULL, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `tasting_bookings`
--

CREATE TABLE `tasting_bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `slot_id` int(11) NOT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `tasting_bookings`
--

INSERT INTO `tasting_bookings` (`id`, `user_id`, `slot_id`, `status`, `created_at`) VALUES
(1, 6, 1, 'confirmed', '2026-12-19 08:04:26'),
(2, 7, 1, 'confirmed', '2026-12-19 08:04:26'),
(3, 8, 2, 'confirmed', '2026-12-19 08:04:26'),
(4, 9, 4, 'confirmed', '2026-12-19 08:04:26'),
(5, 10, 4, 'pending', '2026-12-19 08:04:26'),
(6, 11, 4, 'confirmed', '2026-12-19 08:04:26'),
(7, 12, 7, 'confirmed', '2026-12-19 08:04:26'),
(8, 6, 3, 'pending', '2026-12-19 08:04:26'),
(9, 7, 5, 'cancelled', '2026-12-19 08:04:26'),
(10, 8, 6, 'pending', '2026-12-19 08:04:26'),
(11, 9, 8, 'confirmed', '2026-12-19 08:04:26'),
(12, 10, 11, 'pending', '2026-12-19 08:04:26'),
(13, 11, 11, 'confirmed', '2026-12-19 08:04:26'),
(14, 12, 12, 'pending', '2026-12-19 08:04:26'),
(15, 6, 9, 'confirmed', '2026-12-19 08:04:26'),
(16, 13, 1, 'confirmed', '2026-12-19 08:49:32');

-- --------------------------------------------------------

--
-- Структура таблицы `tasting_slots`
--

CREATE TABLE `tasting_slots` (
  `id` int(11) NOT NULL,
  `slot_date` date NOT NULL,
  `slot_time` time NOT NULL,
  `max_people` int(11) DEFAULT 5,
  `current_people` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `tasting_slots`
--

INSERT INTO `tasting_slots` (`id`, `slot_date`, `slot_time`, `max_people`, `current_people`) VALUES
(1, '2027-01-10', '11:00:00', 5, 3),
(2, '2027-01-10', '14:00:00', 5, 1),
(3, '2027-01-15', '12:00:00', 5, 0),
(4, '2027-01-15', '16:00:00', 5, 3),
(5, '2027-01-20', '11:00:00', 5, 0),
(6, '2027-01-20', '15:00:00', 5, 0),
(7, '2027-01-25', '12:00:00', 5, 1),
(8, '2027-01-25', '17:00:00', 5, 0),
(9, '2027-02-01', '11:00:00', 5, 0),
(10, '2027-02-01', '14:00:00', 5, 0),
(11, '2027-02-05', '12:00:00', 5, 2),
(12, '2027-02-05', '16:00:00', 5, 0),
(13, '2027-01-03', '13:00:00', 5, 0);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','employee','client') DEFAULT 'client',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@magaria.ru', '$2y$10$RzMhcyX6T1REezoeB4HnpOjJgAEaVpOR.K8Wnsxvp/RcbO1lIxSum', 'admin', '2026-12-19 08:04:25'),
(2, 'ivanov', 'ivanov@magaria.ru', '$2y$10$RzMhcyX6T1REezoeB4HnpOjJgAEaVpOR.K8Wnsxvp/RcbO1lIxSum', 'employee', '2026-12-19 08:04:25'),
(3, 'petrova', 'petrova@magaria.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', '2026-12-19 08:04:25'),
(4, 'sidorov', 'sidorov@magaria.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', '2026-12-19 08:04:25'),
(5, 'kuznetsova', 'kuznetsova@magaria.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', '2026-12-19 08:04:25'),
(6, 'smirnov', 'smirnov@magaria.ru', '$2y$10$RzMhcyX6T1REezoeB4HnpOjJgAEaVpOR.K8Wnsxvp/RcbO1lIxSum', 'client', '2026-12-19 08:04:25'),
(7, 'volkova', 'volkova@magaria.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', '2026-12-19 08:04:25'),
(8, 'morozov', 'morozov@magaria.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', '2026-12-19 08:04:25'),
(9, 'novikova', 'novikova@magaria.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', '2026-12-19 08:04:25'),
(10, 'fedorov', 'fedorov@magaria.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', '2026-12-19 08:04:25'),
(11, 'sokolova', 'sokolova@magaria.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', '2026-12-19 08:04:25'),
(12, 'popov', 'popov@magaria.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', '2026-12-19 08:04:25'),
(13, 'Эмиля', 'emilagi777@gmail.com', '$2y$10$HSmpcdyMRBNt/4CC.Gn1R.uMEwS8HPH6dVk.Y1NbtZ4S9pEzq1cHS', 'client', '2026-12-19 08:35:04'),
(14, 'Иван', 'adminnew@magaria.ru', '$2y$10$DbXo6ozXK3FmfvUz05qJGePO/CIbSftb.5xsq8Ak0N/NDy8Lt3Rn.', 'admin', '2026-12-19 16:07:12');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `uploaded_by` (`uploaded_by`);

--
-- Индексы таблицы `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD KEY `author_id` (`author_id`);

--
-- Индексы таблицы `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Индексы таблицы `sauces`
--
ALTER TABLE `sauces`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `tasting_bookings`
--
ALTER TABLE `tasting_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `slot_id` (`slot_id`);

--
-- Индексы таблицы `tasting_slots`
--
ALTER TABLE `tasting_slots`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблицы `sauces`
--
ALTER TABLE `sauces`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `tasting_bookings`
--
ALTER TABLE `tasting_bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `tasting_slots`
--
ALTER TABLE `tasting_slots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `news`
--
ALTER TABLE `news`
  ADD CONSTRAINT `news_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `profiles`
--
ALTER TABLE `profiles`
  ADD CONSTRAINT `profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `tasting_bookings`
--
ALTER TABLE `tasting_bookings`
  ADD CONSTRAINT `tasting_bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tasting_bookings_ibfk_2` FOREIGN KEY (`slot_id`) REFERENCES `tasting_slots` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

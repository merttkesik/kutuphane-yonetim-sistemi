SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `announcements` (`id`, `title`, `content`, `user_id`, `created_at`) VALUES
(1, 'Yeni Sezon Duyurusu', 'Kütüphanemize 50 adet yeni eser eklenmiştir. Tüm üyelerimizi bekleriz.', 1, '2026-04-07 09:21:18'),
(2, 'Çalışma Saatleri Güncellemesi', 'Ramazan ayı boyunca kütüphanemiz saat 21:00\'e kadar açık olacaktır.', 1, '2026-04-07 09:21:18');

CREATE TABLE `authors` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `authors` (`id`, `first_name`, `last_name`, `bio`, `created_at`) VALUES
(1, 'Victor', 'Hugo', 'Fransız yazar ve şair, Romantizm akımının en önemli isimlerinden biri.', '2026-04-07 09:21:18'),
(2, 'George', 'Orwell', 'İngiliz yazar, 20. yüzyılın en etkili siyasi yazarlarından.', '2026-04-07 09:21:18'),
(5, 'Sabahattin', 'Ali', 'Türk edebiyatının usta öykücü ve romancılarından biri.', '2026-04-07 09:21:18'),
(6, 'J.K.', 'Rowling', 'Harry Potter serisinin dünyaca ünlü yazarı.', '2026-04-07 09:21:18'),
(8, 'Fyodor', 'Dostoyevski', 'Rus edebiyatının psikolojik derinliği en yüksek yazarlarından.', '2026-04-07 09:21:18'),
(9, 'Isaac', 'Asimov', 'Bilim kurgu türünün en üretken ve etkili yazarlarından biri.', '2026-04-07 09:21:18'),
(10, 'Agatha', 'Christie', 'Cinayet ve gizem romanlarının kraliçesi.', '2026-04-07 09:21:18'),
(11, 'Stefan', 'Zweig', 'Avusturyalı biyografi ve novella yazarı.', '2026-04-07 09:21:18');

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `author_id` int(11) NOT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `publish_year` int(11) DEFAULT NULL,
  `stock` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `books` (`id`, `title`, `category_id`, `author_id`, `isbn`, `publish_year`, `stock`, `created_at`) VALUES
(1, 'Sefiller', 1, 1, '9786053325605', 2020, 5, '2026-04-07 09:21:18'),
(3, '1984', 2, 2, '9789750718533', 2021, 10, '2026-04-07 09:21:18'),
(4, 'Hayvan Çiftliği', 1, 2, '9789750719387', 2022, 8, '2026-04-07 09:21:18'),
(8, 'Kürk Mantolu Madonna', 1, 5, '9789753631618', 2020, 12, '2026-04-07 09:21:18'),
(10, 'Harry Potter ve Felsefe Taşı', 8, 6, '9789750802942', 2021, 15, '2026-04-07 09:21:18'),
(11, 'Harry Potter ve Sırlar Odası', 8, 6, '9789750802959', 2021, 12, '2026-04-07 09:21:18'),
(14, 'Suç ve Ceza', 1, 8, '9786053325607', 2021, 11, '2026-04-07 09:21:18'),
(16, 'Vakıf', 2, 9, '9786053325609', 2022, 6, '2026-04-07 09:21:18'),
(18, 'Doğu Ekspresinde Cinayet', 7, 10, '9789754050011', 2020, 8, '2026-04-07 09:21:18'),
(21, 'Olağanüstü Bir Gece', 1, 11, '9786053326085', 2021, 15, '2026-04-07 09:21:18');

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'Dünya Klasikleri', '2026-04-07 09:21:18'),
(2, 'Bilim Kurgu', '2026-04-07 09:21:18'),
(3, 'Tarih', '2026-04-07 09:21:18'),
(4, 'Felsefe', '2026-04-07 09:21:18'),
(5, 'Psikoloji', '2026-04-07 09:21:18'),
(6, 'Kişisel Gelişim', '2026-04-07 09:21:18'),
(7, 'Polisiye', '2026-04-07 09:21:18'),
(8, 'Macera', '2026-04-07 09:21:18'),
(9, 'Sanat', '2026-04-07 09:21:18'),
(11, 'Bilim', '2026-04-07 09:21:18');

CREATE TABLE `loans` (
  `id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `loan_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('active','returned') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `loans` (`id`, `book_id`, `member_id`, `user_id`, `loan_date`, `due_date`, `return_date`, `status`, `created_at`) VALUES
(1, 1, 1, 1, '2026-03-01', '2026-03-15', '2026-03-12', 'returned', '2026-04-07 09:21:18'),
(2, 3, 2, 1, '2026-04-02', '2026-04-17', NULL, 'active', '2026-04-07 09:21:18'),
(3, 4, 3, 2, '2026-02-01', '2026-02-15', NULL, 'active', '2026-04-07 09:21:18');

CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `email` varchar(100) NOT NULL,
  `attempts` int(11) DEFAULT 1,
  `last_attempt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `identity_number` varchar(20) DEFAULT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `member_number` varchar(50) DEFAULT NULL,
  `first_login` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `members` (`id`, `identity_number`, `first_name`, `last_name`, `email`, `password`, `phone`, `birth_date`, `member_number`, `first_login`, `created_at`) VALUES
(1, '10000000035', 'Mehmet', 'Demir', 'mehmet@example.com', '$2y$10$8zmhNS1UjQINRqZmEctcDOWsLJ7YbpOEBtNoxGz740yKikE5Dn/Ay', '5551112233', '1990-05-15', 'M001', 0, '2026-04-07 09:21:18'),
(2, '10000000011', 'Ayşe', 'Kurt', 'ayse@example.com', '$2y$10$8zmhNS1UjQINRqZmEctcDOWsLJ7YbpOEBtNoxGz740yKikE5Dn/Ay', '5552223344', '1995-08-20', 'M002', 0, '2026-04-07 09:21:18'),
(3, '10000000012', 'Demo', 'User', 'user@example.com', '$2y$10$8zmhNS1UjQINRqZmEctcDOWsLJ7YbpOEBtNoxGz740yKikE5Dn/Ay', '5553334455', '1988-11-02', 'M003', 0, '2026-04-07 09:21:18'),
(4, '10000000013', 'Elif', 'Şahin', 'elif@example.com', '$2y$10$8zmhNS1UjQINRqZmEctcDOWsLJ7YbpOEBtNoxGz740yKikE5Dn/Ay', '5554445566', '1992-03-25', 'M004', 0, '2026-04-07 09:21:18'),
(5, '10000000014', 'Burak', 'Öztürk', 'burak@example.com', '$2y$10$8zmhNS1UjQINRqZmEctcDOWsLJ7YbpOEBtNoxGz740yKikE5Dn/Ay', '5555556677', '1985-07-10', 'M005', 0, '2026-04-07 09:21:18'),
(6, '10000000015', 'Selin', 'Kılıç', 'selin@example.com', '$2y$10$8zmhNS1UjQINRqZmEctcDOWsLJ7YbpOEBtNoxGz740yKikE5Dn/Ay', '5556667788', '1998-12-30', 'M006', 0, '2026-04-07 09:21:18'),
(7, '10000000016', 'Deniz', 'Aydın', 'deniz@example.com', '$2y$10$8zmhNS1UjQINRqZmEctcDOWsLJ7YbpOEBtNoxGz740yKikE5Dn/Ay', '5557778899', '2000-01-05', 'M007', 0, '2026-04-07 09:21:18'),
(8, '10000000017', 'Fatma', 'Arslan', 'fatma@example.com', '$2y$10$8zmhNS1UjQINRqZmEctcDOWsLJ7YbpOEBtNoxGz740yKikE5Dn/Ay', '5558889900', '1980-09-18', 'M008', 0, '2026-04-07 09:21:18'),
(9, '10000000018', 'Murat', 'Çelik', 'murat@example.com', '$2y$10$8zmhNS1UjQINRqZmEctcDOWsLJ7YbpOEBtNoxGz740yKikE5Dn/Ay', '5559990011', '1993-02-14', 'M009', 0, '2026-04-07 09:21:18'),
(10, '10000000019', 'Zeynep', 'Gül', 'zeynep@example.com', '$2y$10$8zmhNS1UjQINRqZmEctcDOWsLJ7YbpOEBtNoxGz740yKikE5Dn/Ay', '5550001122', '1997-06-22', 'M010', 0, '2026-04-07 09:21:18');

CREATE TABLE `penalties` (
  `id` int(11) NOT NULL,
  `loan_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `is_paid` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `penalties` (`id`, `loan_id`, `amount`, `is_paid`, `created_at`) VALUES
(1, 3, 450.00, 0, '2026-04-07 09:21:18');

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES
(1, 'library_name', 'Kütüphane'),
(2, 'daily_penalty_amount', '5.00');

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `staff_number` varchar(20) DEFAULT NULL,
  `identity_number` varchar(20) DEFAULT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff') DEFAULT 'staff',
  `first_login` tinyint(1) DEFAULT 1,
  `membership_status` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `staff_number`, `identity_number`, `first_name`, `last_name`, `email`, `phone`, `birth_date`, `password`, `role`, `first_login`, `membership_status`, `created_at`) VALUES
(1, '0001', '11111111111', 'Admin', 'User', 'admin@admin.com', '1234', '1222-12-12', '$2y$10$3IveglqezFqUZ4VUBnX0I..VbhB/CuaoY163mPyj4m2UfeOZe2VXS', 'admin', 0, 3, '2026-03-11 13:06:22'),
(2, 'S002', '22222222222', 'Demo', 'User', 'demo@demo.com', '12313', '1222-12-12', '$2y$10$3IveglqezFqUZ4VUBnX0I..VbhB/CuaoY163mPyj4m2UfeOZe2VXS', 'staff', 0, 2, '2026-03-11 13:06:22');

ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `authors`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `author_id` (`author_id`);

ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `identity_number` (`identity_number`),
  ADD UNIQUE KEY `member_number` (`member_number`);

ALTER TABLE `penalties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loan_id` (`loan_id`);

ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `identity_number` (`identity_number`),
  ADD UNIQUE KEY `staff_number` (`staff_number`);

ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `authors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

ALTER TABLE `loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `login_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

ALTER TABLE `penalties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `books_ibfk_2` FOREIGN KEY (`author_id`) REFERENCES `authors` (`id`) ON DELETE CASCADE;

ALTER TABLE `loans`
  ADD CONSTRAINT `loans_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `loans_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `loans_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `logs`
  ADD CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `penalties`
  ADD CONSTRAINT `penalties_ibfk_1` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE CASCADE;
COMMIT;
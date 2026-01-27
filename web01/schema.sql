-- Database: funtech_db

CREATE DATABASE IF NOT EXISTS `funtech_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `funtech_db`;

-- Table structure for table `users`

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL COMMENT '帳號',
  `password` varchar(255) NOT NULL COMMENT '密碼',
  `email` varchar(100) DEFAULT NULL COMMENT '電子郵件',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Note: Admin account 'admin' with password '1234' is handled in auth.php logic
-- but you can insert it here if you want it in DB (password needs hashing if using password_verify)
-- INSERT INTO `users` (`username`, `password`, `email`) VALUES
-- ('admin', '$2y$10$YourHashedPasswordHere', 'admin@example.com');

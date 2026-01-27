-- Add game_logs table
USE `funtech_db`;

CREATE TABLE IF NOT EXISTS `game_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NULL COMMENT 'NULL for anonymous',
  `username` varchar(50) NOT NULL COMMENT 'Display name',
  `game_title` varchar(100) NOT NULL,
  `score` varchar(50) NOT NULL,
  `played_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

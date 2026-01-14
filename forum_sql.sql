-- =========================================
-- Forum database SQL
-- =========================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- -----------------------------------------
-- Database
-- -----------------------------------------
CREATE DATABASE IF NOT EXISTS `forum_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `forum_db`;

-- -----------------------------------------
-- USERS
-- -----------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `is_admin` TINYINT(1) NOT NULL DEFAULT 0,
  `remember_token` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- -----------------------------------------
-- FORUM POSTS / TOPICS
-- -----------------------------------------
DROP TABLE IF EXISTS `forum_posts`;
CREATE TABLE `forum_posts` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `user_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `forum_posts_ibfk_1`
    FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------
-- OPTIONAL: SAMPLE ADMIN USER
-- username: admin
-- password: admin123
-- -----------------------------------------
-- INSERT INTO `users`
-- (`username`, `email`, `password`, `is_admin`)
-- VALUES
-- (
--   'admin',
--   'admin@forum.com',
--   '$2y$10$zE0XvC6cN9pOtsYQFJ5d6.8rXl7s3K5O2TtA7JmQ5C5q1gW1W',
--   1
-- );

-- COMMIT;

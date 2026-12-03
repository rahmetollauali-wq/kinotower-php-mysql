-- Лабораторная работа № 15. База данных kinotower
-- Префикс таблиц: rahmetolla_

CREATE DATABASE IF NOT EXISTS `kinotower`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `kinotower`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `rahmetolla_ratings`;
DROP TABLE IF EXISTS `rahmetolla_reviews`;
DROP TABLE IF EXISTS `rahmetolla_categories_films`;
DROP TABLE IF EXISTS `rahmetolla_films`;
DROP TABLE IF EXISTS `rahmetolla_categories`;
DROP TABLE IF EXISTS `rahmetolla_users`;
DROP TABLE IF EXISTS `rahmetolla_countries`;
DROP TABLE IF EXISTS `rahmetolla_genders`;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `rahmetolla_genders` (
    `id` tinyint NOT NULL AUTO_INCREMENT,
    `name` varchar(10) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `rahmetolla_countries` (
    `id` smallint NOT NULL AUTO_INCREMENT,
    `name` varchar(50) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `rahmetolla_users` (
    `id` int NOT NULL AUTO_INCREMENT,
    `fio` varchar(150) NOT NULL,
    `birthday` date DEFAULT NULL,
    `gender_id` tinyint NOT NULL,
    `email` varchar(50) NOT NULL,
    `password` varchar(255) NOT NULL,
    `created_at` datetime NOT NULL,
    `deleted_at` datetime DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_gender` (`gender_id`),
    CONSTRAINT `fk_users_gender`
        FOREIGN KEY (`gender_id`) REFERENCES `rahmetolla_genders` (`id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `rahmetolla_categories` (
    `id` int NOT NULL AUTO_INCREMENT,
    `name` varchar(150) NOT NULL,
    `parent_id` int DEFAULT NULL,
    `deleted_at` datetime DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_categories_parent` (`parent_id`),
    CONSTRAINT `fk_categories_parent`
        FOREIGN KEY (`parent_id`) REFERENCES `rahmetolla_categories` (`id`)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `rahmetolla_films` (
    `id` int NOT NULL AUTO_INCREMENT,
    `name` varchar(150) NOT NULL,
    `country_id` smallint NOT NULL,
    `duration` smallint UNSIGNED NOT NULL,
    `year_of_issue` year NOT NULL,
    `age` tinyint UNSIGNED NOT NULL,
    `link_img` varchar(255) DEFAULT NULL,
    `link_kinopoisk` varchar(255) DEFAULT NULL,
    `link_video` varchar(255) NOT NULL,
    `created_at` datetime NOT NULL,
    `deleted_at` datetime DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_films_country` (`country_id`),
    CONSTRAINT `fk_films_country`
        FOREIGN KEY (`country_id`) REFERENCES `rahmetolla_countries` (`id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `rahmetolla_categories_films` (
    `id` int NOT NULL AUTO_INCREMENT,
    `category_id` int NOT NULL,
    `film_id` int NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_categories_films_pair` (`category_id`, `film_id`),
    KEY `idx_categories_films_film` (`film_id`),
    CONSTRAINT `fk_categories_films_category`
        FOREIGN KEY (`category_id`) REFERENCES `rahmetolla_categories` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_categories_films_film`
        FOREIGN KEY (`film_id`) REFERENCES `rahmetolla_films` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `rahmetolla_reviews` (
    `id` int NOT NULL AUTO_INCREMENT,
    `film_id` int NOT NULL,
    `user_id` int NOT NULL,
    `message` text NOT NULL,
    `created_at` datetime NOT NULL,
    `is_approved` tinyint NOT NULL DEFAULT 0,
    `deleted_at` datetime DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_reviews_film` (`film_id`),
    KEY `idx_reviews_user` (`user_id`),
    CONSTRAINT `fk_reviews_film`
        FOREIGN KEY (`film_id`) REFERENCES `rahmetolla_films` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_reviews_user`
        FOREIGN KEY (`user_id`) REFERENCES `rahmetolla_users` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `rahmetolla_ratings` (
    `id` int NOT NULL AUTO_INCREMENT,
    `film_id` int NOT NULL,
    `user_id` int NOT NULL,
    `ball` tinyint UNSIGNED NOT NULL,
    `created_at` datetime NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_ratings_film_user` (`film_id`, `user_id`),
    KEY `idx_ratings_user` (`user_id`),
    CONSTRAINT `fk_ratings_film`
        FOREIGN KEY (`film_id`) REFERENCES `rahmetolla_films` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_ratings_user`
        FOREIGN KEY (`user_id`) REFERENCES `rahmetolla_users` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `chk_ratings_ball` CHECK (`ball` BETWEEN 1 AND 10)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

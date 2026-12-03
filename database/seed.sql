-- Демонстрационные данные для базы kinotower
-- Пароль всех пользователей: password123

USE `kinotower`;
SET NAMES utf8mb4;

INSERT INTO `rahmetolla_genders` (`id`, `name`) VALUES
    (1, 'Мужской'),
    (2, 'Женский'),
    (3, 'Другой'),
    (4, 'Не указан'),
    (5, 'Неизвестно');

INSERT INTO `rahmetolla_countries` (`id`, `name`) VALUES
    (1, 'США'),
    (2, 'Россия'),
    (3, 'Франция'),
    (4, 'Великобритания'),
    (5, 'Япония'),
    (6, 'Казахстан');

INSERT INTO `rahmetolla_users`
    (`id`, `fio`, `birthday`, `gender_id`, `email`, `password`, `created_at`, `deleted_at`)
VALUES
    (1, 'Иванов Иван Иванович', '1990-05-12', 1, 'ivanov@example.com',
     '$2y$12$druLyNI33S2mLrAr7Co6muH6VtxH/QlWd7KSSPOgt81GuxYJR2dD2',
     NOW() - INTERVAL 120 DAY, NULL),
    (2, 'Петрова Анна Сергеевна', '1995-11-03', 2, 'petrova@example.com',
     '$2y$12$druLyNI33S2mLrAr7Co6muH6VtxH/QlWd7KSSPOgt81GuxYJR2dD2',
     NOW() - INTERVAL 90 DAY, NULL),
    (3, 'Смирнов Алексей Павлович', '1988-02-21', 1, 'smirnov@example.com',
     '$2y$12$druLyNI33S2mLrAr7Co6muH6VtxH/QlWd7KSSPOgt81GuxYJR2dD2',
     NOW() - INTERVAL 60 DAY, NULL),
    (4, 'Ким Мария Владимировна', '1998-07-14', 2, 'kim@example.com',
     '$2y$12$druLyNI33S2mLrAr7Co6muH6VtxH/QlWd7KSSPOgt81GuxYJR2dD2',
     NOW() - INTERVAL 45 DAY, NULL),
    (5, 'Ахметов Данияр Ерланович', '1992-09-30', 1, 'ahmetov@example.com',
     '$2y$12$druLyNI33S2mLrAr7Co6muH6VtxH/QlWd7KSSPOgt81GuxYJR2dD2',
     NOW() - INTERVAL 30 DAY, NULL),
    (6, 'Сафонова Ольга Игоревна', '2000-01-25', 2, 'safonova@example.com',
     '$2y$12$druLyNI33S2mLrAr7Co6muH6VtxH/QlWd7KSSPOgt81GuxYJR2dD2',
     NOW() - INTERVAL 10 DAY, NULL);

INSERT INTO `rahmetolla_categories` (`id`, `name`, `parent_id`, `deleted_at`) VALUES
    (1, 'Драма', NULL, NULL),
    (2, 'Комедия', NULL, NULL),
    (3, 'Фантастика', NULL, NULL),
    (4, 'Боевик', NULL, NULL),
    (5, 'Приключения', NULL, NULL);

INSERT INTO `rahmetolla_categories` (`id`, `name`, `parent_id`, `deleted_at`) VALUES
    (6, 'Космос', 3, NULL);

INSERT INTO `rahmetolla_films`
    (`id`, `name`, `country_id`, `duration`, `year_of_issue`, `age`,
     `link_img`, `link_kinopoisk`, `link_video`, `created_at`, `deleted_at`)
VALUES
    (1, 'Интерстеллар', 1, 169, 2014, 12,
     'assets/posters/interstellar.svg',
     'https://www.kinopoisk.ru/film/258687/',
     'https://www.youtube.com/watch?v=zSWdZVtXT7E',
     NOW() - INTERVAL 80 DAY, NULL),
    (2, 'Начало', 1, 148, 2010, 12,
     'assets/posters/inception.svg',
     'https://www.kinopoisk.ru/film/447301/',
     'https://www.youtube.com/watch?v=YoHD9XEInc0',
     NOW() - INTERVAL 70 DAY, NULL),
    (3, '1+1', 3, 112, 2011, 16,
     'assets/posters/intouchables.svg',
     'https://www.kinopoisk.ru/film/535341/',
     'https://www.youtube.com/watch?v=34WIbmXkewU',
     NOW() - INTERVAL 60 DAY, NULL),
    (4, 'Побег из Шоушенка', 1, 142, 1994, 16,
     'assets/posters/shawshank.svg',
     'https://www.kinopoisk.ru/film/326/',
     'https://www.youtube.com/watch?v=6hB3S9bIaco',
     NOW() - INTERVAL 50 DAY, NULL),
    (5, 'Джентльмены', 4, 113, 2019, 18,
     'assets/posters/gentlemen.svg',
     'https://www.kinopoisk.ru/film/1143242/',
     'https://www.youtube.com/watch?v=2rg4RvX8S0E',
     NOW() - INTERVAL 40 DAY, NULL),
    (6, 'Мой сосед Тоторо', 5, 86, 1988, 0,
     'assets/posters/totoro.svg',
     'https://www.kinopoisk.ru/film/3498/',
     'https://www.youtube.com/watch?v=92a7Hj0ijLs',
     NOW() - INTERVAL 30 DAY, NULL);

INSERT INTO `rahmetolla_categories_films` (`category_id`, `film_id`) VALUES
    (3, 1),
    (5, 1),
    (6, 1),
    (3, 2),
    (4, 2),
    (1, 3),
    (2, 3),
    (1, 4),
    (2, 5),
    (4, 5),
    (5, 6);

INSERT INTO `rahmetolla_reviews`
    (`film_id`, `user_id`, `message`, `created_at`, `is_approved`, `deleted_at`)
VALUES
    (1, 1, 'Очень красивый фильм о времени, науке и любви. Музыка Циммера отдельно прекрасна.',
     NOW() - INTERVAL 20 DAY, 1, NULL),
    (1, 2, 'Смотрела второй раз и снова нашла новые детали. Финальная сцена — одна из лучших.',
     NOW() - INTERVAL 18 DAY, 1, NULL),
    (2, 3, 'Сложный, но невероятно увлекательный сюжет. После просмотра хочется пересмотреть.',
     NOW() - INTERVAL 15 DAY, 1, NULL),
    (3, 4, 'Добрая и смешная история. Один из тех фильмов, которые поднимают настроение.',
     NOW() - INTERVAL 12 DAY, 1, NULL),
    (4, 5, 'Классика, которая не устаревает. Очень сильная история о надежде.',
     NOW() - INTERVAL 9 DAY, 1, NULL),
    (5, 6, 'Стильно, резко и с отличным юмором. Но пересматривать буду в оригинале.',
     NOW() - INTERVAL 6 DAY, 0, NULL),
    (6, 1, 'Тёплый и волшебный мультфильм. Смотрится как большое приключение детства.',
     NOW() - INTERVAL 3 DAY, 1, NULL);

INSERT INTO `rahmetolla_ratings` (`film_id`, `user_id`, `ball`, `created_at`) VALUES
    (1, 1, 10, NOW() - INTERVAL 20 DAY),
    (1, 2, 9, NOW() - INTERVAL 18 DAY),
    (1, 3, 8, NOW() - INTERVAL 16 DAY),
    (1, 4, 10, NOW() - INTERVAL 14 DAY),
    (2, 1, 9, NOW() - INTERVAL 12 DAY),
    (2, 2, 8, NOW() - INTERVAL 11 DAY),
    (2, 5, 10, NOW() - INTERVAL 10 DAY),
    (3, 3, 9, NOW() - INTERVAL 8 DAY),
    (3, 4, 10, NOW() - INTERVAL 7 DAY),
    (4, 6, 10, NOW() - INTERVAL 6 DAY),
    (5, 2, 8, NOW() - INTERVAL 5 DAY),
    (6, 1, 9, NOW() - INTERVAL 2 DAY);

# Лабораторная работа № 15 — KINOTOWER

База данных кинотеатра на MySQL и PHP-сайт, который читает её через PDO.

- База: **`kinotower`**
- Префикс таблиц: **`rahmetolla_`**
- Сайт: **<http://kinotower.loc/>**
- phpMyAdmin: **<http://phpmyadmin/>**
- Папка проекта: `C:\Users\user\Desktop\PHP\11.27.26`

## Скриншоты

![Каталог фильмов](docs/screenshot-home.png)

![Страница фильма](docs/screenshot-film.png)

## Что сделано по заданию

| Задание | Реализация |
|---|---|
| 1. Создать базу `kinotower` | `database/schema.sql` |
| 2. Связать таблицы | 9 внешних ключей, включая самосвязь категорий |
| 3. Заполнить таблицы | `database/seed.sql`, не менее 5 записей в каждой таблице |

Таблицы:

| Таблица | Записей |
|---|---:|
| `rahmetolla_users` | 6 |
| `rahmetolla_genders` | 5 |
| `rahmetolla_countries` | 6 |
| `rahmetolla_categories` | 6 |
| `rahmetolla_films` | 6 |
| `rahmetolla_categories_films` | 11 |
| `rahmetolla_reviews` | 7 |
| `rahmetolla_ratings` | 12 |

### Связи

- `users.gender_id` → `genders.id`
- `films.country_id` → `countries.id`
- `categories.parent_id` → `categories.id` — самосвязь
- `categories_films.category_id` → `categories.id`
- `categories_films.film_id` → `films.id`
- `reviews.film_id` → `films.id`
- `reviews.user_id` → `users.id`
- `ratings.film_id` → `films.id`
- `ratings.user_id` → `users.id`

Дополнительно добавлены:

- уникальный индекс на `users.email`;
- уникальная пара `category_id + film_id`;
- уникальная пара `film_id + user_id` для оценок;
- проверка `ratings.ball` в диапазоне от 1 до 10.

## Запуск в Open Server Panel

1. Скопировать проект в:
   `C:\OSPanel\home\kinotower.loc`
2. Запустить MySQL 8.4, Apache и PHP 8.3.
3. Импортировать базу:
   - через phpMyAdmin: `database/schema.sql`, затем `database/seed.sql`;
   - или через консоль из папки проекта:

```powershell
& "C:\OSPanel\modules\MySQL-8.4\bin\mysql.exe" -uroot --default-character-set=utf8mb4 -e "source database/schema.sql"
& "C:\OSPanel\modules\MySQL-8.4\bin\mysql.exe" -uroot --default-character-set=utf8mb4 -e "source database/seed.sql"
```

4. Открыть <http://kinotower.loc/>.

В этой установке OSPanel MySQL слушает `127.0.1.18:3306`, поэтому в
`config.php` указан именно этот адрес. Пользователь — `root`, пароль пустой.
Если в OSPanel адрес MySQL изменится, поправьте `config.php`.

## Демонстрационные пользователи

Пароль у всех: `password123`. В базе хранятся bcrypt-хэши, а не открытый пароль.
Отдельной авторизации в лабораторной нет: пользователь выбирается в форме отзыва.

## Что можно проверить

1. Каталог: поиск по названию/стране и фильтр по категории.
2. Карточка фильма: страна, длительность, возраст, категории, средний рейтинг.
3. Форма отзыва: выбрать пользователя, оценку 1–10 и отправить текст.
4. После отправки:
   - в `reviews` появляется запись;
   - в `ratings` появляется оценка или обновляется существующая;
   - средний балл на странице пересчитывается.
5. Страница «О базе» показывает структуру и связи таблиц.

## Структура

```text
.
├── index.php              # каталог, поиск, фильтры
├── film.php               # карточка фильма, отзывы, форма оценки
├── about.php              # описание схемы БД
├── config.php             # настройки подключения
├── bootstrap.php          # запуск сессии и подключение модулей
├── includes/
│   ├── db.php             # PDO-подключение
│   ├── functions.php      # хелперы
│   ├── header.php
│   └── footer.php
├── database/
│   ├── schema.sql         # создание базы и таблиц
│   └── seed.sql           # демонстрационные данные
├── assets/
│   ├── style.css
│   └── posters/           # локальные SVG-постеры
└── docs/                  # скриншоты
```

## Требования

- PHP 8.1+ с расширениями `PDO` и `pdo_mysql`.
- MySQL 8.0+.
- Composer и сторонние библиотеки не используются.

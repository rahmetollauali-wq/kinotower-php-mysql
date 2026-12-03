<?php
require __DIR__ . '/bootstrap.php';

$prefix = $config['prefix'];
$tableNames = [
    'users' => 'Пользователи',
    'genders' => 'Пол',
    'countries' => 'Страны',
    'films' => 'Фильмы',
    'categories' => 'Категории',
    'categories_films' => 'Связь фильмов и категорий',
    'reviews' => 'Отзывы',
    'ratings' => 'Оценки',
];

$counts = [];
foreach ($tableNames as $table => $label) {
    $counts[$table] = (int) db()->query("SELECT COUNT(*) FROM `" . $prefix . $table . "`")->fetchColumn();
}

$pageTitle = 'О базе';
require __DIR__ . '/includes/header.php';
?>

<section class="about-hero">
    <span class="eyebrow">Лабораторная работа № 15</span>
    <h1>База данных кинотеатра</h1>
    <p class="lead">
        Восемь таблиц, связанных внешними ключами. Фильмы, пользователи, категории,
        отзывы и оценки хранятся в MySQL, а сайт читает их через PDO.
    </p>
</section>

<section class="stats-grid">
    <?php foreach ($tableNames as $table => $label): ?>
        <div class="stat-card">
            <strong><?= $counts[$table] ?></strong>
            <span><?= e($label) ?></span>
            <code><?= e($prefix . $table) ?></code>
        </div>
    <?php endforeach; ?>
</section>

<section class="about-grid">
    <div class="panel">
        <h2>Структура таблиц</h2>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                <tr>
                    <th>Таблица</th>
                    <th>Назначение</th>
                    <th>Связи</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td><code><?= e($prefix) ?>users</code></td>
                    <td>Пользователи сайта</td>
                    <td>gender_id → genders.id</td>
                </tr>
                <tr>
                    <td><code><?= e($prefix) ?>genders</code></td>
                    <td>Справочник пола</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td><code><?= e($prefix) ?>countries</code></td>
                    <td>Страны производства</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td><code><?= e($prefix) ?>films</code></td>
                    <td>Фильмы</td>
                    <td>country_id → countries.id</td>
                </tr>
                <tr>
                    <td><code><?= e($prefix) ?>categories</code></td>
                    <td>Категории и подкатегории</td>
                    <td>parent_id → categories.id</td>
                </tr>
                <tr>
                    <td><code><?= e($prefix) ?>categories_films</code></td>
                    <td>Связь многие ко многим</td>
                    <td>category_id → categories.id, film_id → films.id</td>
                </tr>
                <tr>
                    <td><code><?= e($prefix) ?>reviews</code></td>
                    <td>Отзывы пользователей</td>
                    <td>film_id → films.id, user_id → users.id</td>
                </tr>
                <tr>
                    <td><code><?= e($prefix) ?>ratings</code></td>
                    <td>Оценки от 1 до 10</td>
                    <td>film_id → films.id, user_id → users.id</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

    <aside class="panel">
        <h2>Связи</h2>
        <ul class="relation-list">
            <li><code>users.gender_id</code> → <code>genders.id</code></li>
            <li><code>films.country_id</code> → <code>countries.id</code></li>
            <li><code>categories.parent_id</code> → <code>categories.id</code></li>
            <li><code>categories_films.category_id</code> → <code>categories.id</code></li>
            <li><code>categories_films.film_id</code> → <code>films.id</code></li>
            <li><code>reviews.film_id</code> → <code>films.id</code></li>
            <li><code>reviews.user_id</code> → <code>users.id</code></li>
            <li><code>ratings.film_id</code> → <code>films.id</code></li>
            <li><code>ratings.user_id</code> → <code>users.id</code></li>
        </ul>

        <h2>Проверка в phpMyAdmin</h2>
        <p>
            Откройте базу <code>kinotower</code> в
            <a href="http://phpmyadmin/" target="_blank" rel="noopener noreferrer">phpMyAdmin</a>.
            В ней должны быть видны восемь таблиц с префиксом <code>rahmetolla_</code>.
        </p>
    </aside>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

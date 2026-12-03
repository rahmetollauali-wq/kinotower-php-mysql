<?php
require __DIR__ . '/bootstrap.php';

$q = trim((string) ($_GET['q'] ?? ''));
$categoryId = max(0, (int) ($_GET['category'] ?? 0));

$prefix = $config['prefix'];
$filmsTable = tbl('films');
$countriesTable = tbl('countries');
$ratingsTable = tbl('ratings');
$categoriesTable = tbl('categories');
$categoriesFilmsTable = tbl('categories_films');
$reviewsTable = tbl('reviews');
$usersTable = tbl('users');

$categories = db()
    ->query("SELECT id, name, parent_id FROM `{$categoriesTable}` WHERE deleted_at IS NULL ORDER BY name")
    ->fetchAll();

$sql = "
    SELECT
        f.id,
        f.name,
        f.duration,
        f.year_of_issue,
        f.age,
        f.link_img,
        f.link_kinopoisk,
        f.link_video,
        c.name AS country_name,
        COALESCE(ROUND(AVG(r.ball), 1), 0) AS avg_rating,
        COUNT(DISTINCT r.id) AS ratings_count,
        GROUP_CONCAT(DISTINCT cat.name ORDER BY cat.name SEPARATOR ', ') AS categories
    FROM `{$filmsTable}` f
    INNER JOIN `{$countriesTable}` c ON c.id = f.country_id
    LEFT JOIN `{$ratingsTable}` r ON r.film_id = f.id
    LEFT JOIN `{$categoriesFilmsTable}` cf ON cf.film_id = f.id
    LEFT JOIN `{$categoriesTable}` cat ON cat.id = cf.category_id AND cat.deleted_at IS NULL
    WHERE f.deleted_at IS NULL
";

$params = [];

if ($q !== '') {
    $sql .= ' AND (f.name LIKE :q_name OR c.name LIKE :q_country)';
    $params['q_name'] = '%' . $q . '%';
    $params['q_country'] = '%' . $q . '%';
}

if ($categoryId > 0) {
    $sql .= " AND EXISTS (
        SELECT 1
        FROM `{$categoriesFilmsTable}` cf_filter
        WHERE cf_filter.film_id = f.id AND cf_filter.category_id = :category_id
    )";
    $params['category_id'] = $categoryId;
}

$sql .= '
    GROUP BY f.id, f.name, f.duration, f.year_of_issue, f.age,
             f.link_img, f.link_kinopoisk, f.link_video, c.name
    ORDER BY f.year_of_issue DESC, f.name ASC
';

$stmt = db()->prepare($sql);
$stmt->execute($params);
$films = $stmt->fetchAll();

$stats = db()->query("
    SELECT
        (SELECT COUNT(*) FROM `{$filmsTable}` WHERE deleted_at IS NULL) AS films_count,
        (SELECT COUNT(*) FROM `{$usersTable}` WHERE deleted_at IS NULL) AS users_count,
        (SELECT COUNT(*) FROM `{$reviewsTable}` WHERE deleted_at IS NULL AND is_approved = 1) AS reviews_count,
        (SELECT ROUND(AVG(ball), 1) FROM `{$ratingsTable}`) AS avg_ball
")->fetch();

$featured = null;
foreach ($films as $candidate) {
    if (
        $featured === null
        || (int) $candidate['ratings_count'] > (int) $featured['ratings_count']
        || (
            (int) $candidate['ratings_count'] === (int) $featured['ratings_count']
            && (float) $candidate['avg_rating'] > (float) $featured['avg_rating']
        )
    ) {
        $featured = $candidate;
    }
}
$pageTitle = 'Фильмы';
$qForForm = $q;

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">Кинотека · MySQL</span>
        <h1>Фильмы, которые стоит пересмотреть</h1>
        <p class="lead">
            Восемь связанных таблиц, рейтинги, отзывы и категории.
            Данные хранятся в MySQL и выводятся через PDO.
        </p>

        <div class="hero-stats">
            <div>
                <strong><?= (int) $stats['films_count'] ?></strong>
                <span>фильмов</span>
            </div>
            <div>
                <strong><?= (int) $stats['users_count'] ?></strong>
                <span>пользователей</span>
            </div>
            <div>
                <strong><?= (int) $stats['reviews_count'] ?></strong>
                <span>отзывов</span>
            </div>
            <div>
                <strong><?= e(rating_text($stats['avg_ball'])) ?></strong>
                <span>средний балл</span>
            </div>
        </div>
    </div>

    <?php if ($featured): ?>
        <a class="hero-poster" href="film.php?id=<?= (int) $featured['id'] ?>">
            <img src="<?= e(poster_url($featured['link_img'])) ?>" alt="Постер фильма «<?= e($featured['name']) ?>»">
            <span class="hero-rating">★ <?= e(rating_text($featured['avg_rating'])) ?></span>
        </a>
    <?php endif; ?>
</section>

<section class="catalog" id="catalog">
    <div class="section-head">
        <div>
            <span class="eyebrow">Каталог</span>
            <h2><?= $q !== '' ? 'Результаты поиска' : 'Все фильмы' ?></h2>
        </div>
        <span class="section-count"><?= count($films) ?> шт.</span>
    </div>

    <form class="filters" action="index.php" method="get">
        <label class="sr-only" for="filter-q">Поиск</label>
        <input id="filter-q" type="search" name="q" value="<?= e($q) ?>" placeholder="Название фильма или страна">

        <label class="sr-only" for="filter-category">Категория</label>
        <select id="filter-category" name="category">
            <option value="0">Все категории</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>"<?= selected($categoryId, $category['id']) ?>>
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Применить</button>
        <?php if ($q !== '' || $categoryId > 0): ?>
            <a class="filters-reset" href="index.php">Сбросить</a>
        <?php endif; ?>
    </form>

    <div class="chips" aria-label="Быстрый выбор категории">
        <a class="chip<?= $categoryId === 0 ? ' is-active' : '' ?>"
           href="index.php<?= $q !== '' ? '?' . e(http_build_query(['q' => $q])) : '' ?>">Все</a>
        <?php foreach ($categories as $category): ?>
            <?php $chipParams = ['category' => $category['id']]; ?>
            <?php if ($q !== ''): ?>
                <?php $chipParams['q'] = $q; ?>
            <?php endif; ?>
            <a class="chip<?= $categoryId === (int) $category['id'] ? ' is-active' : '' ?>"
               href="index.php?<?= e(http_build_query($chipParams)) ?>"><?= e($category['name']) ?></a>
        <?php endforeach; ?>
    </div>

    <?php if ($films === []): ?>
        <div class="empty">
            <h3>Ничего не найдено</h3>
            <p>Попробуйте изменить запрос или выбрать другую категорию.</p>
            <a class="button" href="index.php">Показать все фильмы</a>
        </div>
    <?php else: ?>
        <div class="film-grid">
            <?php foreach ($films as $film): ?>
                <article class="film-card">
                    <a class="film-poster" href="film.php?id=<?= (int) $film['id'] ?>">
                        <img src="<?= e(poster_url($film['link_img'])) ?>"
                             alt="Постер фильма «<?= e($film['name']) ?>»" loading="lazy">
                        <span class="age-badge"><?= e(age_text((int) $film['age'])) ?></span>
                    </a>

                    <div class="film-body">
                        <div class="film-meta">
                            <span><?= (int) $film['year_of_issue'] ?></span>
                            <span><?= e(format_duration((int) $film['duration'])) ?></span>
                            <span><?= e($film['country_name']) ?></span>
                        </div>

                        <h3><a href="film.php?id=<?= (int) $film['id'] ?>"><?= e($film['name']) ?></a></h3>
                        <p class="film-categories"><?= e($film['categories'] ?: 'Без категории') ?></p>

                        <div class="film-rating">
                            <span class="star">★</span>
                            <strong><?= e(rating_text($film['avg_rating'])) ?></strong>
                            <span>(<?= (int) $film['ratings_count'] ?> оценок)</span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

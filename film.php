<?php
require __DIR__ . '/bootstrap.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    http_response_code(404);
    $pageTitle = 'Фильм не найден';
    require __DIR__ . '/includes/header.php';
    echo '<div class="empty"><h1>Фильм не найден</h1><p>Проверьте ссылку или вернитесь в каталог.</p><a class="button" href="index.php">В каталог</a></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$prefix = $config['prefix'];
$filmsTable = tbl('films');
$countriesTable = tbl('countries');
$ratingsTable = tbl('ratings');
$reviewsTable = tbl('reviews');
$usersTable = tbl('users');
$categoriesTable = tbl('categories');
$categoriesFilmsTable = tbl('categories_films');

$stmt = db()->prepare("
    SELECT
        f.*,
        c.name AS country_name,
        COALESCE(ROUND(AVG(r.ball), 1), 0) AS avg_rating,
        COUNT(DISTINCT r.id) AS ratings_count
    FROM `{$filmsTable}` f
    INNER JOIN `{$countriesTable}` c ON c.id = f.country_id
    LEFT JOIN `{$ratingsTable}` r ON r.film_id = f.id
    WHERE f.id = :id AND f.deleted_at IS NULL
    GROUP BY f.id, f.name, f.country_id, f.duration, f.year_of_issue, f.age,
             f.link_img, f.link_kinopoisk, f.link_video, f.created_at, f.deleted_at, c.name
");
$stmt->execute(['id' => $id]);
$film = $stmt->fetch();

if (!$film) {
    http_response_code(404);
    $pageTitle = 'Фильм не найден';
    require __DIR__ . '/includes/header.php';
    echo '<div class="empty"><h1>Фильм не найден</h1><p>Такого фильма нет в базе.</p><a class="button" href="index.php">В каталог</a></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$categoriesStmt = db()->prepare("
    SELECT cat.name
    FROM `{$categoriesFilmsTable}` cf
    INNER JOIN `{$categoriesTable}` cat ON cat.id = cf.category_id
    WHERE cf.film_id = :film_id AND cat.deleted_at IS NULL
    ORDER BY cat.name
");
$categoriesStmt->execute(['film_id' => $id]);
$filmCategories = $categoriesStmt->fetchAll();

$usersStmt = db()->query("
    SELECT id, fio
    FROM `{$usersTable}`
    WHERE deleted_at IS NULL
    ORDER BY fio
");
$users = $usersStmt->fetchAll();

$errors = [];
$oldUser = (int) ($_POST['user_id'] ?? 0);
$oldBall = (int) ($_POST['ball'] ?? 0);
$oldMessage = trim((string) ($_POST['message'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Сессия устарела. Обновите страницу и попробуйте снова.';
    }

    $userStmt = db()->prepare("SELECT id FROM `{$usersTable}` WHERE id = :id AND deleted_at IS NULL");
    $userStmt->execute(['id' => $oldUser]);
    if (!$userStmt->fetch()) {
        $errors[] = 'Выберите пользователя из списка.';
    }

    if (mb_strlen($oldMessage) < 10) {
        $errors[] = 'Отзыв должен содержать не менее 10 символов.';
    }

    if ($oldBall < 1 || $oldBall > 10) {
        $errors[] = 'Поставьте оценку от 1 до 10.';
    }

    if ($errors === []) {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $insertReview = $pdo->prepare("
                INSERT INTO `{$reviewsTable}` (film_id, user_id, message, created_at, is_approved, deleted_at)
                VALUES (:film_id, :user_id, :message, NOW(), 1, NULL)
            ");
            $insertReview->execute([
                'film_id' => $id,
                'user_id' => $oldUser,
                'message' => $oldMessage,
            ]);

            $insertRating = $pdo->prepare("
                INSERT INTO `{$ratingsTable}` (film_id, user_id, ball, created_at)
                VALUES (?, ?, ?, NOW())
                ON DUPLICATE KEY UPDATE ball = ?, created_at = NOW()
            ");
            $insertRating->execute([$id, $oldUser, $oldBall, $oldBall]);

            $pdo->commit();

            flash('success', 'Спасибо! Отзыв и оценка добавлены.');
            redirect('film.php?id=' . $id);
        } catch (Throwable $exception) {
            $pdo->rollBack();
            $errors[] = 'Не удалось сохранить отзыв. Попробуйте ещё раз.';
        }
    }
}

$reviewsStmt = db()->prepare("
    SELECT rev.*, u.fio
    FROM `{$reviewsTable}` rev
    INNER JOIN `{$usersTable}` u ON u.id = rev.user_id
    WHERE rev.film_id = :film_id
      AND rev.is_approved = 1
      AND rev.deleted_at IS NULL
    ORDER BY rev.created_at DESC
");
$reviewsStmt->execute(['film_id' => $id]);
$reviews = $reviewsStmt->fetchAll();

$pageTitle = $film['name'];
require __DIR__ . '/includes/header.php';
?>

<a class="back-link" href="index.php">← Все фильмы</a>

<section class="film-detail">
    <div class="detail-poster">
        <img src="<?= e(poster_url($film['link_img'])) ?>" alt="Постер фильма «<?= e($film['name']) ?>»">
        <span class="age-badge"><?= e(age_text((int) $film['age'])) ?></span>
    </div>

    <div class="detail-info">
        <span class="eyebrow"><?= (int) $film['year_of_issue'] ?> · <?= e($film['country_name']) ?></span>
        <h1><?= e($film['name']) ?></h1>

        <div class="detail-rating">
            <span class="star">★</span>
            <strong><?= e(rating_text($film['avg_rating'])) ?></strong>
            <span>из 10 · <?= (int) $film['ratings_count'] ?> оценок</span>
        </div>

        <div class="chips detail-chips">
            <?php foreach ($filmCategories as $category): ?>
                <span class="chip"><?= e($category['name']) ?></span>
            <?php endforeach; ?>
        </div>

        <p class="detail-meta">
            <?= e(format_duration((int) $film['duration'])) ?>
            <span>·</span>
            Возраст: <?= e(age_text((int) $film['age'])) ?>
        </p>

        <div class="detail-actions">
            <a class="button" href="<?= e($film['link_video']) ?>" target="_blank" rel="noopener noreferrer">
                Смотреть трейлер
            </a>
            <?php if (!empty($film['link_kinopoisk'])): ?>
                <a class="button button-ghost" href="<?= e($film['link_kinopoisk']) ?>" target="_blank" rel="noopener noreferrer">
                    Страница на Кинопоиске
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="reviews-layout">
    <div class="reviews">
        <div class="section-head">
            <div>
                <span class="eyebrow">Мнения</span>
                <h2>Отзывы</h2>
            </div>
            <span class="section-count"><?= count($reviews) ?></span>
        </div>

        <?php if ($reviews === []): ?>
            <div class="empty empty-small">
                <p>Пока нет опубликованных отзывов. Будьте первым.</p>
            </div>
        <?php else: ?>
            <?php foreach ($reviews as $review): ?>
                <article class="review">
                    <div class="review-avatar"><?= e(mb_substr($review['fio'], 0, 1)) ?></div>
                    <div class="review-content">
                        <div class="review-head">
                            <strong><?= e($review['fio']) ?></strong>
                            <time><?= e(date('d.m.Y H:i', strtotime($review['created_at']))) ?></time>
                        </div>
                        <p><?= nl2br(e($review['message']), false) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <aside class="review-form-wrap">
        <h2>Оставить отзыв</h2>
        <p class="form-hint">Отзыв сразу появится на странице. Оценка сохраняется в таблице ratings.</p>

        <?php if ($errors !== []): ?>
            <div class="form-errors">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form class="review-form" action="film.php?id=<?= (int) $id ?>" method="post">
            <?= csrf_field() ?>

            <label for="user_id">Пользователь</label>
            <select id="user_id" name="user_id" required>
                <option value="">Выберите пользователя</option>
                <?php foreach ($users as $user): ?>
                    <option value="<?= (int) $user['id'] ?>"<?= selected($oldUser, $user['id']) ?>>
                        <?= e($user['fio']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="ball">Оценка</label>
            <select id="ball" name="ball" required>
                <option value="">Выберите балл</option>
                <?php for ($ball = 10; $ball >= 1; $ball--): ?>
                    <option value="<?= $ball ?>"<?= selected($oldBall, $ball) ?>><?= $ball ?> / 10</option>
                <?php endfor; ?>
            </select>

            <label for="message">Отзыв</label>
            <textarea id="message" name="message" rows="6" minlength="10" maxlength="2000"
                      placeholder="Что понравилось или не понравилось?" required><?= e($oldMessage) ?></textarea>

            <button class="button button-full" type="submit">Отправить</button>
        </form>
    </aside>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
$pageTitle = $pageTitle ?? SITE_NAME;
$q = $q ?? '';
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> — <?= e(SITE_NAME) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php">
            <span class="brand-mark">K</span>
            <span>KINO<strong>TOWER</strong></span>
        </a>

        <nav class="main-nav" aria-label="Основная навигация">
            <a href="index.php">Фильмы</a>
            <a href="about.php">О базе</a>
        </nav>

        <form class="search" action="index.php" method="get">
            <label class="sr-only" for="q">Поиск фильма</label>
            <input id="q" type="search" name="q" value="<?= e((string) $q) ?>" placeholder="Найти фильм или страну">
            <button type="submit" aria-label="Найти">Найти</button>
        </form>
    </div>
</header>

<main class="container page">

<?php if ($message = flash('success')): ?>
    <div class="flash flash-success"><?= e($message) ?></div>
<?php endif; ?>

<?php if ($message = flash('error')): ?>
    <div class="flash flash-error"><?= e($message) ?></div>
<?php endif; ?>

<?php

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function poster_url(?string $path): string
{
    if ($path === null || trim($path) === '') {
        return 'assets/no-poster.svg';
    }

    if (preg_match('~^https?://~i', $path)) {
        return $path;
    }

    return ltrim($path, '/');
}

function format_duration(int $minutes): string
{
    $hours = intdiv($minutes, 60);
    $rest = $minutes % 60;

    if ($hours === 0) {
        return $rest . ' мин';
    }

    return $hours . ' ч' . ($rest > 0 ? ' ' . $rest . ' мин' : '');
}

function age_text(int $age): string
{
    return $age === 0 ? '0+' : $age . '+';
}

function rating_text($rating): string
{
    if ($rating === null || (float) $rating <= 0) {
        return '—';
    }

    return number_format((float) $rating, 1, '.', '');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';

    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);

    return is_string($value) ? $value : null;
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function selected($value, $expected): string
{
    return (string) $value === (string) $expected ? ' selected' : '';
}

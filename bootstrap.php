<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Qyzylorda');

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

$config = require __DIR__ . '/config.php';

define('SITE_NAME', $config['site_name']);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

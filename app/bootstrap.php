<?php

declare(strict_types=1);

$configPath = __DIR__ . '/config.php';
if (!is_file($configPath)) {
    http_response_code(500);
    echo 'Missing app/config.php. Copy app/config.example.php to app/config.php and update the database settings.';
    exit;
}

$config = require $configPath;

session_name($config['app']['session_name'] ?? 'sql_practice_session');
session_start();

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/sql_guard.php';
require_once __DIR__ . '/marker.php';
require_once __DIR__ . '/view.php';

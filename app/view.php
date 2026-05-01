<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url_for(string $path): string
{
    global $config;
    return rtrim($config['app']['base_path'], '/') . $path;
}

function redirect(string $path): void
{
    header('Location: ' . url_for($path));
    exit;
}

function render_header(string $title): void
{
    global $config;
    $appName = $config['app']['name'] ?? 'SQL Practice';
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($title) ?> | <?= e($appName) ?></title>
        <link rel="stylesheet" href="<?= e(url_for('/assets/styles.css')) ?>">
    </head>
    <body>
    <header class="topbar">
        <a class="brand" href="<?= e(url_for('/index.php')) ?>"><?= e($appName) ?></a>
        <nav>
            <?php if (current_student()): ?>
                <a href="<?= e(url_for('/student.php')) ?>">Questions</a>
                <a href="<?= e(url_for('/logout.php')) ?>">Log out</a>
            <?php elseif (current_admin()): ?>
                <a href="<?= e(url_for('/admin.php')) ?>">Admin</a>
                <a href="<?= e(url_for('/logout.php')) ?>">Log out</a>
            <?php else: ?>
                <a href="<?= e(url_for('/login.php')) ?>">Student login</a>
                <a href="<?= e(url_for('/admin_login.php')) ?>">Admin</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="container">
    <?php
}

function render_footer(): void
{
    ?>
    </main>
    </body>
    </html>
    <?php
}

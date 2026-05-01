<?php

declare(strict_types=1);

return [
    'app' => [
        'name' => 'SQL Practice',
        'base_path' => '/com810-SQL-Test/public',
        'session_name' => 'sql_practice_session',
        'token_pepper' => '',
        'admin_username' => 'admin',
        // Password: admin123 - replace this before using with real students.
        'admin_password_hash' => '$2y$10$PPbmSSaP4IT3p37m/chgfeyPKXKKmsCCs/Fmitd6x/UdlCe2sIKyK',
    ],
    'database' => [
        'app' => [
            'dsn' => 'mysql:host=127.0.0.1;dbname=sql_practice_app;charset=utf8mb4',
            'username' => 'sql_practice_app',
            'password' => 'change_app_password',
        ],
        'sample_readonly' => [
            'dsn' => 'mysql:host=127.0.0.1;dbname=sql_practice_sample;charset=utf8mb4',
            'username' => 'sql_practice_ro',
            'password' => 'change_readonly_password',
        ],
    ],
];

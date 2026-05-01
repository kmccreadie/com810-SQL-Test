<?php

declare(strict_types=1);

function pdo_for(string $name): PDO
{
    static $connections = [];
    global $config;

    if (!isset($config['database'][$name])) {
        throw new RuntimeException("Unknown database connection: {$name}");
    }

    if (!isset($connections[$name])) {
        $db = $config['database'][$name];
        $connections[$name] = new PDO(
            $db['dsn'],
            $db['username'],
            $db['password'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }

    return $connections[$name];
}

<?php

declare(strict_types=1);

function validate_select_only(string $sql): array
{
    $trimmed = trim($sql);

    if ($trimmed === '') {
        return [false, 'Enter a SELECT query.'];
    }

    if (preg_match('/;\s*\S/s', $trimmed)) {
        return [false, 'Only one SQL statement is allowed.'];
    }

    $withoutTrailingSemicolon = rtrim($trimmed, " \t\n\r\0\x0B;");
    $withoutComments = preg_replace('/(--[^\r\n]*|#[^\r\n]*|\/\*.*?\*\/)/s', ' ', $withoutTrailingSemicolon);

    if (!preg_match('/^\s*(SELECT|WITH)\b/i', $withoutComments)) {
        return [false, 'Only SELECT queries are allowed.'];
    }

    $blocked = [
        'INSERT', 'UPDATE', 'DELETE', 'REPLACE', 'DROP', 'ALTER', 'CREATE', 'TRUNCATE',
        'GRANT', 'REVOKE', 'CALL', 'DO', 'SET', 'USE', 'LOAD', 'INTO',
        'LOCK', 'UNLOCK', 'ANALYZE', 'OPTIMIZE', 'REPAIR', 'SHOW', 'DESCRIBE', 'EXPLAIN',
        'INFORMATION_SCHEMA', 'PERFORMANCE_SCHEMA', 'MYSQL', 'SYS',
    ];

    foreach ($blocked as $keyword) {
        if (preg_match('/\b' . preg_quote($keyword, '/') . '\b/i', $withoutComments)) {
            return [false, 'Only read-only SELECT queries against the sample database are allowed.'];
        }
    }

    return [true, null];
}

function run_select_query(PDO $pdo, string $sql): array
{
    $stmt = $pdo->prepare(rtrim(trim($sql), ';'));
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

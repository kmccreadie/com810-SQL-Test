<?php

declare(strict_types=1);

function canonicalise_result_set(array $rows): array
{
    $canonical = [];

    foreach ($rows as $row) {
        ksort($row);
        $normalised = [];
        foreach ($row as $column => $value) {
            $normalised[$column] = $value === null ? null : (string) $value;
        }
        $canonical[] = json_encode($normalised, JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
    }

    sort($canonical, SORT_STRING);
    return $canonical;
}

function mark_select_answer(PDO $samplePdo, string $studentSql, string $modelSql): array
{
    $studentRows = run_select_query($samplePdo, $studentSql);
    $modelRows = run_select_query($samplePdo, $modelSql);

    $studentCanonical = canonicalise_result_set($studentRows);
    $modelCanonical = canonicalise_result_set($modelRows);

    return [
        'is_correct' => $studentCanonical === $modelCanonical,
        'student_rows' => $studentRows,
        'student_row_count' => count($studentRows),
    ];
}

function log_attempt(
    int $studentId,
    int $questionId,
    string $sql,
    bool $isValid,
    ?bool $isCorrect,
    ?string $errorMessage,
    int $rowCount
): void {
    $stmt = pdo_for('app')->prepare(
        'INSERT INTO query_attempts
            (student_id, question_id, submitted_sql, is_valid_select, is_correct, error_message, row_count, ip_address, user_agent)
         VALUES
            (:student_id, :question_id, :submitted_sql, :is_valid_select, :is_correct, :error_message, :row_count, :ip_address, :user_agent)'
    );
    $stmt->execute([
        'student_id' => $studentId,
        'question_id' => $questionId,
        'submitted_sql' => $sql,
        'is_valid_select' => $isValid ? 1 : 0,
        'is_correct' => $isCorrect === null ? null : ($isCorrect ? 1 : 0),
        'error_message' => $errorMessage,
        'row_count' => $rowCount,
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
    ]);
}

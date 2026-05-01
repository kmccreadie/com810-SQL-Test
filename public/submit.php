<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

$student = require_student();
verify_csrf();

$questionId = (int) ($_POST['question_id'] ?? 0);
$sql = trim((string) ($_POST['sql'] ?? ''));

$stmt = pdo_for('app')->prepare(
    'SELECT id, title, prompt, model_sql
     FROM questions
     WHERE id = :id AND is_active = 1'
);
$stmt->execute(['id' => $questionId]);
$question = $stmt->fetch();

if (!$question) {
    http_response_code(404);
    render_header('Question not found');
    echo '<section class="panel"><h1>Question not found</h1></section>';
    render_footer();
    exit;
}

[$isValid, $validationError] = validate_select_only($sql);
$result = null;
$error = $validationError;
$isCorrect = null;
$rowCount = 0;

if ($isValid) {
    try {
        $result = mark_select_answer(pdo_for('sample_readonly'), $sql, $question['model_sql']);
        $isCorrect = $result['is_correct'];
        $rowCount = $result['student_row_count'];
    } catch (Throwable $exception) {
        $error = 'Query failed: ' . $exception->getMessage();
    }
}

log_attempt(
    (int) $student['id'],
    (int) $question['id'],
    $sql,
    $isValid,
    $isCorrect,
    $error,
    $rowCount
);

render_header('Result');
?>
<section class="panel">
    <h1><?= e($question['title']) ?></h1>
    <p><?= nl2br(e($question['prompt'])) ?></p>
</section>

<section class="result">
    <?php if ($error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php elseif ($isCorrect): ?>
        <p class="success">Correct. Your result set matched the expected result set.</p>
    <?php else: ?>
        <p class="error">Not correct yet. Your query returned <?= (int) $rowCount ?> row(s).</p>
    <?php endif; ?>

    <h2>Your submitted SQL</h2>
    <pre><?= e($sql) ?></pre>

    <?php if ($result): ?>
        <h2>Your result set</h2>
        <p class="muted"><?= (int) $result['student_row_count'] ?> row(s) returned.</p>
        <?php if ($result['student_rows']): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <?php foreach (array_keys($result['student_rows'][0]) as $column): ?>
                            <th><?= e((string) $column) ?></th>
                        <?php endforeach; ?>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($result['student_rows'] as $row): ?>
                        <tr>
                            <?php foreach ($row as $value): ?>
                                <td><?= e($value === null ? 'NULL' : (string) $value) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <p><a class="button secondary" href="<?= e(url_for('/question.php?id=' . (int) $question['id'])) ?>">Try again</a></p>
</section>
<?php
render_footer();

<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

require_admin();
$message = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim((string) ($_POST['title'] ?? ''));
    $prompt = trim((string) ($_POST['prompt'] ?? ''));
    $modelSql = trim((string) ($_POST['model_sql'] ?? ''));

    [$isValid, $validationError] = validate_select_only($modelSql);

    if ($title === '' || $prompt === '' || $modelSql === '') {
        $error = 'Title, prompt, and model SQL are required.';
    } elseif (!$isValid) {
        $error = 'Model SQL must be SELECT-only. ' . $validationError;
    } else {
        try {
            run_select_query(pdo_for('sample_readonly'), $modelSql);
            $stmt = pdo_for('app')->prepare(
                'INSERT INTO questions (title, prompt, model_sql, created_by)
                 VALUES (:title, :prompt, :model_sql, :created_by)'
            );
            $stmt->execute([
                'title' => $title,
                'prompt' => $prompt,
                'model_sql' => $modelSql,
                'created_by' => current_admin()['username'],
            ]);
            $message = 'Question created.';
        } catch (Throwable $exception) {
            $error = 'Could not save question: ' . $exception->getMessage();
        }
    }
}

$stmt = pdo_for('app')->prepare(
    'SELECT q.id, q.title, q.prompt, q.is_active, q.created_at, COUNT(a.id) AS attempts
     FROM questions q
     LEFT JOIN query_attempts a ON a.question_id = q.id
     GROUP BY q.id
     ORDER BY q.id DESC'
);
$stmt->execute();
$questions = $stmt->fetchAll();

render_header('Admin');
?>
<section class="panel">
    <h1>Create question</h1>
    <?php if ($message): ?><p class="success"><?= e($message) ?></p><?php endif; ?>
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label for="title">Title</label>
        <input id="title" name="title" required>
        <label for="prompt">Student prompt</label>
        <textarea id="prompt" name="prompt" required></textarea>
        <label for="model_sql">Model SELECT SQL</label>
        <textarea id="model_sql" name="model_sql" required></textarea>
        <p class="muted">The model SQL is stored in the app database and is never sent to student pages or API responses.</p>
        <p><button type="submit">Create question</button></p>
    </form>
</section>

<section class="panel">
    <h1>Questions</h1>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Status</th>
                <th>Attempts</th>
                <th>Created</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($questions as $question): ?>
                <tr>
                    <td><?= (int) $question['id'] ?></td>
                    <td><?= e($question['title']) ?></td>
                    <td><?= $question['is_active'] ? 'Active' : 'Inactive' ?></td>
                    <td><?= (int) $question['attempts'] ?></td>
                    <td><?= e($question['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
render_footer();

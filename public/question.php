<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

require_student();
$questionId = (int) ($_GET['id'] ?? 0);

$stmt = pdo_for('app')->prepare(
    'SELECT id, title, prompt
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

render_header($question['title']);
?>
<section class="panel">
    <h1><?= e($question['title']) ?></h1>
    <p><?= nl2br(e($question['prompt'])) ?></p>
</section>

<section class="panel">
    <form method="post" action="<?= e(url_for('/submit.php')) ?>">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="question_id" value="<?= (int) $question['id'] ?>">
        <label for="sql">Your SELECT query</label>
        <textarea id="sql" name="sql" spellcheck="false" required>SELECT </textarea>
        <p><button type="submit">Run and mark</button></p>
    </form>
</section>
<?php
render_footer();

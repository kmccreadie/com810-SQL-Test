<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

$student = require_student();
$stmt = pdo_for('app')->prepare(
    'SELECT id, title, prompt
     FROM questions
     WHERE is_active = 1
     ORDER BY id ASC'
);
$stmt->execute();
$questions = $stmt->fetchAll();

render_header('Questions');
?>
<section class="panel">
    <h1>Questions</h1>
    <p class="muted">Logged in as <?= e($student['display_name'] ?: $student['student_id']) ?>.</p>
</section>

<?php foreach ($questions as $question): ?>
    <article class="question-card">
        <h2><?= e($question['title']) ?></h2>
        <p><?= nl2br(e($question['prompt'])) ?></p>
        <a class="button" href="<?= e(url_for('/question.php?id=' . (int) $question['id'])) ?>">Answer</a>
    </article>
<?php endforeach; ?>

<?php if (!$questions): ?>
    <section class="panel"><p>No active questions are available.</p></section>
<?php endif; ?>
<?php
render_footer();

<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $studentId = trim((string) ($_POST['student_id'] ?? ''));
    $token = trim((string) ($_POST['attempt_token'] ?? ''));

    if ($studentId !== '' && $token !== '' && login_student($studentId, $token)) {
        redirect('/student.php');
    }

    $error = 'Invalid student ID or attempt token.';
}

render_header('Student login');
?>
<section class="panel">
    <h1>Student login</h1>
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label for="student_id">Student ID</label>
        <input id="student_id" name="student_id" autocomplete="username" required>
        <label for="attempt_token">Attempt token</label>
        <input id="attempt_token" name="attempt_token" autocomplete="one-time-code" required>
        <p><button type="submit">Log in</button></p>
    </form>
</section>
<?php
render_footer();

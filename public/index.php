<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

if (current_student()) {
    redirect('/student.php');
}

if (current_admin()) {
    redirect('/admin.php');
}

render_header('Home');
?>
<section class="panel">
    <h1>SQL practice</h1>
    <p>Use your student ID and attempt token to answer SELECT-only questions against the sample database.</p>
    <p>
        <a class="button" href="<?= e(url_for('/login.php')) ?>">Student login</a>
        <a class="button secondary" href="<?= e(url_for('/admin_login.php')) ?>">Admin login</a>
    </p>
</section>
<?php
render_footer();

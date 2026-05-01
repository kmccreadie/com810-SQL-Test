<?php

declare(strict_types=1);

function token_hash(string $token): string
{
    global $config;
    return hash('sha256', $token . ($config['app']['token_pepper'] ?? ''));
}

function login_student(string $studentId, string $token): bool
{
    $stmt = pdo_for('app')->prepare(
        'SELECT s.id, s.student_id, s.display_name
         FROM students s
         INNER JOIN attempt_tokens t ON t.student_id = s.id
         WHERE s.student_id = :student_id
           AND t.token_hash = :token_hash
           AND t.active = 1
           AND (t.expires_at IS NULL OR t.expires_at > NOW())
         LIMIT 1'
    );
    $stmt->execute([
        'student_id' => $studentId,
        'token_hash' => token_hash($token),
    ]);
    $student = $stmt->fetch();

    if (!$student) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['student'] = [
        'id' => (int) $student['id'],
        'student_id' => $student['student_id'],
        'display_name' => $student['display_name'],
    ];
    unset($_SESSION['admin']);

    return true;
}

function login_admin(string $username, string $password): bool
{
    global $config;

    if (
        !hash_equals($config['app']['admin_username'], $username)
        || !password_verify($password, $config['app']['admin_password_hash'])
    ) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['admin'] = ['username' => $username];
    unset($_SESSION['student']);

    return true;
}

function current_student(): ?array
{
    return $_SESSION['student'] ?? null;
}

function current_admin(): ?array
{
    return $_SESSION['admin'] ?? null;
}

function require_student(): array
{
    $student = current_student();
    if (!$student) {
        redirect('/login.php');
    }

    return $student;
}

function require_admin(): array
{
    $admin = current_admin();
    if (!$admin) {
        redirect('/admin_login.php');
    }

    return $admin;
}

function logout_all(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

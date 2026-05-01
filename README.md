# SQL Practice App

Minimal PHP 8 and MySQL web app for browser-based SQL practice.

## Features

- Students log in with `student_id` and an attempt token.
- Admin users can create SQL questions.
- Students submit SELECT-only SQL in a textarea.
- Submitted SQL runs through a dedicated read-only MySQL account against the sample database only.
- Model answers are stored only in the server-side app database.
- Marking compares canonicalised result sets, ignoring row order.
- Every submitted query attempt is logged.
- The app uses PDO prepared statements for application queries and SQL execution.

## XAMPP Setup

1. Copy this project into your XAMPP web root, for example:

   ```text
   /Applications/XAMPP/xamppfiles/htdocs/com810-SQL-Test
   ```

2. Start Apache and MySQL from the XAMPP control panel.

3. Import the schemas in phpMyAdmin or the MySQL CLI, in this order:

   ```sql
   SOURCE /Applications/XAMPP/xamppfiles/htdocs/com810-SQL-Test/sql/sample_schema.sql;
   SOURCE /Applications/XAMPP/xamppfiles/htdocs/com810-SQL-Test/sql/app_schema.sql;
   SOURCE /Applications/XAMPP/xamppfiles/htdocs/com810-SQL-Test/sql/users.sql;
   ```

4. Create the local config:

   ```bash
   cp app/config.example.php app/config.php
   ```

5. Edit `app/config.php` and make the database passwords match `sql/users.sql`.
   For real use, change both passwords, set a non-empty `token_pepper`, and replace the admin password hash.

6. Open:

   ```text
   http://localhost/com810-SQL-Test/public/
   ```

## Demo Accounts

Student:

- Student ID: `S1001`
- Attempt token: `demo-token-001`

Admin:

- Username: `admin`
- Password: `admin123`

Replace the admin password before using this outside a local demo. Generate a new hash with:

```bash
php -r "echo password_hash('new-password-here', PASSWORD_DEFAULT), PHP_EOL;"
```

## Creating Student Tokens

Attempt tokens are stored as SHA-256 hashes, optionally peppered in PHP.

With the default empty `token_pepper`, insert a token like this:

```sql
INSERT INTO students (student_id, display_name)
VALUES ('S1002', 'Second Student');

INSERT INTO attempt_tokens (student_id, token_hash, label, expires_at)
SELECT id, SHA2('plain-token-value', 256), 'Practice attempt', '2026-12-31 23:59:59'
FROM students
WHERE student_id = 'S1002';
```

If you set `token_pepper`, generate token hashes with PHP so they match the app:

```bash
php -r "echo hash('sha256', 'plain-token-value' . 'your-pepper'), PHP_EOL;"
```

## Security Notes

- Do not grant the `sql_practice_ro` user anything except `SELECT` on `sql_practice_sample`.
- Do not reuse the app database user for submitted student SQL.
- The student pages query only `id`, `title`, and `prompt`; model SQL is fetched only inside `submit.php` during marking.
- This is a teaching app, not a hardened internet-facing system. Run it on a trusted local network or add production controls before wider deployment.
